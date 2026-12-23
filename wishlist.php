<?php
// =============================================================================
// wishlist.php - Danh Sách Món Ăn Yêu Thích (Wishlist ❤️)
// =============================================================================
require_once __DIR__ . '/config/database.php';

// BẢO MẬT & PHÂN QUYỀN: Bắt buộc đăng nhập để xem danh sách món ăn yêu thích cá nhân
if (!isLoggedIn()) {
    redirect('login.php?redirect=wishlist.php&reason=login_required');
}

$page_title = 'Món Ăn Yêu Thích - 9MEAL9LIFE';
$active_page = 'wishlist';

$currentUser = getCurrentUser();
if ($currentUser && !empty($currentUser['id'])) {
    syncUserWishlistFromDb($pdo, (int)$currentUser['id']);
}

$wishlistIds = $_SESSION['wishlist'] ?? [];
$items = [];

if (!empty($wishlistIds)) {
    $placeholders = implode(',', array_fill(0, count($wishlistIds), '?'));
    $stmt = $pdo->prepare("
        SELECT sp.*, dm.TenDM 
        FROM sanpham sp
        JOIN danhmuc dm ON sp.MaDM = dm.MaDM
        WHERE sp.MaSP IN ($placeholders)
        ORDER BY FIELD(sp.MaSP, $placeholders)
    ");
    // repeat placeholders twice for IN and FIELD
    $params = array_merge($wishlistIds, $wishlistIds);
    $stmt->execute($params);
    $items = $stmt->fetchAll();
}

$allRatings = getAllProductRatings($pdo);

renderView('wishlist', get_defined_vars());
