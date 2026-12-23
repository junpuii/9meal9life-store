<?php
// =============================================================================
// contact.php - Liên Hệ & Đóng Góp Ý Kiến 9MEAL9LIFE
// =============================================================================
require_once __DIR__ . '/config/database.php';

$page_title = 'Liên Hệ Cửa Hàng Thực Phẩm - 9MEAL9LIFE';
$active_page = 'contact';

$sentMsg  = '';
$msgType  = 'success';
$oldName  = '';
$oldEmail = '';
$oldPhone = '';
$oldTitle = '';
$oldBody  = '';

$u = getCurrentUser();
if ($u) {
    $oldName  = $u['name'] ?? '';
    $oldEmail = $u['email'] ?? '';
    $oldPhone = $u['sdt'] ?? '';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!isLoggedIn()) {
        redirect('login.php?redirect=' . urlencode('contact.php') . '&reason=login_required');
    }
    $oldName  = trim((string)($_POST['ho_ten'] ?? ''));
    $oldEmail = strtolower(trim((string)($_POST['email'] ?? '')));
    $oldPhone = trim((string)($_POST['so_dien_thoai'] ?? ''));
    $oldTitle = trim((string)($_POST['tieu_de'] ?? 'Tư vấn mâm cơm sơ chế'));
    $oldBody  = trim((string)($_POST['noi_dung'] ?? ''));

    if (!csrfValid()) {
        $sentMsg = 'Phiên bảo mật đã hết hạn. Vui lòng tải lại trang và gửi lại.';
        $msgType = 'error';
    } elseif (mb_strlen($oldName) < 2) {
        $sentMsg = 'Vui lòng nhập họ tên của bạn.';
        $msgType = 'error';
    } elseif ($oldEmail === '' || !filter_var($oldEmail, FILTER_VALIDATE_EMAIL)) {
        $sentMsg = 'Vui lòng nhập địa chỉ Email hợp lệ.';
        $msgType = 'error';
    } elseif (mb_strlen($oldBody) < 6) {
        $sentMsg = 'Nội dung liên hệ quá ngắn. Vui lòng nhập tối thiểu 6 ký tự.';
        $msgType = 'error';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO lienhe (HoTen, Email, SoDienThoai, TieuDe, NoiDung, TrangThai)
                VALUES (:hoten, :email, :sdt, :tieude, :noidung, 'Chưa phản hồi')
            ");
            $stmt->execute([
                ':hoten'   => mb_substr($oldName, 0, 100),
                ':email'   => mb_substr($oldEmail, 0, 100),
                ':sdt'     => mb_substr($oldPhone, 0, 20),
                ':tieude'  => mb_substr($oldTitle, 0, 200),
                ':noidung' => mb_substr($oldBody, 0, 2000),
            ]);

            $sentMsg  = 'Cảm ơn bạn! Bếp trưởng 9MEAL9LIFE đã tiếp nhận thông tin và sẽ phản hồi qua email/SĐT trong 15 phút.';
            $msgType  = 'success';
            $oldTitle = $oldBody = '';
        } catch (PDOException $e) {
            $sentMsg = 'Không thể gửi tin nhắn lúc này. Vui lòng thử lại sau.';
            $msgType = 'error';
        }
    }
}

renderView('contact', get_defined_vars());
