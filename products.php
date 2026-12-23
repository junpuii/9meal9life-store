<?php
// =============================================================================
// FILE: products.php - Thực Đơn & Siêu Thị Thực Phẩm Tươi Sống 9MEAL9LIFE
// =============================================================================

require_once __DIR__ . '/config/database.php';

$page_title = 'Cửa Hàng Thực Phẩm & Mâm Cơm Sơ Chế Sẵn | 9MEAL9LIFE';
$active_page = 'products';

// Lấy bộ lọc từ query params (hỗ trợ cả cat và madm)
$madm = $_GET['cat'] ?? $_GET['madm'] ?? 'all';
$search = trim($_GET['q'] ?? $_GET['search'] ?? '');
$price_range = $_GET['price_range'] ?? 'all';
$sort = $_GET['sort'] ?? 'popular';

// Phân biệt rõ menu "Cửa Hàng Thực Phẩm" vs "Sốt & Nước Cốt" vs các nhóm thực phẩm chính
$isSaucePage = ($madm === 'sot' || $madm === '7' || $madm == 7);
if ($isSaucePage) {
    $active_page = 'sauce';
    $page_title = 'Sốt Ướp & Nước Cốt Độc Quyền 9MEAL9LIFE';
    $mainHeading = 'Sốt Ướp & Nước Cốt Độc Quyền 9MEAL9LIFE';
    $subHeading = 'Bí Quyết 9 Phút Nấu Chuẩn Vị Mọi Bữa Cơm Gia Đình';
    $breadcrumbCurrent = 'Sốt & Nước Cốt';
} elseif ($madm === 'healthy' || $madm === 'eatclean') {
    $active_page = 'products';
    $page_title = 'Thực Đơn Healthy & Eat Clean | 9MEAL9LIFE';
    $mainHeading = 'Thực Đơn Healthy & Eat Clean Chuẩn Macro';
    $subHeading = 'Ức gà phi lê, cá hồi bơ tỏi, salad & rau củ hữu cơ kiểm soát calo lành mạnh';
    $breadcrumbCurrent = 'Healthy & Eat Clean';
} elseif ($madm === '1') {
    $active_page = 'products';
    $page_title = 'Combo Mâm Cơm & Lẩu Nấu Nhanh | 9MEAL9LIFE';
    $mainHeading = 'Combo Mâm Cơm & Lẩu Nấu Nhanh 9-12 Phút';
    $subHeading = 'Sơ chế sạch sẽ, định lượng chuẩn xác, gói trọn dinh dưỡng cho gia đình';
    $breadcrumbCurrent = 'Combo Mâm Cơm & Lẩu';
} elseif ($madm === 'thithaisan' || $madm === 'thit_haisan' || $madm === '2' || $madm === '3') {
    $active_page = 'products';
    $page_title = 'Thịt Tươi Sống & Thủy Hải Sản | 9MEAL9LIFE';
    $mainHeading = 'Thịt Tươi Sống & Thủy Hải Sản Thượng Hạng';
    $subHeading = 'Bò Mỹ, heo thảo mộc, hải sản tươi trong ngày đóng gói hút chân không an toàn';
    $breadcrumbCurrent = 'Thịt & Thủy Hải Sản';
} elseif ($madm === 'raunam' || $madm === '4' || $madm === '5') {
    $active_page = 'products';
    $page_title = 'Rau Củ Tươi & Nấm Nông Trại | 9MEAL9LIFE';
    $mainHeading = 'Rau Củ Tươi Sạch & Nấm Nông Trại Đà Lạt';
    $subHeading = 'Tươi non hái sáng sớm, sục rửa ozone khử khuẩn chuẩn VietGAP';
    $breadcrumbCurrent = 'Rau Củ & Nấm';
} else {
    $active_page = 'products';
    $page_title = 'Cửa Hàng Thực Phẩm Tươi Sống & Mâm Cơm Nấu Nhanh | 9MEAL9LIFE';
    $mainHeading = 'Cửa Hàng Thực Phẩm Tươi Sống & Mâm Cơm Nấu Nhanh';
    $subHeading = 'Nguyên liệu tươi sạch chuẩn bếp & mâm cơm chuẩn bị sẵn tiện lợi cho cả gia đình';
    $breadcrumbCurrent = 'Cửa Hàng Thực Phẩm';
}

// Lấy danh mục
$danhMucs = $pdo->query("SELECT * FROM danhmuc ORDER BY ThuTu ASC")->fetchAll();

// Xây dựng câu truy vấn động
$sql = "SELECT sp.*, dm.TenDM FROM sanpham sp JOIN danhmuc dm ON sp.MaDM = dm.MaDM WHERE 1=1";
$params = [];

