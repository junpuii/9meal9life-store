<?php
// =============================================================================
// FILE: details.php - Chi Tiết Sản Phẩm, Mâm Cơm & Cẩm Nang Bếp Trưởng 9MEAL9LIFE
// TÍCH HỢP HỆ SINH THÁI ẨM THỰC KHÉP KÍN: MUA KÈM ƯU ĐÃI, GỢI Ý THAY THẾ, PHỐI VỊ MÂM CƠM
// =============================================================================

require_once __DIR__ . '/config/database.php';

$id = trim($_GET['id'] ?? '');

if (empty($id)) {
    redirect('products.php');
}

// Truy vấn thông tin sản phẩm và danh mục
$stmt = $pdo->prepare("
    SELECT sp.*, dm.TenDM 
    FROM sanpham sp 
    JOIN danhmuc dm ON sp.MaDM = dm.MaDM 
    WHERE sp.MaSP = :id
");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $page_title = 'Không tìm thấy sản phẩm - 9MEAL9LIFE';
    $active_page = 'products';
    renderView('details_not_found', get_defined_vars());
    exit;
}

// Xử lý gửi đánh giá
$reviewMsg = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_review') {
    if (!isLoggedIn()) {
        redirect('login.php?redirect=' . urlencode('details.php?id=' . $id . '#danh-gia') . '&reason=login_required');
    }
    if (!csrfValid()) {
        $reviewMsg = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
    } else {
        $tenNguoi = trim($_POST['ten_nguoi'] ?? '');
        $soSao = max(1, min(5, (int)($_POST['so_sao'] ?? 5)));
        $binhLuan = trim($_POST['binh_luan'] ?? '');

        if (!empty($tenNguoi) && !empty($binhLuan)) {
            $currentUser = getCurrentUser();
            $maKH = $currentUser['id'] ?? null;
            $stmtInsert = $pdo->prepare("
                INSERT INTO danhgia (MaSP, MaKH, TenNguoiDanhGia, SoSao, BinhLuan)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmtInsert->execute([$id, $maKH, $tenNguoi, $soSao, $binhLuan]);
            $reviewMsg = '✅ Cảm ơn bạn đã gửi đánh giá trải nghiệm sản phẩm!';
        } else {
            $reviewMsg = 'Vui lòng nhập họ tên và nội dung đánh giá.';
        }
    }
}

// Lấy danh sách đánh giá của món
$stmtReviews = $pdo->prepare("SELECT * FROM danhgia WHERE MaSP = :id ORDER BY NgayDanhGia DESC");
$stmtReviews->execute([':id' => $id]);
$reviews = $stmtReviews->fetchAll();
$ratingData = getProductRating($pdo, $product['MaSP']);

// =============================================================================
// 1. MỤC 3: XỬ LÝ LIÊN KẾT NGUYÊN LIỆU & GIA VỊ CHO SET MÂM CƠM
// =============================================================================
$setIngredients = [];
$pantryMicroPacks = [];
if ($product['LoaiSP'] === 'set_mon') {
    if (!empty($product['NguyenLieuIds'])) {
        try {
            $ingIds = json_decode($product['NguyenLieuIds'], true);
            if (is_array($ingIds) && !empty($ingIds)) {
                $placeholders = str_repeat('?,', count($ingIds) - 1) . '?';
                $stmtIng = $pdo->prepare("SELECT * FROM sanpham WHERE MaSP IN ($placeholders)");
                $stmtIng->execute($ingIds);
                $setIngredients = $stmtIng->fetchAll();
            }
        } catch (Exception $e) {
            $setIngredients = [];
        }
    }
    // Lấy 4 gói gia vị nhỏ phổ biến để khách tick mua kèm ưu đãi (-20%)
    $pantryMicroPacks = $pdo->query("SELECT * FROM sanpham WHERE LoaiSP = 'gia_vi' ORDER BY LuotBan DESC LIMIT 4")->fetchAll();
}

