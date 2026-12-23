<?php
// =============================================================================
// FILE: checkout.php - Đặt Hàng & Thanh Toán VietQR 9MEAL9LIFE
// FIX: FK Safety - Validate/Remap MaSP before INSERT into chitietdonhang
//      to prevent chitietdonhang_ibfk_2 violations causing transaction rollbacks.
// =============================================================================

require_once __DIR__ . '/config/database.php';

// BẢO MẬT & PHÂN QUYỀN: Bắt buộc đăng nhập hoặc đăng ký tài khoản để thanh toán
if (!isLoggedIn()) {
    redirect('login.php?redirect=checkout.php&reason=login_required');
}

if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

$currentUser = getCurrentUser();

// ĐỐI SOÁT LẠI GIÁ GIỎ HÀNG TỪ CSDL / BẢNG GIÁ SERVER (CHỐNG PRICE TAMPERING)
$weeklyCatalog = getWeeklyMealCatalog();
$cartIds = array_values(array_unique(array_filter(array_column(array_values($_SESSION['cart']), 'id'))));
$dbPriceMap = [];
if (!empty($cartIds)) {
    $ph = implode(',', array_fill(0, count($cartIds), '?'));
    $stmtPrices = $pdo->prepare("SELECT MaSP, GiaBan FROM sanpham WHERE MaSP IN ($ph)");
    $stmtPrices->execute($cartIds);
    foreach ($stmtPrices->fetchAll(PDO::FETCH_ASSOC) as $pr) {
        $dbPriceMap[$pr['MaSP']] = (float)$pr['GiaBan'];
    }
}
foreach ($_SESSION['cart'] as $cKey => &$cItem) {
    $cItem['qty'] = min(50, max(1, (int)($cItem['qty'] ?? 1)));
    $weeklyDay = (string)($cItem['weekly_day'] ?? '');
    if ($weeklyDay !== '' && isset($weeklyCatalog[$weeklyDay])) {
        $cItem['price'] = (float)$weeklyCatalog[$weeklyDay]['price'];
    } elseif (isset($dbPriceMap[$cItem['id'] ?? ''])) {
        $base = $dbPriceMap[$cItem['id']];
        $portionStr = (string)($cItem['portion'] ?? '1 Người');
        if ($portionStr === 'Mua kèm ưu đãi (-20%)') {
            $cItem['price'] = round(($base * 0.8) / 1000) * 1000;
        } elseif ($portionStr === 'Combo Phối Vị (-10%)') {
            $cItem['price'] = round(($base * 0.9) / 1000) * 1000;
        } else {
            $cItem['price'] = calculatePortionPrice($base, $portionStr);
        }
    }
}
unset($cItem);

$voucherCalc = recalculateCartVoucher($pdo);
$subtotal    = getCartTotal();
$discount    = $voucherCalc['discount'];
$shipping    = ($subtotal >= 150000 || $subtotal === 0.0) ? 0.0 : 25000.0;
$grandTotal  = max(0.0, $subtotal - $discount + $shipping);

$errorMsg = '';

// =============================================================================
// HELPER: Batch-validate all cart MaSP against sanpham table
// Returns array of valid MaSP => true
// =============================================================================
function validateCartMaSP(PDO $pdo, array $cart): array {
    if (empty($cart)) {
        return [];
    }
    $ids = array_values(array_unique(array_column(array_values($cart), 'id')));
    if (empty($ids)) {
        return [];
    }
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT MaSP FROM sanpham WHERE MaSP IN ($placeholders)");
    $stmt->execute($ids);
    $valid = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $valid[$row['MaSP']] = true;
    }
    return $valid;
}

// FALLBACK_MASP: a guaranteed-to-exist product used when cart item MaSP is invalid.
// Using 9M_GD_BAROI (Ba chỉ kho tiêu) as the universal fallback.
// This ensures the order detail row is always insertable without FK error.
define('CHECKOUT_FALLBACK_MASP', '9M_GD_BAROI');

