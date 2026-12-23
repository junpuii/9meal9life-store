<?php
// =============================================================================
// register.php - Đăng ký tài khoản khách hàng mới 9MEAL9LIFE (Xác thực OTP Gmail)
// Hardened: OTP HMAC-SHA256 hash, POST+CSRF resend/edit, IP+Email rate limit,
// Strong password policy, CSPRNG captcha
// =============================================================================
require_once __DIR__ . '/config/database.php';

if (getCurrentUser()) {
    redirect('index.php');
}

$error = '';
$success = '';
$redirect = sanitizeLocalRedirect((string)($_GET['redirect'] ?? $_POST['redirect'] ?? ''));
$now = time();
$clientIp = getClientIp();

// Xác định bước hiện tại: 'step1' (nhập form) hoặc 'step2_otp' (xác thực OTP 6 số)
$step = 'step1';
$pendingReg = $_SESSION['pending_register'] ?? null;
if (!empty($pendingReg) && is_array($pendingReg)) {
    if (($pendingReg['expires'] ?? 0) > $now) {
        $step = 'step2_otp';
    } else {
        unset($_SESSION['pending_register']);
        $pendingReg = null;
    }
}

// Đổi câu hỏi Captcha cho Bước 1 (dùng CSPRNG random_int)
if (isset($_GET['refresh_captcha']) || !isset($_SESSION['reg_captcha'])) {
    $n1 = random_int(11, 45);
    $n2 = random_int(5, 25);
    $_SESSION['reg_captcha'] = ['q' => "$n1 + $n2 = ?", 'a' => $n1 + $n2];
}

