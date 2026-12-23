<?php
// logout.php - Đăng xuất an toàn: giữ nguyên cấu hình bảo mật cookie (HttpOnly/SameSite/Strict), xóa session cũ, giữ lại giỏ hàng
require_once __DIR__ . '/config/database.php';

$cart = $_SESSION['cart'] ?? [];

// 1. Xóa toàn bộ biến session
$_SESSION = [];

// 2. Hủy cookie session cũ
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $p['path'],
        'domain'   => $p['domain'],
        'secure'   => $p['secure'],
        'httponly' => $p['httponly'],
        'samesite' => $p['samesite'] ?? 'Lax',
    ]);
}

// 3. Hủy session trên máy chủ
session_destroy();

// 4. Tạo session mới tinh với đầy đủ thuộc tính bảo mật cookie và phục hồi giỏ hàng
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => $secure,
]);
session_start();
session_regenerate_id(true);
$_SESSION['csrf_token'] = bin2hex(random_bytes(24));
$_SESSION['cart'] = is_array($cart) ? $cart : [];
$_SESSION['_flash'] = 'Đăng xuất thành công. Hẹn gặp lại bạn!';

// 5. Về trang chủ
redirect('index.php?logout=1');
