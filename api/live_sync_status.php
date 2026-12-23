<?php
// =============================================================================
// FILE: api/live_sync_status.php - LIGHTWEIGHT CROSS-TAB SYNC STATUS API
// =============================================================================

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

require_once __DIR__ . '/../config/database.php';

try {
    $isAdminUser = isAdmin();
    $currentUser = getCurrentUser();
    session_write_close(); // GIẢI PHÓNG SESSION LOCK TỨC THÌ (TRIỆT TIÊU BLOCKING REQUEST)

    $orderId = trim($_GET['order_id'] ?? '');
    $phone = trim($_GET['phone'] ?? '');
    $maSP = trim($_GET['ma_sp'] ?? '');
    $scope = trim($_GET['scope'] ?? '');

    // 1. Trạng thái đơn hàng cụ thể (có xác minh quyền chống rò rỉ IDOR)
    $orderStatus = null;
    if ($orderId !== '') {
        $stmtSingle = $pdo->prepare("SELECT MaKH, SoDienThoaiNhan, TrangThai FROM donhang WHERE MaDonHang = ? LIMIT 1");
        $stmtSingle->execute([$orderId]);
        $rowOrder = $stmtSingle->fetch(PDO::FETCH_ASSOC);
        if ($rowOrder) {
            $canSeeOrder = $isAdminUser
                || ($currentUser && !empty($currentUser['id']) && !empty($rowOrder['MaKH']) && (int)$rowOrder['MaKH'] === (int)$currentUser['id'])
                || (empty($rowOrder['MaKH']) && $phone !== '' && trim((string)$rowOrder['SoDienThoaiNhan']) === $phone);
            if ($canSeeOrder) {
                $orderStatus = (string)$rowOrder['TrangThai'];
            }
        }
    }

    // 2. Khách hàng chỉ theo dõi 1 đơn hàng -> trả nhẹ tức thì, không quét toàn bảng
    if (!$isAdminUser && $orderId !== '' && $scope !== 'stock') {
        echo json_encode([
            'success'      => true,
            'timestamp'    => time(),
            'order_status' => $orderStatus,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 3. Tồn kho sản phẩm (cho products.php & Admin) - Checksum siêu nhẹ <0.5ms không GROUP_CONCAT
    $stmtStock = $pdo->query("
        SELECT 
            COALESCE(SUM(TonKho), 0) as total_stock,
            COUNT(*) as total_products,
            COALESCE(MAX(NgayTao), '') as latest_product_time,
            COALESCE(SUM(LuotBan), 0) as total_sold
        FROM sanpham
    ");
    $stockData = $stmtStock->fetch(PDO::FETCH_ASSOC) ?: [];
    $totalStock = (int)($stockData['total_stock'] ?? 0);
    $totalProducts = (int)($stockData['total_products'] ?? 0);
    $latestProductTime = (string)($stockData['latest_product_time'] ?? '');
    $totalSold = (int)($stockData['total_sold'] ?? 0);
    $stockHash = md5($totalStock . '|' . $totalProducts . '|' . $latestProductTime . '|' . $totalSold);

    $productStock = null;
    if ($maSP !== '') {
        $stmtP = $pdo->prepare("SELECT TonKho FROM sanpham WHERE MaSP = ? LIMIT 1");
        $stmtP->execute([$maSP]);
        $pStockVal = $stmtP->fetchColumn();
        if ($pStockVal !== false) {
            $productStock = (int)$pStockVal;
        }
    }

    // Khách hàng chỉ kiểm tra tồn kho cửa hàng -> không cần quét bảng donhang
    if (!$isAdminUser) {
        echo json_encode([
            'success'       => true,
            'timestamp'     => time(),
            'stock_hash'    => $stockHash,
            'order_status'  => $orderStatus,
            'product_stock' => $productStock,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 4. Đầy đủ dữ liệu đồng bộ thời gian thực dành riêng cho Quản Trị Viên (Admin) - Checksum siêu nhẹ <0.5ms
    $stmtOrders = $pdo->query("
        SELECT 
            COUNT(*) as total_orders,
            COALESCE(SUM(CASE WHEN TrangThai NOT IN ('Đã hủy') THEN ThanhTien ELSE 0 END), 0) as total_revenue,
            COALESCE(MAX(NgayDat), '') as latest_order_time,
            COALESCE(SUM(CASE WHEN TrangThai = 'Chờ xử lý' THEN 1 ELSE 0 END), 0) as pending_orders,
            COALESCE(SUM(CASE WHEN TrangThai = 'Đang giao' THEN 1 ELSE 0 END), 0) as shipping_orders
        FROM donhang
    ");
    $orderData = $stmtOrders->fetch(PDO::FETCH_ASSOC) ?: [];

    $totalOrders = (int)($orderData['total_orders'] ?? 0);
    $totalRevenue = (float)($orderData['total_revenue'] ?? 0.0);
    $latestOrderTime = (string)($orderData['latest_order_time'] ?? '');
    $pendingOrders = (int)($orderData['pending_orders'] ?? 0);
    $shippingOrders = (int)($orderData['shipping_orders'] ?? 0);
    $ordersHash = md5($totalOrders . '|' . $totalRevenue . '|' . $latestOrderTime . '|' . $pendingOrders . '|' . $shippingOrders);

    echo json_encode([
        'success'           => true,
        'timestamp'         => time(),
        'orders_count'      => $totalOrders,
        'revenue'           => $totalRevenue,
        'total_revenue'     => $totalRevenue,
        'orders_hash'       => $ordersHash,
        'stock_hash'        => $stockHash,
        'order_status'      => $orderStatus,
        'product_stock'     => $productStock,
        'latest_order_time' => $orderData['latest_order_time'] ?? ''
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    error_log('[9MEAL9LIFE Live Sync Error] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Lỗi đồng bộ dữ liệu hệ thống.'
    ], JSON_UNESCAPED_UNICODE);
}
