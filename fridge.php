<?php
// =============================================================================
// FILE: fridge.php - Tủ Lạnh Thông Minh: Gợi Ý Món Nấu Từ Nguyên Liệu Có Sẵn
// 9MEAL9LIFE - SIÊU THỊ THỰC PHẨM TƯƠI SỐNG & TỦ LẠNH THÔNG MINH BẢN V2
// =============================================================================

require_once __DIR__ . '/config/database.php';

$page_title = 'Tủ Lạnh Thông Minh - Gợi Ý Món Nấu 9 Phút | 9MEAL9LIFE';
$active_page = 'fridge';

// Lấy danh sách nguyên liệu và sốt bán lẻ
$nguyenLieus = $pdo->query("SELECT * FROM sanpham WHERE LoaiSP = 'nguyen_lieu' ORDER BY MaDM, TenSP")->fetchAll();
$sots = $pdo->query("SELECT * FROM sanpham WHERE LoaiSP = 'sot' ORDER BY TenSP")->fetchAll();

// Lấy danh sách các set mâm cơm (đầy đủ cột dùng cho sort, quy cách & công thức nấu thật)
$sets = $pdo->query("
    SELECT sp.MaSP, sp.TenSP, sp.GiaBan, sp.HinhAnh, sp.ThoiGianNau, sp.Calo,
           sp.ThanhPhan, sp.HuongDanNau, sp.DonViTinh, sp.LuotBan,
           sp.NguyenLieuIds, dm.TenDM
    FROM sanpham sp
    JOIN danhmuc dm ON sp.MaDM = dm.MaDM
    WHERE sp.LoaiSP = 'set_mon'
    ORDER BY sp.LuotBan DESC
")->fetchAll();
foreach ($sets as &$setRow) {
    $setRow['HinhAnh'] = productImage($setRow['HinhAnh'] ?? '');
}
unset($setRow);

$meatCount = count(array_filter($nguyenLieus, fn($nl) => (int)($nl['MaDM'] ?? 0) === 2));

$productMap = [];
$allProducts = $pdo->query("SELECT MaSP, TenSP, GiaBan, LoaiSP FROM sanpham")->fetchAll();
foreach ($allProducts as $p) {
    $productMap[$p['MaSP']] = $p;
}

// Cấu hình phân trang mâm cơm gợi ý
$initialPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$fridgePerPage = 4;

renderView('fridge', get_defined_vars());