// =============================================================================
// Xử lý đặt hàng
// =============================================================================
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!csrfValid()) {
        $errorMsg = 'Phiên làm việc đã hết hạn. Vui lòng gửi lại.';
    } else {
        $hoten   = trim($_POST['ho_ten']           ?? '');
        $sdt     = trim($_POST['so_dien_thoai']    ?? '');
        $diachi  = trim($_POST['dia_chi']           ?? '');
        $khunggio = trim($_POST['khung_gio']        ?? 'Bữa trưa (10:00 - 11:30)');
        $pttt    = trim($_POST['pttt']              ?? 'VietQR Techcombank');
        $ghichu  = trim($_POST['ghi_chu']           ?? '');
        $isDemoLecturer = isset($_POST['demo_lecturer_paid']) && $_POST['demo_lecturer_paid'] === '1';

        if (empty($hoten) || empty($sdt) || empty($diachi)) {
            $errorMsg = 'Vui lòng điền đầy đủ Họ tên, Số điện thoại và Địa chỉ nhận hàng.';
        } else {
            // -----------------------------------------------------------------
            // PRE-VALIDATE: Batch-check all cart item MaSP BEFORE transaction
            // This prevents FK constraint violations (chitietdonhang_ibfk_2)
            // that cause silent rollbacks and lost orders.
            // -----------------------------------------------------------------
            $validMaSPs = validateCartMaSP($pdo, $_SESSION['cart']);

            // Ensure the fallback MaSP is itself valid (safety net)
            if (!isset($validMaSPs[CHECKOUT_FALLBACK_MASP])) {
                // Pick any valid product as the fallback
                $firstValid = $pdo->query("SELECT MaSP FROM sanpham ORDER BY MaSP LIMIT 1")->fetchColumn();
                if ($firstValid) {
                    define('_RUNTIME_FALLBACK', $firstValid);
                }
            }
            $fallbackMaSP = defined('_RUNTIME_FALLBACK') ? _RUNTIME_FALLBACK : CHECKOUT_FALLBACK_MASP;

            try {
                $pdo->beginTransaction();

                // Tạo mã đơn hàng chuẩn 9MEAL9LIFE bằng CSPRNG (900.000 tổ hợp/ngày)
                $orderId       = '9M' . date('ymd') . random_int(100000, 999999);
                $maKH          = $currentUser['id'] ?? null;
                if ($maKH !== null) {
                    $chkCust = $pdo->prepare("SELECT MaKH FROM khachhang WHERE MaKH = ? LIMIT 1");
                    $chkCust->execute([$maKH]);
                    if (!$chkCust->fetch()) {
                        $maKH = null;
                    }
                }
                // Mọi đơn mới đặt luôn khởi tạo ở Bước 1 "Bếp nhận đơn" để đồng bộ chính xác theo điều phối từ Admin
                $initialStatus = 'Bếp nhận đơn';

                // Thêm vào bảng donhang
                $stmtOrder = $pdo->prepare("
                    INSERT INTO donhang (
                        MaDonHang, MaKH, HoTenNguoiNhan, SoDienThoaiNhan, DiaChiGiao,
                        KhungGioGiao, PhuongThucThanhToan, TongTien, GiamGia, PhiVanChuyen,
                        ThanhTien, TrangThai, NguoiSoChe, Shipper, GhiChu
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmtOrder->execute([
                    $orderId, $maKH, $hoten, $sdt, $diachi,
                    $khunggio, $pttt, $subtotal, $discount, $shipping,
                    $grandTotal, $initialStatus, 'Bếp Nhà 9MEAL9LIFE', '9MEAL Express', $ghichu
                ]);

                // Thêm từng món vào chitietdonhang & trừ tồn kho
                $stmtItem = $pdo->prepare("
                    INSERT INTO chitietdonhang (MaDonHang, MaSP, TenSP, SoLuong, KhauPhan, DonGia, ThanhTien)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmtStock = $pdo->prepare(
                    "UPDATE sanpham SET TonKho = GREATEST(0, TonKho - ?), LuotBan = LuotBan + ? WHERE MaSP = ?"
                );

                foreach ($_SESSION['cart'] as $item) {
                    $itemId    = (string)($item['id'] ?? '');
                    $itemTotal = (float)$item['price'] * (int)$item['qty'];

                    // FK SAFETY: If MaSP doesn't exist in sanpham, use fallback.
                    // TenSP is kept as the original cart item name so the order still
                    // records what the customer actually ordered (readable in admin).
                    $safeMaSP   = isset($validMaSPs[$itemId]) ? $itemId : $fallbackMaSP;
                    $isRemapped = ($safeMaSP !== $itemId);

                    $stmtItem->execute([
                        $orderId,
                        $safeMaSP,
                        $item['name'],          // Always use original name from cart
                        (int)$item['qty'],
                        $item['portion'],
                        (float)$item['price'],
                        $itemTotal
                    ]);

                    // Only deduct stock from the ACTUAL product if it validly exists
                    if (!$isRemapped) {
                        $stmtStock->execute([(int)$item['qty'], (int)$item['qty'], $safeMaSP]);
                    }
                    // If remapped: skip stock deduction (the item wasn't a real product)
                }

                // Cập nhật voucher nếu dùng
                if (!empty($_SESSION['voucher']['code'])) {
                    $vCode  = $_SESSION['voucher']['code'];
                    $stmtV  = $pdo->prepare(
                        "UPDATE magiamgia SET DaDung = DaDung + 1, ConLai = GREATEST(0, ConLai - 1) WHERE MaCode = ? OR MaVoucher = ?"
                    );
                    $stmtV->execute([$vCode, $vCode]);
                }

                $pdo->commit();

                // Xóa giỏ hàng & voucher
                unset($_SESSION['cart'], $_SESSION['voucher']);

                // Chuyển hướng tới trang theo dõi đơn hàng
                redirect('orders.php?order_id=' . urlencode($orderId) . '&phone=' . urlencode($sdt) . '&created=1');

            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                error_log('[9MEAL9LIFE Checkout Error] ' . $e->getMessage());
                $errorMsg = 'Đã xảy ra lỗi khi khởi tạo đơn hàng. Vui lòng thử lại sau ít giây.';
            }
        }
    }
}

// Chuẩn bị dữ liệu hiển thị VietQR Techcombank 9MEAL9LIFE
$tempOrderId = '9M' . date('ymd') . random_int(100000, 999999);
$qrAmount    = (int)$grandTotal;
$qrInfo      = urlencode("9MEAL " . $tempOrderId);
$vietQrUrl   = "https://img.vietqr.io/image/970407-19038446476015-compact2.png?amount={$qrAmount}&addInfo={$qrInfo}&accountName=9MEAL9LIFE%20STORE";

$page_title  = 'Thanh Toán Mâm Cơm - 9MEAL9LIFE';
$active_page = 'cart';

renderView('checkout', get_defined_vars());