// =============================================================================
// 2. MỤC 3: XỬ LÝ LIÊN KẾT 2 CHIỀU: NGUYÊN LIỆU LẺ NẰM TRONG CÁC SET NÀO
// =============================================================================
$linkedSets = [];
if ($product['LoaiSP'] !== 'set_mon') {
    $stmtLinked = $pdo->prepare("
        SELECT sp.*, dm.TenDM 
        FROM sanpham sp 
        JOIN danhmuc dm ON sp.MaDM = dm.MaDM 
        WHERE sp.LoaiSP = 'set_mon' AND (sp.NguyenLieuIds LIKE :kw1 OR JSON_CONTAINS(sp.NguyenLieuIds, JSON_QUOTE(:kw2)))
        ORDER BY sp.LuotBan DESC 
        LIMIT 6
    ");
    $stmtLinked->execute([
        ':kw1' => '%' . $product['MaSP'] . '%',
        ':kw2' => $product['MaSP']
    ]);
    $linkedSets = $stmtLinked->fetchAll();
}

// =============================================================================
// 3. MỤC 4: THUẬT TOÁN GỢI Ý THAY THẾ KHI HẾT HÀNG (SMART OUT-OF-STOCK SWAP)
// =============================================================================
$isOutOfStock = ($product['TonKho'] <= 0);
$substituteProducts = [];
if ($isOutOfStock) {
    $minPrice = $product['GiaBan'] * 0.75;
    $maxPrice = $product['GiaBan'] * 1.35;
    $stmtSub = $pdo->prepare("
        SELECT sp.*, dm.TenDM 
        FROM sanpham sp 
        JOIN danhmuc dm ON sp.MaDM = dm.MaDM 
        WHERE sp.MaSP != :id 
          AND sp.TonKho > 0 
          AND (sp.MaDM = :madm OR sp.LoaiSP = :loai)
          AND sp.GiaBan BETWEEN :pmin AND :pmax
        ORDER BY sp.LuotBan DESC 
        LIMIT 3
    ");
    $stmtSub->execute([
        ':id'   => $product['MaSP'],
        ':madm' => $product['MaDM'],
        ':loai' => $product['LoaiSP'],
        ':pmin' => $minPrice,
        ':pmax' => $maxPrice
    ]);
    $substituteProducts = $stmtSub->fetchAll();
    if (empty($substituteProducts)) {
        $substituteProducts = $pdo->query("SELECT sp.*, dm.TenDM FROM sanpham sp JOIN danhmuc dm ON sp.MaDM = dm.MaDM WHERE sp.MaSP != " . $pdo->quote($product['MaSP']) . " AND sp.TonKho > 0 ORDER BY sp.LuotBan DESC LIMIT 3")->fetchAll();
    }
}

// =============================================================================
// 4. MỤC 5: THUẬT TOÁN PHỐI VỊ MÂM CƠM HỢP GU (CULINARY PAIRING ENGINE)
// =============================================================================
$pairingType = 'man'; // man, lau, eatclean, default
$pairingRationale = "";
$lowerName = mb_strtolower($product['TenSP'] . ' ' . $product['MoTa'], 'UTF-8');

if (preg_match('/(kho|xào|chua ngọt|mặn|sườn|ba chỉ|cá lóc|thịt bê|thịt nạc|ram)/i', $lowerName)) {
    $pairingType = 'man';
    $pairingRationale = "Vị béo ngậy đậm đà của " . e($product['TenSP']) . " kết hợp đỉnh cao cùng Canh thanh nhiệt giải ngấy, tạo mâm cơm 3 món tròn vị chuẩn cơm mẹ nấu!";
    // Tìm món canh chua hoặc canh thanh mát
    $stmtPair = $pdo->query("SELECT sp.*, dm.TenDM FROM sanpham sp JOIN danhmuc dm ON sp.MaDM = dm.MaDM WHERE sp.MaSP IN ('9M_GD_CANHCHUA', 'SET_CANHCUA_MANGTOI', 'SET_CADIEUHONG_SOTCA', 'SET_CHANGIO_HAM_CUQUA') AND sp.MaSP != " . $pdo->quote($product['MaSP']) . " LIMIT 1");
    $pairedDish = $stmtPair->fetch();
} elseif (preg_match('/(lẩu|nướng|bbq|sa tế|tứ xuyên)/i', $lowerName)) {
    $pairingType = 'lau';
    $pairingRationale = "Vị lẩu / nướng sôi sục đậm vị kết hợp cùng Nấm tươi đại bổ và Đậu hũ non giúp cân bằng đạm, thanh mát giòn ngọt tự nhiên!";
    $stmtPair = $pdo->query("SELECT sp.*, dm.TenDM FROM sanpham sp JOIN danhmuc dm ON sp.MaDM = dm.MaDM WHERE sp.MaSP IN ('SET_LAUNAM_DAIBO', 'NL_DAU_HU', 'NL_NAM_KIMCHAM', 'NL_VANG_DAU') AND sp.MaSP != " . $pdo->quote($product['MaSP']) . " LIMIT 1");
    $pairedDish = $stmtPair->fetch();
} elseif (preg_match('/(eat clean|salad|ức gà|khoai lang|healthy)/i', $lowerName)) {
    $pairingType = 'eatclean';
    $pairingRationale = "Tinh bột hấp thu chậm kết hợp protein nạc và xơ rau củ giúp no lâu, giữ dáng săn chắc đạt chuẩn Macro dinh dưỡng!";
    $stmtPair = $pdo->query("SELECT sp.*, dm.TenDM FROM sanpham sp JOIN danhmuc dm ON sp.MaDM = dm.MaDM WHERE sp.MaSP IN ('SET_EATCLEAN_KHOAILANG_DAUHU', '9M_EC_SALADGA', 'NL_TRUNG_GA', 'NL_KHOAI_LANG') AND sp.MaSP != " . $pdo->quote($product['MaSP']) . " LIMIT 1");
    $pairedDish = $stmtPair->fetch();
} else {
    $pairingType = 'default';
    $pairingRationale = "Sự kết hợp hoàn hảo giữa món chính và món phụ giúp mâm cơm gia đình đầy đủ 4 nhóm chất dinh dưỡng và kích thích vị giác!";
    $stmtPair = $pdo->query("SELECT sp.*, dm.TenDM FROM sanpham sp JOIN danhmuc dm ON sp.MaDM = dm.MaDM WHERE sp.MaSP != " . $pdo->quote($product['MaSP']) . " AND sp.LoaiSP = 'set_mon' ORDER BY sp.LuotBan DESC LIMIT 1");
    $pairedDish = $stmtPair->fetch();
}

// Gợi ý món ăn kèm thêm (Companion Dishes)
$stmtCompanion = $pdo->prepare("
    SELECT sp.*, dm.TenDM 
    FROM sanpham sp 
    JOIN danhmuc dm ON sp.MaDM = dm.MaDM 
    WHERE sp.MaSP != :id AND sp.MaDM = :madm
    ORDER BY sp.LuotBan DESC 
    LIMIT 3
");
$stmtCompanion->execute([':id' => $id, ':madm' => $product['MaDM']]);
$companionProducts = $stmtCompanion->fetchAll();
if (empty($companionProducts)) {
    $companionProducts = $pdo->query("SELECT sp.*, dm.TenDM FROM sanpham sp JOIN danhmuc dm ON sp.MaDM = dm.MaDM WHERE sp.MaSP != " . $pdo->quote($id) . " ORDER BY sp.LuotBan DESC LIMIT 3")->fetchAll();
}

$page_title = $product['TenSP'] . ' - 9MEAL9LIFE';
$active_page = 'products';
$isFav = isWishlisted($product['MaSP']);

renderView('details', get_defined_vars());
