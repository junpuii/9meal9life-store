<?php
// =============================================================================
// forgot_password.php - Khôi phục & Đặt lại mật khẩu an toàn 9MEAL9LIFE
// Hardened: OTP HMAC-SHA256 hash in MySQL, POST+CSRF resend/reset,
// Persistent IP+Account rate limiting, 60s cooldown, PasswordVersion bump
// =============================================================================
require_once __DIR__ . '/config/database.php';

$msg = '';
$msgType = 'info';
$now = time();
$clientIp = getClientIp();

$step = 'step1';
$currentUserId = 0;
$currentAccount = '';

// Kiểm tra session OTP đang chờ xác thực
if (!empty($_SESSION['otp_reset_session']) && is_array($_SESSION['otp_reset_session'])) {
    $sess = $_SESSION['otp_reset_session'];
    if (($sess['expires'] ?? 0) > $now && !empty($sess['user_id'])) {
        $step = 'step2';
        $currentUserId = (int)$sess['user_id'];
        $currentAccount = (string)($sess['masked_account'] ?? '***');
    } else {
        unset($_SESSION['otp_reset_session']);
    }
}

// -----------------------------------------------------------------------------
// XỬ LÝ POST
// -----------------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!csrfValid()) {
        $msg = 'Mã bảo mật phiên (CSRF) không hợp lệ. Vui lòng tải lại trang và thử lại.';
        $msgType = 'error';
    } else {
        $postAction = trim($_POST['post_action'] ?? '');

        // ---------------------------------------------------------------------
        // HỦY PHIÊN VÀ QUAY LẠI BƯỚC 1 (POST + CSRF)
        // ---------------------------------------------------------------------
        if ($postAction === 'reset_flow') {
            unset($_SESSION['otp_reset_session']);
            redirect('forgot_password.php');
        }

        // ---------------------------------------------------------------------
        // GỬI LẠI MÃ OTP (POST + CSRF + COOLDOWN 60s + RATE LIMIT IP/ACCOUNT)
        // ---------------------------------------------------------------------
        elseif ($postAction === 'resend_otp') {
            $sess = $_SESSION['otp_reset_session'] ?? null;
            $userId = (int)($sess['user_id'] ?? 0);
            $lastSent = (int)($sess['last_sent'] ?? 0);
            $retryIp = 0;
            $retryAcc = 0;

            if ($userId <= 0) {
                $msg = 'Phiên xác thực đã hết hạn. Vui lòng nhập lại tài khoản để nhận mã OTP mới.';
                $msgType = 'error';
                $step = 'step1';
            } elseif ($now - $lastSent < 60) {
                $remainSec = 60 - ($now - $lastSent);
                $msg = "Vui lòng đợi thêm {$remainSec} giây trước khi yêu cầu gửi lại mã OTP.";
                $msgType = 'error';
                $step = 'step2';
            } elseif (!checkRateLimit('forgot_ip', $clientIp, 6, 900, $retryIp)
                || !checkRateLimit('forgot_acc', (string)$userId, 5, 900, $retryAcc)) {
                $waitMin = max(1, (int)ceil(max($retryIp, $retryAcc) / 60));
                $msg = "Bạn đã yêu cầu gửi mã quá nhiều lần. Vui lòng đợi khoảng {$waitMin} phút trước khi thử lại.";
                $msgType = 'error';
                $step = 'step2';
            } else {
                hitRateLimit('forgot_ip', $clientIp, 900);
                hitRateLimit('forgot_acc', (string)$userId, 900);

                $stmtUser = $pdo->prepare("SELECT HoTen, Email FROM khachhang WHERE MaKH = :id LIMIT 1");
                $stmtUser->execute([':id' => $userId]);
                $uInfo = $stmtUser->fetch();

                if ($uInfo && !empty($uInfo['Email']) && filter_var($uInfo['Email'], FILTER_VALIDATE_EMAIL)) {
                    $newOtp = sprintf('%06d', random_int(100000, 999999));
                    $newExpires = date('Y-m-d H:i:s', $now + 600); // 10 phút
                    $otpHash = hashOtpCode($newOtp, 'reset|' . $userId);

                    $mailRes = sendNineMealOtpEmail((string)$uInfo['Email'], (string)$uInfo['HoTen'], $newOtp, 'forgot_password');
                    if (!empty($mailRes['sent'])) {
                        $stmtUp = $pdo->prepare("UPDATE khachhang SET ResetOTP = :otp, ResetExpires = :exp, ResetAttempts = 0 WHERE MaKH = :id");
                        $stmtUp->execute([':otp' => $otpHash, ':exp' => $newExpires, ':id' => $userId]);

                        $_SESSION['otp_reset_session']['expires'] = $now + 600;
                        $_SESSION['otp_reset_session']['last_sent'] = $now;
                        $msg = 'Mã xác thực OTP mới đã được gửi tới hộp thư Gmail của bạn. Vui lòng kiểm tra và nhập mã.';
                        $msgType = 'info';
                    } else {
                        error_log('[9MEAL9LIFE SMTP Forgot Resend Error] ' . ($mailRes['error'] ?? 'unknown'));
                        $msg = 'Không thể gửi lại email OTP lúc này. Vui lòng thử lại sau ít phút.';
                        $msgType = 'error';
                    }
                } else {
                    $msg = 'Không tìm thấy địa chỉ Gmail hợp lệ liên kết với tài khoản này.';
                    $msgType = 'error';
                }
                $step = 'step2';
            }
        }

        // ---------------------------------------------------------------------
        // BƯỚC 1: XỬ LÝ YÊU CẦU MÃ OTP (GỬI EMAIL HOẶC SĐT)
        // ---------------------------------------------------------------------
        elseif ($postAction === 'request_otp') {
            $account = trim($_POST['account'] ?? '');
            $retryIp = 0;

            if (!checkRateLimit('forgot_ip', $clientIp, 6, 900, $retryIp)) {
                $waitMin = max(1, (int)ceil($retryIp / 60));
                $msg = "Bạn đã gửi yêu cầu quá nhiều lần. Vui lòng đợi khoảng {$waitMin} phút trước khi thử lại.";
                $msgType = 'error';
            } elseif ($account === '') {
                $msg = 'Vui lòng nhập địa chỉ Email hoặc Số điện thoại đã đăng ký.';
                $msgType = 'error';
            } else {
                $accType = detectLoginAccountType($account);
                $isEmailInput = ($accType === 'email');

                if ($accType === 'invalid') {
                    $msg = 'Vui lòng nhập đúng định dạng Email (@gmail.com) hoặc Số điện thoại di động Việt Nam (10 chữ số).';
                    $msgType = 'error';
                } elseif ($isEmailInput && !isValidEmail($account)) {
                    $msg = 'Địa chỉ Email không hợp lệ hoặc máy chủ tên miền email không tồn tại.';
                    $msgType = 'error';
                } else {
                    hitRateLimit('forgot_ip', $clientIp, 900);

                    $stmt = $pdo->prepare("SELECT MaKH, HoTen, Email, SoDienThoai FROM khachhang WHERE LOWER(TRIM(Email)) = LOWER(:a1) OR TRIM(SoDienThoai) = :a2 LIMIT 1");
                    $stmt->execute([':a1' => $account, ':a2' => $account]);
                    $kh = $stmt->fetch();

                    if (!$kh) {
                        $msg = 'Không tìm thấy tài khoản khớp với thông tin đã nhập. Vui lòng kiểm tra lại Email hoặc Số điện thoại.';
                        $msgType = 'error';
                    } else {
                        $userId = (int)$kh['MaKH'];
                        $retryAcc = 0;
                        $userEmail = trim((string)($kh['Email'] ?? ''));

                        if (!checkRateLimit('forgot_acc', (string)$userId, 5, 900, $retryAcc)) {
                            $waitMin = max(1, (int)ceil($retryAcc / 60));
                            $msg = "Tài khoản này vừa yêu cầu quá nhiều mã OTP. Vui lòng đợi khoảng {$waitMin} phút rồi thử lại.";
                            $msgType = 'error';
                        } elseif ($userEmail === '' || !filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
                            $msg = 'Tài khoản này chưa có địa chỉ Gmail hợp lệ để nhận mã xác thực OTP. Vui lòng liên hệ ban quản trị.';
                            $msgType = 'error';
                        } else {
                            hitRateLimit('forgot_acc', (string)$userId, 900);

                            // Sinh mã OTP 6 số bằng CSPRNG và băm HMAC-SHA256 trước khi lưu DB
                            $otpCode = sprintf('%06d', random_int(100000, 999999));
                            $otpHash = hashOtpCode($otpCode, 'reset|' . $userId);
                            $expiresTime = date('Y-m-d H:i:s', $now + 600); // Hiệu lực 10 phút

                            $mailRes = sendNineMealOtpEmail($userEmail, (string)$kh['HoTen'], $otpCode, 'forgot_password');
                            if (!empty($mailRes['sent'])) {
                                $upStmt = $pdo->prepare("UPDATE khachhang SET ResetOTP = :otp, ResetExpires = :exp, ResetAttempts = 0 WHERE MaKH = :id");
                                $upStmt->execute([
                                    ':otp' => $otpHash,
                                    ':exp' => $expiresTime,
                                    ':id'  => $userId,
                                ]);

                                $maskedTarget = maskEmail($userEmail);
                                $_SESSION['otp_reset_session'] = [
                                    'user_id'        => $userId,
                                    'masked_account' => $maskedTarget,
                                    'expires'        => $now + 600,
                                    'last_sent'      => $now,
                                ];

                                $step = 'step2';
                                $currentUserId = $userId;
                                $currentAccount = $maskedTarget;
                                $channelText = $isEmailInput ? 'hộp thư Gmail của bạn' : 'hộp thư Gmail liên kết với tài khoản';
                                $msg = "Mã xác thực OTP 6 số đã được gửi tới {$channelText} ({$maskedTarget}). Vui lòng kiểm tra hộp thư đến (hoặc mục Spam).";
                                $msgType = 'info';
                            } else {
                                error_log('[9MEAL9LIFE SMTP Forgot Error] ' . ($mailRes['error'] ?? 'unknown'));
                                $msg = 'Không thể gửi email OTP lúc này. Vui lòng thử lại sau ít phút hoặc liên hệ quản trị viên.';
                                $msgType = 'error';
                            }
                        }
                    }
                }
            }
        }

        // ---------------------------------------------------------------------
        // BƯỚC 2: XÁC THỰC MÃ OTP & ĐẶT LẠI MẬT KHẨU MỚI
        // ---------------------------------------------------------------------
        elseif ($postAction === 'verify_otp_and_reset') {
            $inputOtp = trim($_POST['otp_code'] ?? '');
            $newPass = (string)($_POST['new_password'] ?? '');
            $confirmPass = (string)($_POST['confirm_password'] ?? '');
            $userId = (int)($_SESSION['otp_reset_session']['user_id'] ?? 0);

            if ($userId <= 0) {
                $msg = 'Phiên làm việc xác thực đã hết hạn. Vui lòng gửi lại yêu cầu mã OTP mới.';
                $msgType = 'error';
                $step = 'step1';
            } elseif ($inputOtp === '' || !preg_match('/^\d{6}$/', $inputOtp)) {
                $msg = 'Vui lòng nhập đúng mã OTP gồm 6 chữ số.';
                $msgType = 'error';
            } elseif ($newPass !== $confirmPass) {
                $msg = 'Xác nhận mật khẩu mới không trùng khớp. Vui lòng nhập lại.';
                $msgType = 'error';
            } else {
                $chkStmt = $pdo->prepare("SELECT MaKH, HoTen, Email, VaiTro, ResetOTP, ResetExpires, ResetAttempts FROM khachhang WHERE MaKH = :id LIMIT 1");
                $chkStmt->execute([':id' => $userId]);
                $kh = $chkStmt->fetch();

                if (!$kh) {
                    $msg = 'Tài khoản không tồn tại trong hệ thống.';
                    $msgType = 'error';
                    $step = 'step1';
                } else {
                    $pwErr = '';
                    $isAdminAccount = (($kh['VaiTro'] ?? '') === 'admin');
                    $attempts = (int)($kh['ResetAttempts'] ?? 0);
                    $expiresTs = !empty($kh['ResetExpires']) ? strtotime($kh['ResetExpires']) : 0;

                    if (!validateStrongPassword($newPass, $pwErr, $isAdminAccount)) {
                        $msg = $pwErr;
                        $msgType = 'error';
                    } elseif ($attempts >= 5) {
                        $pdo->prepare("UPDATE khachhang SET ResetOTP = NULL, ResetExpires = NULL WHERE MaKH = :id")->execute([':id' => $userId]);
                        unset($_SESSION['otp_reset_session']);
                        $msg = 'Bạn đã nhập sai mã OTP quá 5 lần. Vì lý do bảo mật, mã OTP này đã bị vô hiệu hóa. Vui lòng yêu cầu mã mới.';
                        $msgType = 'error';
                        $step = 'step1';
                    } elseif ($now > $expiresTs || empty($kh['ResetOTP'])) {
                        $msg = 'Mã OTP xác thực đã hết hạn (sau 10 phút). Vui lòng bấm “Gửi lại mã OTP” để nhận mã mới.';
                        $msgType = 'error';
                    } elseif (!verifyOtpHash((string)$kh['ResetOTP'], $inputOtp, 'reset|' . $userId)) {
                        $newAttempts = $attempts + 1;
                        if ($newAttempts >= 5) {
                            $pdo->prepare("UPDATE khachhang SET ResetOTP = NULL, ResetExpires = NULL, ResetAttempts = :att WHERE MaKH = :id")->execute([':att' => $newAttempts, ':id' => $userId]);
                            unset($_SESSION['otp_reset_session']);
                            $step = 'step1';
                            $msg = 'Bạn đã nhập sai mã OTP 5 lần liên tiếp. Vì lý do bảo mật, mã OTP này đã bị vô hiệu hóa. Vui lòng yêu cầu mã mới.';
                            $msgType = 'error';
                        } else {
                            $pdo->prepare("UPDATE khachhang SET ResetAttempts = :att WHERE MaKH = :id")->execute([':att' => $newAttempts, ':id' => $userId]);
                            $remain = max(0, 5 - $newAttempts);
                            $msg = "Mã OTP không chính xác. Bạn còn {$remain} lần thử lại.";
                            $msgType = 'error';
                        }
                    } else {
                        // OTP hợp lệ! Cập nhật mật khẩu mới + tăng PasswordVersion để vô hiệu hóa mọi phiên cũ ở thiết bị khác
                        $hash = password_hash($newPass, PASSWORD_BCRYPT);
                        $upStmt = $pdo->prepare("UPDATE khachhang SET MatKhau = :h, PasswordVersion = PasswordVersion + 1, ResetOTP = NULL, ResetExpires = NULL, ResetAttempts = 0 WHERE MaKH = :id");
                        $upStmt->execute([':h' => $hash, ':id' => $userId]);
                        if (session_status() === PHP_SESSION_ACTIVE) {
                            session_regenerate_id(true);
                        }

                        clearRateLimit('forgot_acc', (string)$userId);
                        clearRateLimit('login_acc', (string)($kh['Email'] ?? ''));
                        unset($_SESSION['otp_reset_session'], $_SESSION['pwd_reset']);
                        $step = 'success';
                        $msg = 'Chúc mừng! Mật khẩu tài khoản của bạn đã được cập nhật thành công và mọi phiên đăng nhập cũ đã được đăng xuất an toàn.';
                        $msgType = 'success';
                    }
                }
            }
        }
    }
}

$page_title = 'Khôi Phục Mật Khẩu (Xác Thực OTP) - 9MEAL9LIFE';
$active_page = 'login';

renderView('forgot_password', get_defined_vars());
