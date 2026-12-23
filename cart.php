<?php
// =============================================================================
// cart.php - Giỏ Hàng & Xử Lý Đặt Mua 9MEAL9LIFE
// =============================================================================

require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
          || isset($_POST['ajax']) || isset($_GET['ajax']);

// BẢO MẬT & PHÂN QUYỀN: Khách chưa đăng nhập chỉ được xem, không thực hiện được thao tác giỏ hàng
if (!empty($action)) {
    if (!isLoggedIn()) {
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success'       => false,
                'require_login' => true,
                'message'       => 'Vui lòng đăng nhập hoặc đăng ký tài khoản để tiếp tục!',
                'redirect'      => 'login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? 'cart.php')
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        redirect('login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? 'cart.php') . '&reason=login_required');
    }

    // Chặn thao tác thay đổi giỏ hàng bằng GET hoặc thiếu CSRF token hợp lệ
    $mutatingActions = ['add', 'add_multiple', 'add_bundle', 'add_pair', 'add_weekly_combo', 'update', 'delete'];
    if (in_array($action, $mutatingActions, true)) {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !csrfValid()) {
            if ($isAjax) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Phiên làm việc đã hết hạn hoặc yêu cầu không hợp lệ (CSRF). Vui lòng tải lại trang.'
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }
            redirect('cart.php');
        }
    }
}


// ---------- 1. XỬ LÝ ACTION: THÊM VÀO GIỎ (ADD) ----------
if ($action === 'add') {
    $id = trim($_POST['id'] ?? '');
    $qty = min(50, max(1, (int)($_POST['qty'] ?? 1)));
    $portion = trim($_POST['khau_phan'] ?? '1 Người');

    $stmt = $pdo->prepare("SELECT * FROM sanpham WHERE MaSP = :id");
    $stmt->execute([':id' => $id]);
    $prod = $stmt->fetch();

    if ($prod) {
        $calculatedPrice = calculatePortionPrice((float)$prod['GiaBan'], $portion);
        $cartKey = $id . '_' . md5($portion);

        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'id'       => $prod['MaSP'],
                'name'     => $prod['TenSP'],
                'image'    => $prod['HinhAnh'],
                'portion'  => $portion,
                'price'    => $calculatedPrice,
                'qty'      => $qty,
            ];
        }

        $cartCount = getCartCount();
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success'   => true,
                'message'   => 'Đã thêm mâm cơm vào giỏ hàng!',
                'cartCount' => $cartCount,
                'cartTotal' => getCartTotal(),
            ]);
            exit;
        }
        redirect('cart.php');
    } else {
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy sản phẩm.']);
            exit;
        }
        redirect('products.php');
    }
}

// ---------- 1.2 THÊM NHIỀU NGUYÊN LIỆU HOẶC TRỌN BỘ MÂM COCKPIT (TỦ LẠNH & COCKPIT) ----------
if ($action === 'add_multiple') {
    $rawIds = trim($_POST['ids'] ?? $_GET['ids'] ?? '');
    $ids = array_filter(array_map('trim', explode(',', $rawIds)));
    $rawPortion = trim($_POST['portion'] ?? $_POST['khau_phan'] ?? $_GET['portion'] ?? $_GET['khau_phan'] ?? '1 Người');
    $portion = match ($rawPortion) {
        '2', '2 Người' => '2 Người',
        '4', '3-4 Người', '4 Người' => '3-4 Người',
        '6', '5-6 Người', '6 Người', 'Gia đình 5-6 Người' => 'Gia đình 5-6 Người',
        default => '1 Người',
    };
    $addedCount = 0;

    if (!empty($ids)) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM sanpham WHERE MaSP IN ($placeholders)");
        $stmt->execute(array_values($ids));
        $prods = $stmt->fetchAll();

        foreach ($prods as $prod) {
            $calculatedPrice = calculatePortionPrice((float)$prod['GiaBan'], $portion);
            $cartKey = $prod['MaSP'] . '_' . md5($portion);
            if (isset($_SESSION['cart'][$cartKey])) {
                $_SESSION['cart'][$cartKey]['qty'] += 1;
            } else {
                $_SESSION['cart'][$cartKey] = [
                    'id'      => $prod['MaSP'],
                    'name'    => $prod['TenSP'],
                    'image'   => $prod['HinhAnh'],
                    'portion' => $portion,
                    'price'   => $calculatedPrice,
                    'qty'     => 1,
                ];
            }
            $addedCount++;
        }
    }

    $cartCount = getCartCount();
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success'    => true,
            'message'    => "Đã thêm {$addedCount} nguyên liệu còn thiếu vào giỏ hàng!",
            'addedCount' => $addedCount,
            'cartCount'  => $cartCount,
            'cartTotal'  => getCartTotal(),
        ]);
        exit;
    }
    redirect('cart.php');
}

