<?php
// =============================================================================
// api/wishlist.php - AJAX Toggle Yêu Thích Sản Phẩm (Wishlist ❤️)
// =============================================================================
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

// BẢO MẬT & PHÂN QUYỀN: Khách chưa đăng nhập chỉ được xem, không lưu yêu thích
if (!isLoggedIn()) {
    echo json_encode([
        'success'       => false,
        'require_login' => true,
        'message'       => 'Vui lòng đăng nhập hoặc đăng ký tài khoản để lưu món yêu thích!',
        'redirect'      => 'login.php'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true) ?? [];
$csrfFromBody = is_array($jsonData) && isset($jsonData['csrf_token']) ? (string)$jsonData['csrf_token'] : null;
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !csrfValid($csrfFromBody)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Phiên làm việc hết hạn hoặc mã CSRF không hợp lệ.'], JSON_UNESCAPED_UNICODE);
    exit;
}
$id = trim($jsonData['id'] ?? $_POST['id'] ?? '');

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'Thiếu mã sản phẩm.']);
    exit;
}

// Kiểm tra sản phẩm có tồn tại không
$stmt = $pdo->prepare("SELECT MaSP, TenSP FROM sanpham WHERE MaSP = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại.']);
    exit;
}

$u = getCurrentUser();
$userId = $u['id'] ?? null;
$sessionId = session_id();

$isLiked = false;
$key = array_search($id, $_SESSION['wishlist'], true);

if ($key !== false) {
    // Đang có -> Xóa khỏi wishlist
    unset($_SESSION['wishlist'][$key]);
    $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
    $isLiked = false;

    try {
        if ($userId) {
            $del = $pdo->prepare("DELETE FROM yeuthich WHERE MaKH = :uid AND MaSP = :pid");
            $del->execute([':uid' => $userId, ':pid' => $id]);
        } else {
            $del = $pdo->prepare("DELETE FROM yeuthich WHERE SessionId = :sid AND MaSP = :pid");
            $del->execute([':sid' => $sessionId, ':pid' => $id]);
        }
    } catch (PDOException $e) {}

    $message = "Đã bỏ yêu thích món “{$product['TenSP']}”.";
} else {
    // Chưa có -> Thêm vào wishlist
    $_SESSION['wishlist'][] = $id;
    $isLiked = true;

    try {
        if ($userId) {
            $ins = $pdo->prepare("INSERT IGNORE INTO yeuthich (MaKH, SessionId, MaSP) VALUES (:uid, :sid, :pid)");
            $ins->execute([':uid' => $userId, ':sid' => $sessionId, ':pid' => $id]);
        } else {
            $ins = $pdo->prepare("INSERT IGNORE INTO yeuthich (MaKH, SessionId, MaSP) VALUES (NULL, :sid, :pid)");
            $ins->execute([':sid' => $sessionId, ':pid' => $id]);
        }
    } catch (PDOException $e) {}

    $message = "Đã thêm “{$product['TenSP']}” vào danh sách Yêu Thích ❤️!";
}

echo json_encode([
    'success'       => true,
    'action'        => $isLiked ? 'added' : 'removed',
    'wishlisted'    => $isLiked,
    'wishlistCount' => count($_SESSION['wishlist']),
    'count'         => count($_SESSION['wishlist']),
    'message'       => $message
], JSON_UNESCAPED_UNICODE);
exit;
