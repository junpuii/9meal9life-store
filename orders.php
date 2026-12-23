<?php
// =============================================================================
// FILE: orders.php - Tra Cứu & Quản Lý Đơn Hàng 9MEAL9LIFE
// TÍCH HỢP TÍNH NĂNG 2: IN HÓA ĐƠN BÁN LẺ & BIÊN LAI ĐẶT HÀNG CHO KHÁCH HÀNG
// =============================================================================

require_once __DIR__ . '/config/database.php';

$currentUser = getCurrentUser();
$orderId = trim($_GET['order_id'] ?? $_POST['order_id'] ?? $_POST['cancel_order_id'] ?? '');
$phone = trim($_GET['phone'] ?? $_POST['phone'] ?? $_POST['cancel_phone'] ?? '');
$action = $_POST['action'] ?? $_GET['action'] ?? '';

$msg = '';
$msgType = 'success';

// ---------- TÍNH NĂNG 2: CHẾ ĐỘ IN HÓA ĐƠN BÁN LẺ KHÁCH HÀNG (PRINT INVOICE) ----------
if ($action === 'print_invoice') {
    $printId = trim($_GET['order_id'] ?? '');
    $stmtO = $pdo->prepare("SELECT * FROM donhang WHERE MaDonHang = :id LIMIT 1");
    $stmtO->execute([':id' => $printId]);
    $order = $stmtO->fetch();
    if (!$order) {
        die('Không tìm thấy đơn hàng cần in hóa đơn!');
    }
    // Xác minh quyền truy cập hóa đơn (chống IDOR: đơn thuộc tài khoản chỉ chủ tài khoản hoặc Admin được xem)
    $isOwner = false;
    if (isAdmin()) {
        $isOwner = true;
    } elseif ($currentUser && !empty($currentUser['id']) && !empty($order['MaKH']) && (int)$order['MaKH'] === (int)$currentUser['id']) {
        $isOwner = true;
    } elseif (empty($order['MaKH']) && $phone !== '' && trim((string)$order['SoDienThoaiNhan']) === $phone) {
        $isOwner = true;
    }
    if (!$isOwner) {
        http_response_code(403);
        die('Bạn không có quyền truy cập hoặc xem hóa đơn này!');
    }
    $stmtItems = $pdo->prepare("SELECT * FROM chitietdonhang WHERE MaDonHang = :id");
    $stmtItems->execute([':id' => $printId]);
    $items = $stmtItems->fetchAll();

    renderView('orders_invoice', compact('order', 'items', 'phone'));
    exit;
}

// Xử lý gửi đánh giá món ăn (Step 5 & 6)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $action === 'submit_review') {
    if (!isLoggedIn()) {
        redirect('login.php?redirect=' . urlencode('orders.php?order_id=' . $orderId . '&phone=' . $phone) . '&reason=login_required');
    }
    if (!csrfValid()) {
        $msg = 'Phiên làm việc đã hết hạn hoặc mã xác thực không hợp lệ. Vui lòng thử lại.';
        $msgType = 'error';
    } else {
        $maSP = trim($_POST['ma_sp'] ?? '');
        $soSao = max(1, min(5, (int)($_POST['so_sao'] ?? 5)));
        $binhLuan = trim($_POST['binh_luan'] ?? '');
        $tenNguoi = !empty($currentUser['name']) ? $currentUser['name'] : 'Khách hàng 9MEAL';

        $reviewBlocked = false;
        if ($orderId !== '') {
            $stmtRevOrd = $pdo->prepare("SELECT TrangThai FROM donhang WHERE MaDonHang = ? LIMIT 1");
            $stmtRevOrd->execute([$orderId]);
            $revOrdStatus = $stmtRevOrd->fetchColumn();
            if ($revOrdStatus === 'Đã hủy') {
                $reviewBlocked = true;
                $msg = 'Không thể đánh giá món ăn cho đơn hàng đã hủy.';
                $msgType = 'error';
            }
        }

        if (!$reviewBlocked && !empty($maSP)) {
            $stmtInsR = $pdo->prepare("INSERT INTO danhgia (MaSP, MaKH, TenNguoiDanhGia, SoSao, BinhLuan, NgayDanhGia) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmtInsR->execute([$maSP, $currentUser['id'] ?? null, $tenNguoi, $soSao, $binhLuan]);
            $msg = "⭐ Cảm ơn bạn đã gửi đánh giá món ăn! Bếp Trưởng 9MEAL9LIFE luôn lắng nghe để phục vụ bạn tốt hơn.";
            $msgType = 'success';
        }
    }
}