// ---------- 1.3 THÊM SET & MÓN MUA KÈM ƯU ĐÃI (BUNDLE ADD-ON - MỤC 3) ----------
if ($action === 'add_bundle') {
    $mainId = trim($_POST['main_id'] ?? '');
    $mainQty = max(1, (int)($_POST['qty'] ?? 1));
    $portion = trim($_POST['portion'] ?? '1 Người');
    $addonIdsRaw = $_POST['addon_ids'] ?? [];
    if (is_string($addonIdsRaw)) {
        $addonIds = array_filter(array_map('trim', explode(',', $addonIdsRaw)));
    } else {
        $addonIds = is_array($addonIdsRaw) ? $addonIdsRaw : [];
    }

    $addedItems = 0;
    // 1. Thêm Set chính
    if (!empty($mainId)) {
        $stmtM = $pdo->prepare("SELECT * FROM sanpham WHERE MaSP = ? LIMIT 1");
        $stmtM->execute([$mainId]);
        $mainProd = $stmtM->fetch();
        if ($mainProd) {
            $multipliers = ['1 Người' => 1.0, '2 Người' => 1.8, '3-4 Người' => 2.8, 'Gia đình 5-6 Người' => 4.0];
            $mult = $multipliers[$portion] ?? 1.0;
            $finalPrice = round(($mainProd['GiaBan'] * $mult) / 1000) * 1000;

            $cartKey = $mainProd['MaSP'] . '_' . md5($portion);
            if (isset($_SESSION['cart'][$cartKey])) {
                $_SESSION['cart'][$cartKey]['qty'] += $mainQty;
            } else {
                $_SESSION['cart'][$cartKey] = [
                    'id'      => $mainProd['MaSP'],
                    'name'    => $mainProd['TenSP'],
                    'image'   => $mainProd['HinhAnh'],
                    'portion' => $portion,
                    'price'   => (float)$finalPrice,
                    'qty'     => $mainQty,
                ];
            }
            $addedItems++;
        }
    }

    // 2. Thêm các món mua kèm với giá ưu đãi (-20%)
    if (!empty($addonIds)) {
        $placeholders = implode(',', array_fill(0, count($addonIds), '?'));
        $stmtAddons = $pdo->prepare("SELECT * FROM sanpham WHERE MaSP IN ($placeholders)");
        $stmtAddons->execute(array_values($addonIds));
        $addonProds = $stmtAddons->fetchAll();

        foreach ($addonProds as $ap) {
            $discountPrice = round(($ap['GiaBan'] * 0.8) / 1000) * 1000;
            $addonPortion = 'Mua kèm ưu đãi (-20%)';
            $cartKey = $ap['MaSP'] . '_' . md5($addonPortion);
            if (isset($_SESSION['cart'][$cartKey])) {
                $_SESSION['cart'][$cartKey]['qty'] += 1;
            } else {
                $_SESSION['cart'][$cartKey] = [
                    'id'      => $ap['MaSP'],
                    'name'    => $ap['TenSP'] . ' (Mua Kèm)',
                    'image'   => $ap['HinhAnh'],
                    'portion' => $addonPortion,
                    'price'   => (float)$discountPrice,
                    'qty'     => 1,
                ];
            }
            $addedItems++;
        }
    }

    $cartCount = getCartCount();
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success'    => true,
            'message'    => "Đã thêm Set và " . count($addonIds) . " món mua kèm ưu đãi (-20%) vào giỏ hàng!",
            'addedCount' => $addedItems,
            'cartCount'  => $cartCount,
            'cartTotal'  => getCartTotal(),
        ]);
        exit;
    }
    redirect('cart.php');
}

