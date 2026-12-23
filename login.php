<?php
// =============================================================================
// login.php - Đăng nhập hệ thống 9MEAL9LIFE (Khách Hàng & Quản Trị Viên)
// Hardened: Persistent IP+Account rate limiting, anti-enumeration error msg,
// CSPRNG captcha, PasswordVersion session binding
// =============================================================================
require_once __DIR__ . '/config/database.php';

if (getCurrentUser()) {
    redirect(isAdmin() ? 'admin.php' : 'index.php');
}

$error = '';
if (($_GET['error'] ?? '') === 'access_denied') {
    $error = 'Bạn cần đăng nhập bằng tài khoản Quản trị viên (Admin) để truy cập hệ thống quản trị.';
}
$infoMsg = '';
if (($_GET['reason'] ?? '') === 'login_required') {
    $infoMsg = 'Vui lòng đăng nhập hoặc tạo tài khoản mới để tiếp tục thao tác mua món / dịch vụ.';
}
$success = ($_GET['registered'] ?? '') ? 'Đăng ký tài khoản thành công! Vui lòng đăng nhập.' : '';
$redirect = sanitizeLocalRedirect((string)($_GET['redirect'] ?? $_POST['redirect'] ?? ''));
if (!empty($_SESSION['login_error'])) {
    $error = (string)$_SESSION['login_error'];
    unset($_SESSION['login_error']);
}

// Khởi tạo Captcha bằng CSPRNG nếu chưa có
if (!isset($_SESSION['login_captcha'])) {
    $n1 = random_int(2, 9);
    $n2 = random_int(1, 8);
    $_SESSION['login_captcha'] = ['q' => "$n1 + $n2 = ?", 'a' => $n1 + $n2];
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!csrfValid()) {
        $error = 'Phiên làm việc đã hết hạn hoặc mã xác thực không hợp lệ. Vui lòng tải lại trang và thử lại.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $captcha  = trim($_POST['captcha'] ?? '');

        $clientIp = getClientIp();
        $lookup = trim($username);
        if (strtolower($lookup) === 'admin') {
            $lookup = 'admin@9meal9life.vn';
        }
        $lookupKey = strtolower($lookup);
        $retryIp = 0;
        $retryAcc = 0;

        if (!checkRateLimit('login_ip', $clientIp, 10, 300, $retryIp)
            || ($lookupKey !== '' && !checkRateLimit('login_acc', $lookupKey, 8, 300, $retryAcc))) {
            $waitMin = max(1, (int)ceil(max($retryIp, $retryAcc) / 60));
            $error = "Bạn đã nhập sai quá nhiều lần. Vui lòng đợi khoảng {$waitMin} phút để bảo mật hệ thống.";
        } elseif ($username === '' || $password === '') {
            $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
        } elseif (!empty($_SESSION['login_captcha']) && ($captcha === '' || (int)$captcha !== (int)$_SESSION['login_captcha']['a'])) {
            $error = 'Mã bảo vệ (Captcha) không chính xác hoặc chưa nhập. Vui lòng thử lại.';
        } else {
            $accType = detectLoginAccountType($lookup);
            if ($accType === 'invalid') {
                $error = 'Thông tin đăng nhập không hợp lệ. Vui lòng nhập đúng địa chỉ Email (@gmail.com) hoặc Số điện thoại (10 chữ số).';
            } else {
                $stmt = $pdo->prepare("SELECT * FROM khachhang WHERE LOWER(TRIM(Email)) = LOWER(:u1) OR SoDienThoai = :u2 LIMIT 1");
                $stmt->execute([':u1' => $lookup, ':u2' => $lookup]);
                $kh = $stmt->fetch();

                // Luôn thực hiện password_verify (kể cả khi không tìm thấy user) để chống timing enumeration
                $dummyHash = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
                $hashToCheck = ($kh && !empty($kh['MatKhau'])) ? (string)$kh['MatKhau'] : $dummyHash;
                $passMatch = $kh && password_verify($password, $hashToCheck);

                if ($passMatch) {
                    session_regenerate_id(true);
                    $pwVer = (int)($kh['PasswordVersion'] ?? 1);
                    $_SESSION['user'] = [
                        'id'      => (int)$kh['MaKH'],
                        'name'    => $kh['HoTen'],
                        'email'   => $kh['Email'],
                        'sdt'     => $kh['SoDienThoai'],
                        'dia_chi' => $kh['DiaChi'],
                        'role'    => $kh['VaiTro'] === 'admin' ? 'admin' : 'customer',
                        'pw_ver'  => $pwVer,
                    ];
                    $_SESSION['user_id'] = (int)$kh['MaKH'];
                    $_SESSION['user_role'] = $kh['VaiTro'];
                    $_SESSION['user_pw_ver'] = $pwVer;

                    clearRateLimit('login_acc', $lookupKey);
                    clearRateLimit('login_acc', strtolower((string)$kh['Email']));
                    unset($_SESSION['login_captcha'], $_SESSION['_login_tries']);
                    syncUserWishlistFromDb($pdo, (int)$kh['MaKH']);

                    if ($redirect !== '') {
                        redirect($redirect);
                    }
                    redirect($_SESSION['user']['role'] === 'admin' ? 'admin.php' : 'index.php');
                } else {
                    hitRateLimit('login_ip', $clientIp, 300);
                    hitRateLimit('login_acc', $lookupKey, 300);
                    // Thông báo lỗi chung (chống dò tồn tại tài khoản - Account Enumeration)
                    $error = 'Email/Số điện thoại hoặc mật khẩu không chính xác. Nếu quên mật khẩu, bạn có thể bấm “Quên mật khẩu?” để nhận mã OTP qua Gmail.';
                }
            }
        }
    }

    // Đổi câu hỏi captcha mới
    $n1 = random_int(2, 9);
    $n2 = random_int(1, 8);
    $_SESSION['login_captcha'] = ['q' => "$n1 + $n2 = ?", 'a' => $n1 + $n2];
}

$page_title = 'Đăng Nhập Tài Khoản - 9MEAL9LIFE';
$active_page = 'login';

renderView('login', get_defined_vars());