// -----------------------------------------------------------------------------
// XỬ LÝ POST
// -----------------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!csrfValid()) {
        $error = 'Phiên làm việc đã hết hạn hoặc mã xác thực không hợp lệ. Vui lòng tải lại trang và thử lại.';
    } else {
        $postAction = trim($_POST['post_action'] ?? '');

        // ---------------------------------------------------------------------
        // ACTION: CHỈNH SỬA THÔNG TIN ĐĂNG KÝ (POST + CSRF)
        // ---------------------------------------------------------------------
        if ($postAction === 'edit_info' && !empty($pendingReg)) {
            $_POST['hoten']  = $pendingReg['hoten'] ?? '';
            $_POST['email']  = $pendingReg['email'] ?? '';
            $_POST['sdt']    = $pendingReg['sdt'] ?? '';
            $_POST['diachi'] = $pendingReg['diachi'] ?? '';
            unset($_SESSION['pending_register']);
            $pendingReg = null;
            $step = 'step1';
        }

        // ---------------------------------------------------------------------
        // ACTION: GỬI LẠI MÃ OTP QUA GMAIL (POST + CSRF + COOLDOWN + RATE LIMIT)
        // ---------------------------------------------------------------------
        elseif ($postAction === 'resend_otp') {
            if (empty($pendingReg) || empty($pendingReg['email'])) {
                $error = 'Phiên xác thực đã hết hạn. Vui lòng điền lại thông tin đăng ký.';
                $step = 'step1';
            } else {
                $lastSent = (int)($pendingReg['last_sent'] ?? 0);
                $retryAfterIp = 0;
                $retryAfterEmail = 0;

                if ($now - $lastSent < 60) {
                    $remainSec = 60 - ($now - $lastSent);
                    $error = "Vui lòng đợi thêm {$remainSec} giây trước khi yêu cầu gửi lại mã OTP.";
                } elseif (!checkRateLimit('reg_otp_ip', $clientIp, 6, 900, $retryAfterIp)
                    || !checkRateLimit('reg_otp_email', (string)$pendingReg['email'], 5, 900, $retryAfterEmail)) {
                    $waitMin = max(1, (int)ceil(max($retryAfterIp, $retryAfterEmail) / 60));
                    $error = "Bạn đã yêu cầu gửi OTP quá nhiều lần. Vui lòng đợi khoảng {$waitMin} phút rồi thử lại.";
                } else {
                    hitRateLimit('reg_otp_ip', $clientIp, 900);
                    hitRateLimit('reg_otp_email', (string)$pendingReg['email'], 900);

                    $newOtp = sprintf('%06d', random_int(100000, 999999));
                    $mailRes = sendNineMealOtpEmail((string)$pendingReg['email'], (string)$pendingReg['hoten'], $newOtp, 'register');

                    if (!empty($mailRes['sent'])) {
                        $_SESSION['pending_register']['otp_hash'] = hashOtpCode($newOtp, 'register|' . (string)$pendingReg['email']);
                        unset($_SESSION['pending_register']['otp']);
                        $_SESSION['pending_register']['expires'] = $now + 300; // 5 phút
                        $_SESSION['pending_register']['attempts'] = 0;         // Reset số lần thử cho mã mới
                        $_SESSION['pending_register']['last_sent'] = $now;
                        $success = 'Mã xác thực OTP mới đã được gửi tới Gmail của bạn. Vui lòng kiểm tra hộp thư đến (hoặc Spam).';
                    } else {
                        error_log('[9MEAL9LIFE SMTP Register Resend Error] ' . ($mailRes['error'] ?? 'unknown'));
                        $error = 'Không thể gửi lại email OTP lúc này. Vui lòng kiểm tra kết nối hoặc cấu hình máy chủ gửi thư và thử lại sau.';
                    }
                }
                $step = 'step2_otp';
                $pendingReg = $_SESSION['pending_register'] ?? null;
            }
        }

        // ---------------------------------------------------------------------
        // BƯỚC 2: XÁC THỰC MÃ OTP 6 CHỮ SỐ
        // ---------------------------------------------------------------------
        elseif ($postAction === 'verify_register_otp') {
            $inputOtp = trim($_POST['otp_code'] ?? '');
            $storedOtpHash = (string)($pendingReg['otp_hash'] ?? $pendingReg['otp'] ?? '');

            if (!$pendingReg || $storedOtpHash === '') {
                $error = 'Phiên xác thực đã hết hạn hoặc không tồn tại. Vui lòng đăng ký lại.';
                $step = 'step1';
            } elseif ($inputOtp === '' || !preg_match('/^\d{6}$/', $inputOtp)) {
                $error = 'Vui lòng nhập đúng mã xác thực OTP gồm 6 chữ số.';
                $step = 'step2_otp';
            } else {
                $attempts = (int)($pendingReg['attempts'] ?? 0);
                if ($attempts >= 5) {
                    unset($_SESSION['pending_register']);
                    $pendingReg = null;
                    $error = 'Bạn đã nhập sai mã OTP quá 5 lần. Vì lý do an toàn, yêu cầu đăng ký này đã bị hủy. Vui lòng đăng ký lại.';
                    $step = 'step1';
                } elseif ($now > ($pendingReg['expires'] ?? 0)) {
                    $error = 'Mã OTP đã hết hạn sau 5 phút. Vui lòng nhấn “Gửi lại mã OTP” để nhận mã mới.';
                    $step = 'step2_otp';
                } elseif (!verifyOtpHash($storedOtpHash, $inputOtp, 'register|' . (string)$pendingReg['email'])) {
                    $newAttempts = $attempts + 1;
                    $_SESSION['pending_register']['attempts'] = $newAttempts;
                    $pendingReg = $_SESSION['pending_register'];
                    if ($newAttempts >= 5) {
                        unset($_SESSION['pending_register']);
                        $pendingReg = null;
                        $error = 'Bạn đã nhập sai mã OTP 5 lần liên tiếp. Yêu cầu đăng ký đã bị hủy để bảo mật.';
                        $step = 'step1';
                    } else {
                        $remain = max(0, 5 - $newAttempts);
                        $error = "Mã OTP không chính xác. Bạn còn {$remain} lần thử lại.";
                        $step = 'step2_otp';
                    }
                } else {
                    // MÃ OTP CHÍNH XÁC! Kiểm tra trùng lặp lần cuối trước khi tạo tài khoản
                    $chk = $pdo->prepare("SELECT MaKH FROM khachhang WHERE LOWER(TRIM(Email)) = LOWER(:e) OR SoDienThoai = :p LIMIT 1");
                    $chk->execute([':e' => $pendingReg['email'], ':p' => $pendingReg['sdt']]);
                    if ($chk->fetch()) {
                        $error = 'Email hoặc Số điện thoại này vừa được đăng ký bởi tài khoản khác.';
                        unset($_SESSION['pending_register']);
                        $pendingReg = null;
                        $step = 'step1';
                    } else {
                        $stmt = $pdo->prepare("
                            INSERT INTO khachhang (HoTen, Email, MatKhau, PasswordVersion, SoDienThoai, DiaChi, VaiTro)
                            VALUES (:hoten, :email, :matkhau, 1, :sdt, :diachi, 'khachhang')
                        ");
                        $stmt->execute([
                            ':hoten'   => $pendingReg['hoten'],
                            ':email'   => $pendingReg['email'],
                            ':matkhau' => $pendingReg['password_hash'],
                            ':sdt'     => $pendingReg['sdt'],
                            ':diachi'  => $pendingReg['diachi'],
                        ]);
                        $newId = (int)$pdo->lastInsertId();

                        // Đăng nhập an toàn (chống Session Fixation)
                        session_regenerate_id(true);
                        $_SESSION['user'] = [
                            'id'      => $newId,
                            'name'    => $pendingReg['hoten'],
                            'mssv'    => null,
                            'email'   => $pendingReg['email'],
                            'sdt'     => $pendingReg['sdt'],
                            'dia_chi' => $pendingReg['diachi'],
                            'role'    => 'customer',
                            'pw_ver'  => 1,
                        ];
                        $_SESSION['user_id'] = $newId;
                        $_SESSION['user_role'] = 'khachhang';
                        $_SESSION['user_pw_ver'] = 1;
                        syncUserWishlistFromDb($pdo, $newId);

                        clearRateLimit('reg_otp_email', (string)$pendingReg['email']);
                        unset($_SESSION['pending_register'], $_SESSION['reg_captcha']);
                        $targetRedirect = sanitizeLocalRedirect((string)($pendingReg['redirect'] ?? $redirect));
                        if (!empty($targetRedirect)) {
                            redirect($targetRedirect);
                        }
                        redirect('index.php?welcome=1');
                    }
                }
            }
        }

        // ---------------------------------------------------------------------
        // BƯỚC 1: XỬ LÝ SUBMIT FORM ĐĂNG KÝ
        // ---------------------------------------------------------------------
        else {
            $hoten    = strip_tags(trim($_POST['hoten'] ?? ''));
            $email    = strtolower(trim($_POST['email'] ?? ''));
            $sdt      = trim($_POST['sdt'] ?? '');
            $diachi   = strip_tags(trim($_POST['diachi'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $confirm  = (string)($_POST['confirm_password'] ?? '');
            $captcha  = trim($_POST['captcha'] ?? '');

            $emailErrReason = '';
            $pwErrReason = '';
            $retryAfterIp = 0;
            $retryAfterEmail = 0;

            if (!checkRateLimit('reg_otp_ip', $clientIp, 6, 900, $retryAfterIp)) {
                $waitMin = max(1, (int)ceil($retryAfterIp / 60));
                $error = "Bạn đã gửi quá nhiều yêu cầu đăng ký. Vui lòng thử lại sau khoảng {$waitMin} phút.";
            } elseif ($hoten === '' || $email === '' || $sdt === '' || $password === '') {
                $error = 'Vui lòng điền đầy đủ Họ tên, Email, Số điện thoại và Mật khẩu.';
            } elseif (!isValidFullName($hoten)) {
                $error = 'Họ và tên phải gồm ít nhất 2 từ, chỉ chứa chữ cái tiếng Việt và khoảng trắng.';
            } elseif (!isValidCustomerRegistrationEmail($email, $emailErrReason)) {
                $error = $emailErrReason ?: 'Địa chỉ Email đăng ký phải là hộp thư @gmail.com thật và còn hoạt động.';
            } elseif (!isValidPhone($sdt)) {
                $error = 'Số điện thoại không hợp lệ hoặc là số ảo/rác. Vui lòng nhập đúng số di động 10 chữ số của các nhà mạng Việt Nam.';
            } elseif (!validateStrongPassword($password, $pwErrReason, false)) {
                $error = $pwErrReason;
            } elseif ($password !== $confirm) {
                $error = 'Xác nhận mật khẩu không trùng khớp với mật khẩu đã nhập.';
            } elseif ($captcha === '' || !isset($_SESSION['reg_captcha']) || (int)$captcha !== (int)$_SESSION['reg_captcha']['a']) {
                $error = 'Mã bảo vệ (Captcha) không chính xác. Vui lòng tính lại kết quả phép tính.';
            } elseif (!checkRateLimit('reg_otp_email', $email, 5, 900, $retryAfterEmail)) {
                $waitMin = max(1, (int)ceil($retryAfterEmail / 60));
                $error = "Hộp thư này vừa nhận quá nhiều mã OTP. Vui lòng đợi khoảng {$waitMin} phút rồi thử lại.";
            } else {
                // Kiểm tra trùng lặp Email hoặc Số điện thoại trong CSDL
                $stmt = $pdo->prepare("SELECT MaKH FROM khachhang WHERE LOWER(TRIM(Email)) = LOWER(:email) OR SoDienThoai = :sdt LIMIT 1");
                $stmt->execute([':email' => $email, ':sdt' => $sdt]);
                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existing) {
                    $error = 'Email hoặc Số điện thoại này đã được đăng ký trong hệ thống. Vui lòng đăng nhập hoặc sử dụng tính năng Quên mật khẩu.';
                } else {
                    hitRateLimit('reg_otp_ip', $clientIp, 900);
                    hitRateLimit('reg_otp_email', $email, 900);

                    // Tạo mã OTP 6 số ngẫu nhiên an toàn & băm trước khi lưu session
                    $otpCode = sprintf('%06d', random_int(100000, 999999));
                    $hash = password_hash($password, PASSWORD_BCRYPT);

                    // Gửi email xác thực OTP thật qua Gmail SMTP
                    $mailRes = sendNineMealOtpEmail($email, $hoten, $otpCode, 'register');

                    if (!empty($mailRes['sent'])) {
                        $_SESSION['pending_register'] = [
                            'hoten'         => $hoten,
                            'email'         => $email,
                            'sdt'           => $sdt,
                            'diachi'        => $diachi,
                            'redirect'      => $redirect,
                            'password_hash' => $hash,
                            'otp_hash'      => hashOtpCode($otpCode, 'register|' . $email),
                            'expires'       => $now + 300, // 5 phút
                            'attempts'      => 0,
                            'last_sent'     => $now,
                        ];
                        $pendingReg = $_SESSION['pending_register'];
                        $step = 'step2_otp';
                        $success = 'Mã xác thực OTP 6 số đã được gửi tới hộp thư Gmail ' . maskEmail($email) . '. Vui lòng mở hộp thư đến (hoặc Spam) để lấy mã kích hoạt tài khoản.';
                    } else {
                        error_log('[9MEAL9LIFE SMTP Register Error] ' . ($mailRes['error'] ?? 'unknown'));
                        $error = 'Không thể gửi email xác thực OTP lúc này. Vui lòng thử lại sau ít phút hoặc liên hệ bộ phận hỗ trợ.';
                        $step = 'step1';
                    }
                }
            }

            // Đổi mã captcha mới nếu vẫn ở step 1
            if ($step === 'step1') {
                $n1 = random_int(11, 45);
                $n2 = random_int(5, 25);
                $_SESSION['reg_captcha'] = ['q' => "$n1 + $n2 = ?", 'a' => $n1 + $n2];
            }
        }
    }
}

// Chuẩn bị biến cho View
$maskedEmail = !empty($pendingReg['email']) ? maskEmail((string)$pendingReg['email']) : '';
$hoten  = $_POST['hoten'] ?? ($pendingReg['hoten'] ?? '');
$email  = $_POST['email'] ?? ($pendingReg['email'] ?? '');
$sdt    = $_POST['sdt'] ?? ($pendingReg['sdt'] ?? '');
$diachi = $_POST['diachi'] ?? ($pendingReg['diachi'] ?? '');

$page_title = ($step === 'step2_otp') ? 'Xác Thực OTP Đăng Ký - 9MEAL9LIFE' : 'Đăng Ký Thành Viên - 9MEAL9LIFE';
$active_page = 'register';

renderView('register', get_defined_vars());