// ---------- 1.4 THÊM CẶP MÓN PHỐI VỊ MÂM CƠM HỢP GU (COMBO PAIRING -10% - MỤC 5) ----------
if ($action === 'add_pair') {
    $id1 = trim($_POST['id1'] ?? '');
    $id2 = trim($_POST['id2'] ?? '');

    $ids = array_filter([$id1, $id2]);
    $addedItems = 0;
    if (count($ids) === 2) {
        $stmtP = $pdo->prepare("SELECT * FROM sanpham WHERE MaSP IN (?, ?)");
        $stmtP->execute($ids);
        $pairProds = $stmtP->fetchAll();

        foreach ($pairProds as $pp) {
            $discountPrice = round(($pp['GiaBan'] * 0.9) / 1000) * 1000;
            $pairPortion = 'Combo Phối Vị (-10%)';
            $cartKey = $pp['MaSP'] . '_' . md5($pairPortion);
            if (isset($_SESSION['cart'][$cartKey])) {
                $_SESSION['cart'][$cartKey]['qty'] += 1;
            } else {
                $_SESSION['cart'][$cartKey] = [
                    'id'      => $pp['MaSP'],
                    'name'    => $pp['TenSP'],
                    'image'   => $pp['HinhAnh'],
                    'portion' => $pairPortion,
                    'price'   => (float)$discountPrice,
                    'qty'     => 1,
                ];
            }
            $addedItems++;
        }
    }

    $cartCount = getCartCount();
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success'    => true,
            'message'    => "Đã thêm trọn bộ Cặp Món Phối Vị (-10%) vào giỏ hàng!",
            'addedCount' => $addedItems,
            'cartCount'  => $cartCount,
            'cartTotal'  => getCartTotal(),
        ]);
        exit;
    }
    redirect('cart.php');
}

// ---------- 1.5 THÊM MÂM CƠM TUẦN ĐỔI VỊ (WEEKLY COMBO SHOWCASE - SERVER-SIDE PRICE AUTHORITY) ----------
if ($action === 'add_weekly_combo') {
    $rawDay = trim($_POST['day'] ?? '');
    $qty = min(50, max(1, (int)($_POST['qty'] ?? 1)));
    $dayKey = mb_strtolower($rawDay, 'UTF-8');

    $weeklyCatalog = getWeeklyMealCatalog();
    if (!isset($weeklyCatalog[$dayKey])) {
        if ($isAjax) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => 'Combo ngày trong tuần không hợp lệ.'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        redirect('cart.php');
    }

    // CHỐNG GIẢ MẠO GIÁ (PRICE TAMPERING): 100% giá, tên, ảnh và mã SP lấy từ bảng giá chuẩn trên server
    $combo = $weeklyCatalog[$dayKey];
    $day = $combo['day'];
    $name = $combo['name'];
    $price = (float)$combo['price'];
    $image = $combo['image'];
    $portion = $combo['portion'];
    $resolvedId = $combo['masp'];

    // Đảm bảo $resolvedId luôn tồn tại trong sanpham 100%
    $chkFinal = $pdo->prepare("SELECT MaSP FROM sanpham WHERE MaSP = ? LIMIT 1");
    $chkFinal->execute([$resolvedId]);
    if (!$chkFinal->fetch()) {
        $resolvedId = '9M_GD_BAROI';
    }

    $cartKey = 'weekly_' . md5($day . '_' . $name . '_' . $portion);
    $displayName = $name . ' (' . $day . ')';

    if (isset($_SESSION['cart'][$cartKey])) {
        $_SESSION['cart'][$cartKey]['qty'] = min(50, $_SESSION['cart'][$cartKey]['qty'] + $qty);
        $_SESSION['cart'][$cartKey]['price'] = $price;
    } else {
        $_SESSION['cart'][$cartKey] = [
            'id'           => $resolvedId,
            'name'         => $displayName,
            'image'        => $image,
            'portion'      => $portion,
            'price'        => $price,
            'qty'          => $qty,
            'weekly_day'   => $dayKey,
        ];
    }

    $cartCount = getCartCount();
    $cartTotal = getCartTotal();

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success'   => true,
            'message'   => "Đã thêm {$displayName} vào giỏ hàng!",
            'cartCount' => $cartCount,
            'cartTotal' => $cartTotal,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    redirect('cart.php');
}