// 1. Lọc danh mục (Hỗ trợ lọc cat=sot chuyên biệt)
// 1. Lọc danh mục chuyên biệt (Mục 6 - 9MEAL9LIFE)
if ($madm === 'sot' || $madm === '7') {
    $sql .= " AND (sp.LoaiSP = 'sot' OR sp.MaDM = 7)";
} elseif ($madm === 'healthy' || $madm === 'eatclean') {
    $sql .= " AND sp.LoaiSP = 'set_mon' AND (
        sp.Calo BETWEEN 1 AND 520
        OR sp.MaSP IN ('9M_EC_SALADGA', 'SET_CAHOI_BOTONAM', 'SET_UCGA_BOCHANH', 'SET_EATCLEAN_KHOAILANG_DAUHU')
        OR sp.TenSP COLLATE utf8mb4_unicode_ci LIKE '%Eat Clean%'
        OR sp.TenSP COLLATE utf8mb4_unicode_ci LIKE '%Healthy%'
        OR sp.TenSP COLLATE utf8mb4_unicode_ci LIKE '%Salad%'
        OR sp.TenSP COLLATE utf8mb4_unicode_ci LIKE '%Ức Gà%'
        OR sp.TenSP COLLATE utf8mb4_unicode_ci LIKE '%Cá Hồi%'
    )";
} elseif ($madm === 'giavi' || $madm === '8') {
    $sql .= " AND (sp.LoaiSP = 'gia_vi' OR sp.MaDM = 8)";
} elseif ($madm === 'raunam') {
    $sql .= " AND (sp.MaDM IN (4, 5))";
} elseif ($madm === 'thithaisan' || $madm === 'thit_haisan') {
    $sql .= " AND (sp.MaDM IN (2, 3))";
} elseif ($madm !== 'all' && ctype_digit((string)$madm)) {
    $sql .= " AND sp.MaDM = :madm";
    $params[':madm'] = (int)$madm;
}

// 2. Tìm kiếm tên món thông minh chuẩn tiếng Việt (Hỗ trợ cả có dấu, không dấu, và d <-> đ)
if (!empty($search)) {
    $searchUnaccentD = str_replace(['đ', 'Đ'], ['d', 'D'], $search);
    $searchAccentD = str_replace(['d', 'D'], ['đ', 'Đ'], $search);
    $sql .= " AND (
        sp.TenSP COLLATE utf8mb4_unicode_ci LIKE :search
        OR REPLACE(REPLACE(sp.TenSP, 'đ', 'd'), 'Đ', 'D') COLLATE utf8mb4_unicode_ci LIKE :search_unaccent_d
        OR sp.TenSP COLLATE utf8mb4_unicode_ci LIKE :search_accent_d
        OR sp.MoTa COLLATE utf8mb4_unicode_ci LIKE :search
        OR REPLACE(REPLACE(sp.MoTa, 'đ', 'd'), 'Đ', 'D') COLLATE utf8mb4_unicode_ci LIKE :search_unaccent_d
    )";
    $params[':search'] = '%' . $search . '%';
    $params[':search_unaccent_d'] = '%' . $searchUnaccentD . '%';
    $params[':search_accent_d'] = '%' . $searchAccentD . '%';
}

// 3. Lọc khoảng giá
if ($price_range === 'under30') {
    $sql .= " AND sp.GiaBan < 30000";
} elseif ($price_range === '30to70') {
    $sql .= " AND sp.GiaBan >= 30000 AND sp.GiaBan <= 70000";
} elseif ($price_range === 'above70') {
    $sql .= " AND sp.GiaBan > 70000";
}

// 4. Sắp xếp (mặc định ở "Tất cả" ưu tiên Set Mâm Cơm & Món chính lên trước thay vì gia vị 4k-10k)
if ($sort === 'price_asc') {
    $sql .= " ORDER BY sp.GiaBan ASC";
} elseif ($sort === 'price_desc') {
    $sql .= " ORDER BY sp.GiaBan DESC";
} elseif ($sort === 'name') {
    $sql .= " ORDER BY sp.TenSP ASC";
} else {
    if ($madm === 'all' && empty($search)) {
        $sql .= " ORDER BY CASE WHEN sp.LoaiSP = 'set_mon' OR sp.MaDM = 1 THEN 0 WHEN sp.MaDM IN (2, 3, 7) THEN 1 WHEN sp.MaDM IN (4, 5, 6) THEN 2 ELSE 3 END ASC, sp.LuotBan DESC, sp.MaSP ASC";
    } else {
        $sql .= " ORDER BY sp.LuotBan DESC, sp.MaSP ASC";
    }
}

// ĐẾM TỔNG SỐ SẢN PHẨM KHỚP BỘ LỌC ĐỂ PHÂN TRANG HIỆU NĂNG CAO
$countSql = "SELECT COUNT(*) FROM sanpham sp JOIN danhmuc dm ON sp.MaDM = dm.MaDM WHERE 1=1" . substr($sql, strpos($sql, "WHERE 1=1") + 9);
if (strpos($countSql, " ORDER BY") !== false) {
    $countSql = substr($countSql, 0, strpos($countSql, " ORDER BY"));
}
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalFiltered = (int)$countStmt->fetchColumn();

// Cấu hình phân trang: 24 món/trang (chia đều cho 2, 3, 4 cột trên responsive)
$perPage = 24;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$totalPages = max(1, (int)ceil($totalFiltered / $perPage));
if ($currentPage > $totalPages) $currentPage = $totalPages;
$offset = ($currentPage - 1) * $perPage;

$sql .= " LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// BATCH RATINGS: GOM TRUY VẤN ĐÁNH GIÁ 1 LẦN DUY NHẤT (TRIỆT TIÊU 157 N+1 QUERIES)
$allRatings = getAllProductRatings($pdo);

// Thống kê số lượng từng danh mục
$catCounts = [];
$countsQuery = $pdo->query("SELECT MaDM, COUNT(*) as cnt FROM sanpham GROUP BY MaDM")->fetchAll();
foreach ($countsQuery as $row) {
    $catCounts[$row['MaDM']] = (int)$row['cnt'];
}
$totalAll = array_sum($catCounts);
$sauceTotalCount = (int)$pdo->query("SELECT COUNT(*) FROM sanpham WHERE LoaiSP = 'sot' OR MaDM = 7")->fetchColumn();

renderView('products', get_defined_vars());