// Xử lý hủy đơn hàng (UC21)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $action === 'cancel_order') {
    if (!isLoggedIn()) {
        redirect('login.php?redirect=' . urlencode('orders.php?order_id=' . $orderId . '&phone=' . $phone) . '&reason=login_required');
    }
    if (!csrfValid()) {
        $msg = 'Phiên làm việc đã hết hạn.';
        $msgType = 'error';
    } else {
        $cancelId = trim($_POST['cancel_order_id'] ?? '');
        $cancelPhone = trim($_POST['cancel_phone'] ?? $phone);
        $stmtChk = $pdo->prepare("SELECT * FROM donhang WHERE MaDonHang = ?");
        $stmtChk->execute([$cancelId]);
        $o = $stmtChk->fetch();

        // Xác minh quyền sở hữu đơn hàng (Admin, đúng chủ tài khoản MaKH, hoặc khách vãng lai không có MaKH khớp SĐT)
        $canCancel = false;
        if ($o) {
            if (isAdmin()) {
                $canCancel = true;
            } elseif (!empty($o['MaKH'])) {
                $canCancel = ($currentUser && !empty($currentUser['id']) && (int)$o['MaKH'] === (int)$currentUser['id']);
            } elseif ($cancelPhone !== '' && trim((string)$o['SoDienThoaiNhan']) === $cancelPhone) {
                $canCancel = true;
            }
        }

        if (!$canCancel) {
            $msg = 'Bạn không có quyền hủy đơn hàng này!';
            $msgType = 'error';
        } elseif ($o['TrangThai'] === 'Bếp nhận đơn') {
            try {
                $pdo->beginTransaction();
                // Hoàn lại tồn kho
                $stmtItems = $pdo->prepare("SELECT MaSP, SoLuong FROM chitietdonhang WHERE MaDonHang = ?");
                $stmtItems->execute([$cancelId]);
                $items = $stmtItems->fetchAll();

                $stmtRestore = $pdo->prepare("UPDATE sanpham SET TonKho = TonKho + ?, LuotBan = GREATEST(0, LuotBan - ?) WHERE MaSP = ?");
                foreach ($items as $it) {
                    $stmtRestore->execute([(int)$it['SoLuong'], (int)$it['SoLuong'], $it['MaSP']]);
                }

                $stmtUpdate = $pdo->prepare("UPDATE donhang SET TrangThai = 'Đã hủy' WHERE MaDonHang = ?");
                $stmtUpdate->execute([$cancelId]);
                $pdo->commit();

                $msg = '✅ Đã hủy đơn hàng thành công và hoàn trả số lượng vào kho bếp.';
            } catch (Exception $e) {
                $pdo->rollBack();
                error_log('[9MEAL9LIFE Cancel Order Error] ' . $e->getMessage());
                $msg = 'Không thể hủy đơn hàng lúc này. Vui lòng thử lại sau.';
                $msgType = 'error';
            }
        } else {
            $msg = 'Không thể hủy đơn hàng này do Bếp đã bắt đầu sơ chế đóng gói hoặc đơn đã giao.';
            $msgType = 'error';
        }
    }
}

// Truy vấn đơn hàng cụ thể nếu có (có rate-limit chống dò mã đơn)
$selectedOrder = null;
$orderItems = [];
if (!empty($orderId)) {
    $lookupRetry = 0;
    $clientIp = getClientIp();
    if (!isAdmin() && !checkRateLimit('order_lookup', $clientIp, 25, 300, $lookupRetry)) {
        $msg = 'Bạn tra cứu đơn hàng quá nhanh. Vui lòng đợi vài phút rồi thử lại.';
        $msgType = 'error';
    } else {
        $stmtO = $pdo->prepare("SELECT * FROM donhang WHERE MaDonHang = ?");
        $stmtO->execute([$orderId]);
        $foundOrder = $stmtO->fetch();

        if ($foundOrder) {
            $canView = false;
            if (isAdmin()) {
                $canView = true;
            } elseif ($currentUser && !empty($currentUser['id']) && !empty($foundOrder['MaKH']) && (int)$foundOrder['MaKH'] === (int)$currentUser['id']) {
                $canView = true;
            } elseif (empty($foundOrder['MaKH']) && $phone !== '' && trim((string)$foundOrder['SoDienThoaiNhan']) === $phone) {
                $canView = true;
            }

            if ($canView) {
                $selectedOrder = $foundOrder;
                $stmtI = $pdo->prepare("SELECT * FROM chitietdonhang WHERE MaDonHang = ?");
                $stmtI->execute([$orderId]);
                $orderItems = $stmtI->fetchAll();
            } else {
                hitRateLimit('order_lookup', $clientIp, 300);
                $msg = 'Bạn không có quyền truy cập đơn hàng này. Vui lòng đăng nhập đúng tài khoản đặt hàng.';
                $msgType = 'error';
            }
        } else {
            hitRateLimit('order_lookup', $clientIp, 300);
            $msg = 'Không tìm thấy đơn hàng với mã đã nhập.';
            $msgType = 'error';
        }
    }
}

// Lấy danh sách lịch sử đơn nếu người dùng đã đăng nhập
$userOrders = [];
if ($currentUser && !empty($currentUser['id'])) {
    $stmtList = $pdo->prepare("SELECT * FROM donhang WHERE MaKH = ? ORDER BY NgayDat DESC LIMIT 15");
    $stmtList->execute([(int)$currentUser['id']]);
    $userOrders = $stmtList->fetchAll();

    if (empty($selectedOrder) && !empty($userOrders)) {
        $selectedOrder = $userOrders[0];
        $stmtI = $pdo->prepare("SELECT * FROM chitietdonhang WHERE MaDonHang = ?");
        $stmtI->execute([$selectedOrder['MaDonHang']]);
        $orderItems = $stmtI->fetchAll();
    }
}

$page_title = 'Theo Dõi & Tra Cứu Đơn Hàng - 9MEAL9LIFE';
$active_page = 'orders';

renderView('orders', get_defined_vars());