// ---------- 2. XỬ LÝ ACTION: CẬP NHẬT SỐ LƯỢNG (UPDATE) ----------
if ($action === 'update') {
    $key = trim($_POST['key'] ?? $_GET['key'] ?? '');
    $delta = (int)($_POST['delta'] ?? $_GET['delta'] ?? 0);
    $exactQty = isset($_POST['qty']) ? (int)$_POST['qty'] : (isset($_GET['qty']) ? (int)$_GET['qty'] : null);

    if (isset($_SESSION['cart'][$key])) {
        if ($exactQty !== null) {
            if ($exactQty <= 0) {
                unset($_SESSION['cart'][$key]);
            } else {
                $_SESSION['cart'][$key]['qty'] = min(50, $exactQty);
            }
        } elseif ($delta !== 0) {
            $_SESSION['cart'][$key]['qty'] = min(50, $_SESSION['cart'][$key]['qty'] + $delta);
            if ($_SESSION['cart'][$key]['qty'] <= 0) {
                unset($_SESSION['cart'][$key]);
            }
        }
    }

    $voucherCalc = recalculateCartVoucher($pdo);

    if ($isAjax) {
        $subtotal = getCartTotal();
        $discount = $voucherCalc['discount'];
        $shipping = ($subtotal >= 150000 || $subtotal === 0.0) ? 0.0 : 25000.0;
        $grandTotal = max(0.0, $subtotal - $discount + $shipping);
        $itemQty = $_SESSION['cart'][$key]['qty'] ?? 0;
        $itemPrice = (float)($_SESSION['cart'][$key]['price'] ?? 0);
        $itemLineTotal = $itemPrice * $itemQty;

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success'                => true,
            'isEmpty'                => empty($_SESSION['cart']),
            'cartCount'              => getCartCount(),
            'cartTotal'              => $subtotal,
            'subtotal'               => $subtotal,
            'discount'               => $discount,
            'discountFormatted'      => '-' . formatMoney($discount),
            'voucherCode'            => $voucherCalc['code'],
            'voucherRemoved'         => $voucherCalc['removed'],
            'voucherNotice'          => $voucherCalc['notice'],
            'grandTotal'             => $grandTotal,
            'itemQty'                => $itemQty,
            'itemLineTotal'          => $itemLineTotal,
            'itemLineTotalFormatted' => formatMoney($itemLineTotal),
            'subtotalFormatted'      => formatMoney($subtotal),
            'shipping'               => $shipping,
            'shippingFormatted'      => ($shipping === 0.0) ? 'Miễn phí' : formatMoney($shipping),
            'grandTotalFormatted'    => formatMoney($grandTotal)
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    redirect('cart.php');
}

// ---------- 3. XỬ LÝ ACTION: XÓA MÓN (DELETE) ----------
if ($action === 'delete') {
    $key = trim($_GET['key'] ?? $_POST['key'] ?? '');
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
    }
    $voucherCalc = recalculateCartVoucher($pdo);
    if ($isAjax) {
        $subtotal = getCartTotal();
        $discount = $voucherCalc['discount'];
        $shipping = ($subtotal >= 150000 || $subtotal === 0.0) ? 0.0 : 25000.0;
        $grandTotal = max(0.0, $subtotal - $discount + $shipping);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success'             => true,
            'isEmpty'             => empty($_SESSION['cart']),
            'cartCount'           => getCartCount(),
            'cartTotal'           => $subtotal,
            'subtotal'            => $subtotal,
            'discount'            => $discount,
            'discountFormatted'   => '-' . formatMoney($discount),
            'voucherCode'         => $voucherCalc['code'],
            'voucherRemoved'      => $voucherCalc['removed'],
            'voucherNotice'       => $voucherCalc['notice'],
            'shipping'            => $shipping,
            'grandTotal'          => $grandTotal,
            'subtotalFormatted'   => formatMoney($subtotal),
            'shippingFormatted'   => ($shipping === 0.0) ? 'Miễn phí' : formatMoney($shipping),
            'grandTotalFormatted' => formatMoney($grandTotal),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    redirect('cart.php');
}

// ---------- 4. XỬ LÝ ACTION: ÁP DỤNG / GỠ MÃ VOUCHER ----------
$voucherMsg = '';
$voucherType = 'success';
if ($action === 'remove_voucher' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!csrfValid()) {
        $voucherMsg = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
        $voucherType = 'error';
    } else {
        unset($_SESSION['voucher']);
        $voucherMsg = 'Đã gỡ mã giảm giá khỏi giỏ hàng.';
        $voucherType = 'success';
    }
} elseif ($action === 'apply_voucher' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!csrfValid()) {
        $voucherMsg = 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.';
        $voucherType = 'error';
    } else {
        $code = strtoupper(trim($_POST['voucher_code'] ?? ''));
        if (!empty($code)) {
            $stmtV = $pdo->prepare("SELECT * FROM magiamgia WHERE (MaCode = :c1 OR MaVoucher = :c2) AND (NgayHetHan IS NULL OR NgayHetHan >= CURDATE()) AND TrangThai = 1 AND (ConLai IS NULL OR ConLai > 0) LIMIT 1");
            $stmtV->execute([':c1' => $code, ':c2' => $code]);
            $v = $stmtV->fetch();

            if ($v) {
                $subtotal = getCartTotal();
                if ($subtotal < (float)$v['DonToiThieu']) {
                    $voucherMsg = 'Mã ' . $code . ' chỉ áp dụng cho đơn từ ' . formatMoney($v['DonToiThieu']) . '.';
                    $voucherType = 'error';
                } else {
                    $discount = 0.0;
                    $ptGiam = (int)($v['PhanTramGiam'] ?? 0);
                    if ($ptGiam <= 0 && ($v['LoaiGiam'] ?? '') === 'percent') {
                        $ptGiam = (int)$v['GiaTri'];
                    }

                    if ($ptGiam > 0) {
                        $discount = round(($subtotal * $ptGiam) / 100);
                        if ((float)$v['GiamToiDa'] > 0 && $discount > (float)$v['GiamToiDa']) {
                            $discount = (float)$v['GiamToiDa'];
                        }
                    } else {
                        $discount = (float)($v['GiaTri'] ?: $v['GiamToiDa']);
                    }
                    $discount = min($subtotal, max(0.0, $discount));

                    $voucherCode = !empty($v['MaCode']) ? $v['MaCode'] : $v['MaVoucher'];
                    $voucherDesc = !empty($v['MoTa']) ? $v['MoTa'] : ('Giảm ' . ($ptGiam > 0 ? "{$ptGiam}%" : formatMoney($discount)));

                    $_SESSION['voucher'] = [
                        'code'     => $voucherCode,
                        'discount' => $discount,
                        'desc'     => $voucherDesc,
                    ];
                    $voucherMsg = 'Đã áp dụng mã ' . $voucherCode . ' (-' . formatMoney($discount) . ')!';
                }
            } else {
                $voucherMsg = 'Mã giảm giá không hợp lệ hoặc đã hết hạn.';
                $voucherType = 'error';
            }
        }
    }
}

// Tính toán giỏ hàng & đối soát lại voucher hiện tại theo tổng giỏ hàng thực tế
$voucherCalc = recalculateCartVoucher($pdo);
if ($voucherCalc['removed'] && $voucherMsg === '' && $voucherCalc['notice'] !== '') {
    $voucherMsg = $voucherCalc['notice'];
    $voucherType = 'error';
}
$subtotal = getCartTotal();
$discount = $voucherCalc['discount'];
$shipping = ($subtotal >= 150000 || $subtotal === 0.0) ? 0.0 : 25000.0;
$grandTotal = max(0.0, $subtotal - $discount + $shipping);

$page_title = 'Giỏ Hàng Mâm Cơm - 9MEAL9LIFE';
$active_page = 'cart';

renderView('cart', get_defined_vars());
