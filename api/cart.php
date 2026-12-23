<?php
// =============================================================================
// api/cart.php - API Xử Lý Giỏ Hàng Chuẩn RESTful / JSON (Session Cart)
// =============================================================================

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
require_once __DIR__ . '/../config/database.php';

// BẢO MẬT & PHÂN QUYỀN: Khách chưa đăng nhập chỉ được xem, không thao tác giỏ hàng
if (!isLoggedIn()) {
    echo json_encode([
        'success'       => false,
        'require_login' => true,
        'message'       => 'Vui lòng đăng nhập hoặc đăng ký tài khoản để thêm món vào giỏ hàng!',
        'redirect'      => 'login.php'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true) ?? [];
$action = trim($data['action'] ?? $_POST['action'] ?? $_GET['action'] ?? 'add');

if (in_array($action, ['add', 'add_multiple'], true)) {
    $csrfFromBody = is_array($data) && isset($data['csrf_token']) ? (string)$data['csrf_token'] : null;
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !csrfValid($csrfFromBody)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Phiên làm việc hết hạn hoặc mã CSRF không hợp lệ.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

// 1. Thêm 1 sản phẩm vào giỏ
if ($action === 'add') {
    $id = trim($data['id'] ?? $_POST['id'] ?? '');
    $qty = min(50, max(1, (int)($data['qty'] ?? $_POST['qty'] ?? 1)));
    $portion = trim($data['khau_phan'] ?? $_POST['khau_phan'] ?? '1 Người');

    $stmt = $pdo->prepare("SELECT * FROM sanpham WHERE MaSP = :id");
    $stmt->execute([':id' => $id]);
    $prod = $stmt->fetch();

    if ($prod) {
        $price = calculatePortionPrice((float)$prod['GiaBan'], $portion);
        $key = $id . '_' . md5($portion);
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$key] = [
                'id'      => $prod['MaSP'],
                'name'    => $prod['TenSP'],
                'image'   => $prod['HinhAnh'],
                'portion' => $portion,
                'price'   => $price,
                'qty'     => $qty,
            ];
        }
        echo json_encode([
            'success'   => true,
            'message'   => 'Đã thêm món vào giỏ hàng thành công!',
            'cartCount' => getCartCount(),
            'cartTotal' => getCartTotal(),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Không tìm thấy sản phẩm.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// 2. Thêm nhiều nguyên liệu còn thiếu (Tủ lạnh AI - Gom nhóm 1 câu query duy nhất)
if ($action === 'add_multiple') {
    $rawIds = trim($data['ids'] ?? $_POST['ids'] ?? '');
    $ids = array_values(array_filter(array_map('trim', explode(',', $rawIds))));
    $portion = trim($data['khau_phan'] ?? $_POST['khau_phan'] ?? '1 Người');
    $added = 0;

    if (!empty($ids)) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT MaSP, TenSP, HinhAnh, GiaBan FROM sanpham WHERE MaSP IN ($placeholders)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();

        foreach ($products as $prod) {
            $spId = $prod['MaSP'];
            $price = calculatePortionPrice((float)$prod['GiaBan'], $portion);
            $key = $spId . '_' . md5($portion);
            if (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['qty'] += 1;
            } else {
                $_SESSION['cart'][$key] = [
                    'id'      => $prod['MaSP'],
                    'name'    => $prod['TenSP'],
                    'image'   => $prod['HinhAnh'],
                    'portion' => $portion,
                    'price'   => $price,
                    'qty'     => 1,
                ];
            }
            $added++;
        }
    }

    echo json_encode([
        'success'   => true,
        'message'   => "Đã thêm $added nguyên liệu vào giỏ hàng thành công!",
        'cartCount' => getCartCount(),
        'cartTotal' => getCartTotal(),
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// 3. Lấy thông tin giỏ hàng
echo json_encode([
    'success'   => true,
    'cartCount' => getCartCount(),
    'cartTotal' => getCartTotal(),
    'items'     => array_values($_SESSION['cart']),
], JSON_UNESCAPED_UNICODE);
