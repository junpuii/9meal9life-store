<?php
// =============================================================================
// FILE: change_password.php - Đổi Mật Khẩu Tài Khoản 9MEAL9LIFE
// Hardened: Rate limit, strong password policy, PasswordVersion bump (logout other devices)
// =============================================================================
require_once __DIR__ . '/config/database.php';

$currentUser = getCurrentUser();
if (!$currentUser || empty($currentUser['id'])) {
    $_SESSION['login_error'] = 'Vui lòng đăng nhập để thực hiện đổi mật khẩu tài khoản.';
    redirect('login.php?redirect=' . urlencode('change_password.php'));
}

$msg = '';
$msgType = 'info';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $rateKey = 'uid_' . (int)$currentUser['id'] . '_' . getClientIp();
    $retryAfter = 0;

    if (!csrfValid()) {
        $msg = 'Phiên bảo mật hết hạn, vui lòng tải lại trang và thử lại.';
        $msgType = 'error';
    } elseif (!checkRateLimit('change_pwd', $rateKey, 5, 900, $retryAfter)) {
        $waitMin = max(1, (int)ceil($retryAfter / 60));
        $msg = "Bạn đã nhập sai mật khẩu hiện tại quá nhiều lần. Vui lòng thử lại sau khoảng {$waitMin} phút.";
        $msgType = 'error';
    } else {
        $currentPass = (string)($_POST['current_password'] ?? '');
        $newPass     = (string)($_POST['new_password'] ?? '');
        $confirmPass = (string)($_POST['confirm_password'] ?? '');
        $pwErr       = '';
        $isAdminUser = (($currentUser['role'] ?? '') === 'admin');

        if ($currentPass === '' || $newPass === '' || $confirmPass === '') {
            $msg = 'Vui lòng điền đầy đủ cả 3 mục mật khẩu.';
            $msgType = 'error';
        } elseif (!validateStrongPassword($newPass, $pwErr, $isAdminUser)) {
            $msg = $pwErr;
            $msgType = 'error';
        } elseif ($newPass !== $confirmPass) {
            $msg = 'Xác nhận mật khẩu mới không trùng khớp. Vui lòng gõ lại chính xác.';
            $msgType = 'error';
        } elseif ($newPass === $currentPass) {
            $msg = 'Mật khẩu mới không được trùng với mật khẩu hiện tại.';
            $msgType = 'error';
        } else {
            $stmt = $pdo->prepare("SELECT MaKH, HoTen, Email, MatKhau, PasswordVersion, VaiTro FROM khachhang WHERE MaKH = :id LIMIT 1");
            $stmt->execute([':id' => $currentUser['id']]);
            $kh = $stmt->fetch();

            $isMatch = $kh && password_verify($currentPass, (string)$kh['MatKhau']);

            if (!$isMatch) {
                hitRateLimit('change_pwd', $rateKey, 900);
                $msg = 'Mật khẩu hiện tại không chính xác. Nếu quên, bạn có thể dùng tính năng Quên Mật Khẩu.';
                $msgType = 'error';
            } else {
                $newHash = password_hash($newPass, PASSWORD_BCRYPT);
                $newPwVer = (int)($kh['PasswordVersion'] ?? 1) + 1;
                $upStmt = $pdo->prepare("UPDATE khachhang SET MatKhau = :h, PasswordVersion = :ver WHERE MaKH = :id");
                $upStmt->execute([
                    ':h'   => $newHash,
                    ':ver' => $newPwVer,
                    ':id'  => $kh['MaKH'],
                ]);
                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_regenerate_id(true);
                }
                $_SESSION['user']['pw_ver'] = $newPwVer;
                $_SESSION['user_pw_ver'] = $newPwVer;
                clearRateLimit('change_pwd', $rateKey);

                $msg = 'Đổi mật khẩu thành công! Mật khẩu mới đã được cập nhật và các phiên đăng nhập ở thiết bị khác đã được đăng xuất an toàn.';
                $msgType = 'success';
            }
        }
    }
}

$page_title = 'Đổi Mật Khẩu Tài Khoản - 9MEAL9LIFE';
$active_page = 'change_password';

renderView('change_password', get_defined_vars());
