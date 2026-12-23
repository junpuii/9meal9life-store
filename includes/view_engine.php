<?php
// =============================================================================
// FILE: includes/view_engine.php - LIGHTWEIGHT MVC VIEW ENGINE 2026
// Hệ thống View Engine MVC Chuẩn: Controller thuần PHP 100% -> Render View
// =============================================================================

if (!function_exists('renderView')) {
    /**
     * Nạp và render view từ thư mục views/
     *
     * @param string $viewName Tên view (vd: 'home', 'products', 'cart')
     * @param array $data Mảng dữ liệu truyền sang view
     * @return void
     */
    function renderView(string $viewName, array $data = []): void {
        global $pdo, $currentUser, $cartCount, $cartTotal, $wishlistCount, $page_title, $active_page;

        // Tự động gán ngữ cảnh toàn cục nếu chưa có trong data
        if (!isset($data['pdo']) && isset($pdo)) {
            $data['pdo'] = $pdo;
        }
        if (!isset($data['currentUser']) && function_exists('getCurrentUser')) {
            $data['currentUser'] = getCurrentUser();
        }
        if (!isset($data['cartCount']) && function_exists('getCartCount')) {
            $data['cartCount'] = getCartCount();
        }
        if (!isset($data['cartTotal']) && function_exists('getCartTotal')) {
            $data['cartTotal'] = getCartTotal();
        }
        if (!isset($data['wishlistCount']) && function_exists('getWishlistCount')) {
            $data['wishlistCount'] = getWishlistCount();
        }

        // Đẩy $data thành các biến cục bộ trong phạm vi view
        extract($data, EXTR_SKIP);

        // Đồng bộ biến header / layout
        if (isset($page_title)) {
            $GLOBALS['page_title'] = $page_title;
        }
        if (isset($active_page)) {
            $GLOBALS['active_page'] = $active_page;
        }

        $baseName = preg_replace('/(\.view)?\.php$/', '', $viewName);
        $candidates = [
            __DIR__ . '/../views/' . $baseName . '.view.php',
            __DIR__ . '/../views/' . $baseName . '.php',
            __DIR__ . '/../' . $viewName,
        ];

        $viewPath = null;
        foreach ($candidates as $cand) {
            if (file_exists($cand)) {
                $viewPath = $cand;
                break;
            }
        }

        if ($viewPath === null) {
            throw new RuntimeException("Lỗi MVC View Engine: Không tìm thấy file view [{$viewName}] tại thư mục views/");
        }

        require $viewPath;
    }
}
