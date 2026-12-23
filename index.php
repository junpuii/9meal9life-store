<?php
// =============================================================================
// FILE: index.php - TRANG CHỦ 9MEAL9LIFE | ORGANIC BENTO LUXURY 2026
// =============================================================================
require_once __DIR__ . '/config/database.php';

$page_title = '9MEAL9LIFE - Thực Phẩm Tươi Sạch & Bếp Trưởng AI 9 Phút Bật Bếp';
$active_page = 'home';

// Truy vấn các món tiêu biểu (ưu tiên Set Mâm Cơm & Món chính lên mặt tiền thay vì gia vị 4k-10k)
$danhMucs = $pdo->query("SELECT * FROM danhmuc ORDER BY ThuTu ASC")->fetchAll();
$sanPhams = $pdo->query("
    SELECT sp.*, dm.TenDM
    FROM sanpham sp
    JOIN danhmuc dm ON sp.MaDM = dm.MaDM
    WHERE sp.TonKho > 0
    ORDER BY CASE
        WHEN sp.LoaiSP = 'set_mon' OR sp.MaDM = 1 THEN 0
        WHEN sp.MaDM IN (2, 3, 7) THEN 1
        WHEN sp.MaDM IN (4, 5, 6) THEN 2
        ELSE 3
    END ASC, sp.LuotBan DESC, sp.MaSP ASC
    LIMIT 8
")->fetchAll();
$danhGias = $pdo->query("SELECT dg.*, sp.TenSP FROM danhgia dg JOIN sanpham sp ON dg.MaSP = sp.MaSP ORDER BY dg.NgayDanhGia DESC LIMIT 3")->fetchAll();

$mealRecommendationGroups = require __DIR__ . '/includes/meal_recommendation_groups.php';
$mealVibeNames = [
    'mom' => 'Đậm Đà Cơm Mẹ',
    'healthy' => 'Eat Clean Dáng Chuẩn',
    'hotpot' => 'Lẩu Nướng Cuối Tuần',
    'express' => 'Cấp Tốc Bận Rộn (7 Phút)',
];
$mealDatabase = [];
foreach ($mealVibeNames as $vibe => $name) {
    $mealDatabase[$vibe] = ['name' => $name, 'slots' => []];
}
foreach ($mealRecommendationGroups as $group) {
    $mealDatabase[$group['vibe']]['slots'][$group['slot']] = [];
}

$mealStmt = $pdo->query("
    SELECT g.Vibe, g.SlotKey, s.MaSP, s.TenSP, s.HinhAnh, s.MoTa, s.Calo, s.GiaBan
    FROM goiymon g
    JOIN sanpham s ON s.MaSP = g.MaSP
    WHERE s.LoaiSP <> 'sot' AND s.TonKho > 0
    ORDER BY g.Vibe, g.SlotKey, g.ThuTu, s.TenSP
");
foreach ($mealStmt->fetchAll() as $product) {
    $groupKey = $product['Vibe'] . ':' . $product['SlotKey'];
    $group = $mealRecommendationGroups[$groupKey] ?? null;
    if (!$group) {
        continue;
    }
    $mealDatabase[$group['vibe']]['slots'][$group['slot']][] = [
        'id' => $product['MaSP'],
        'name' => $product['TenSP'],
        'img' => productImage($product['HinhAnh']),
        'description' => $product['MoTa'] ?? '',
        'calo' => (int)$product['Calo'],
        'price' => (float)$product['GiaBan'],
        'type' => $group['type'],
    ];
}
foreach ($mealDatabase as &$mealVibe) {
    $mealVibe['slots'] = array_values(array_filter($mealVibe['slots']));
}
unset($mealVibe);

// Số liệu thật từ CSDL cho Trang chủ & Bento Category Modal (Hợp nhất 1 câu SQL tối ưu)
$statRow = $pdo->query("
    SELECT 
        COUNT(*) as total,
        COUNT(CASE WHEN LoaiSP = 'set_mon' THEN 1 END) as sets,
        COUNT(CASE WHEN MaDM = 7 OR LoaiSP = 'sot' THEN 1 END) as sauces,
        MIN(CASE WHEN LoaiSP = 'set_mon' THEN GiaBan END) as minSetPrice,
        MIN(CASE WHEN LoaiSP = 'set_mon' AND (Calo BETWEEN 1 AND 520 OR MaSP IN ('9M_EC_SALADGA', 'SET_CAHOI_BOTONAM', 'SET_UCGA_BOCHANH', 'SET_EATCLEAN_KHOAILANG_DAUHU') OR TenSP COLLATE utf8mb4_unicode_ci LIKE '%Eat Clean%' OR TenSP COLLATE utf8mb4_unicode_ci LIKE '%Healthy%' OR TenSP COLLATE utf8mb4_unicode_ci LIKE '%Salad%' OR TenSP COLLATE utf8mb4_unicode_ci LIKE '%Ức Gà%' OR TenSP COLLATE utf8mb4_unicode_ci LIKE '%Cá Hồi%') THEN GiaBan END) as minHealthyPrice,
        MIN(CASE WHEN MaDM = 7 OR LoaiSP = 'sot' THEN GiaBan END) as minSaucePrice,
        MAX(CASE WHEN MaDM = 7 OR LoaiSP = 'sot' THEN GiaBan END) as maxSaucePrice
    FROM sanpham
")->fetch(PDO::FETCH_ASSOC) ?: [];

$homeStats = [
    'total'           => (int)($statRow['total'] ?? 0),
    'sets'            => (int)($statRow['sets'] ?? 0),
    'sauces'          => (int)($statRow['sauces'] ?? 0),
    'minSetPrice'     => (float)($statRow['minSetPrice'] ?: 62000),
    'minHealthyPrice' => (float)($statRow['minHealthyPrice'] ?: 62000),
    'minSaucePrice'   => (float)($statRow['minSaucePrice'] ?: 14000),
    'maxSaucePrice'   => (float)($statRow['maxSaucePrice'] ?: 45000),
];

$modalIds = [
    '9M_GD_BAROI', '9M_GD_CANHCHUA', '9M_GD_SUONXAO', 'SET_GAUBO_XAOCANTOI',
    '9M_EC_SALADGA', 'SET_CAHOI_BOTONAM', 'SET_UCGA_BOCHANH', 'SET_EATCLEAN_KHOAILANG_DAUHU',
    'SOT_TIEUDEN', 'SOT_XAO_CHUANGOT', 'SOT_LAU_THAI', 'SOT_KHOTIEU',
];
$phModal = implode(',', array_fill(0, count($modalIds), '?'));
$stmtModal = $pdo->prepare("SELECT MaSP, TenSP, GiaBan, HinhAnh, Calo, ThoiGianNau FROM sanpham WHERE MaSP IN ($phModal)");
$stmtModal->execute($modalIds);
$modalById = [];
foreach ($stmtModal->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $modalById[$row['MaSP']] = [
        'id'             => $row['MaSP'],
        'name'           => $row['TenSP'],
        'price'          => (float)$row['GiaBan'],
        'priceFormatted' => formatMoney($row['GiaBan']),
        'img'            => productImage($row['HinhAnh']),
        'tag'            => ((int)$row['Calo'] > 0 ? ((int)$row['Calo'] . ' Kcal · ') : '') . ((int)$row['ThoiGianNau'] > 1 ? ((int)$row['ThoiGianNau'] . ' Phút') : '3 Phút'),
    ];
}

$buildModalList = static function (array $ids) use ($modalById): array {
    $out = [];
    foreach ($ids as $mid) {
        if (isset($modalById[$mid])) {
            $out[] = $modalById[$mid];
        }
    }
    return $out;
};

$bentoModalCatalog = [
    'mam-com' => [
        'title'      => 'Mâm Cơm Gia Đình Chuẩn Vị',
        'subtitle'   => 'Top 4 Mâm Cơm Sơ Chế Sẵn Bán Chạy Nhất',
        'iconColor'  => '#880737',
        'iconBg'     => 'rgba(227,11,92,0.1)',
        'catUrl'     => 'products.php?cat=1',
        'catBtnText' => 'Xem tất cả ' . $homeStats['sets'] . ' Set Mâm Cơm ➔',
        'iconSvg'    => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>',
        'items'      => $buildModalList(['9M_GD_BAROI', '9M_GD_CANHCHUA', '9M_GD_SUONXAO', 'SET_GAUBO_XAOCANTOI']),
    ],
    'healthy' => [
        'title'      => 'Thực Đơn Healthy & Eat Clean',
        'subtitle'   => 'Top 4 Món Ăn Kiêng & Cân Bằng Macro',
        'iconColor'  => '#1D4ED8',
        'iconBg'     => '#EFF6FF',
        'catUrl'     => 'products.php?cat=healthy',
        'catBtnText' => 'Xem tất cả Set Healthy ➔',
        'iconSvg'    => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
        'items'      => $buildModalList(['9M_EC_SALADGA', 'SET_CAHOI_BOTONAM', 'SET_UCGA_BOCHANH', 'SET_EATCLEAN_KHOAILANG_DAUHU']),
    ],
    'sot' => [
        'title'      => 'Sốt Ướp & Nước Cốt Lẩu 9MEAL',
        'subtitle'   => 'Top 4 Sốt Độc Quyền Nấu Nhanh 9 Phút',
        'iconColor'  => '#C2410C',
        'iconBg'     => '#FFF7ED',
        'catUrl'     => 'products.php?cat=sot',
        'catBtnText' => 'Xem tất cả ' . $homeStats['sauces'] . ' Loại Sốt ➔',
        'iconSvg'    => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'items'      => $buildModalList(['SOT_TIEUDEN', 'SOT_XAO_CHUANGOT', 'SOT_LAU_THAI', 'SOT_KHOTIEU']),
    ],
];

$showWelcomeGift = (($_GET['welcome'] ?? '') === '1');

renderView('home', get_defined_vars());
