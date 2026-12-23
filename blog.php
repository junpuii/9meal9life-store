<?php
// =============================================================================
// FILE: blog.php - CẨM NANG ẨM THỰC BẾP NHÀ 9MEAL9LIFE (RECIPE-TO-CART)
// TÍCH HỢP 1-CLICK "TỪ CẨM NANG ĐẾN GIỎ HÀNG" CHUẨN ĐỀ TÀI TIỂU LUẬN
// =============================================================================
require_once __DIR__ . '/config/database.php';

$page_title = 'Cẩm Nang Ẩm Thực & Mẹo Nấu Cơm Nhà 9 Phút | 9MEAL9LIFE';
$active_page = 'blog';

// Tra cứu sản phẩm để hiển thị tên và giá nguyên liệu
$productMap = [];
$stmtSP = $pdo->query("SELECT MaSP, TenSP, GiaBan, HinhAnh FROM sanpham");
foreach ($stmtSP->fetchAll(PDO::FETCH_ASSOC) as $p) {
    $productMap[$p['MaSP']] = $p;
}

// Lấy danh sách bài viết động từ bảng camnang (Step 7)
$stmtArticles = $pdo->query("SELECT * FROM camnang ORDER BY NgayTao DESC");
$dbArticles = $stmtArticles->fetchAll(PDO::FETCH_ASSOC);

$recipes = [];
foreach ($dbArticles as $art) {
    $rawSteps = explode("\n", $art['NoiDung'] ?? '');
    $steps = [];
    foreach ($rawSteps as $st) {
        $st = trim($st);
        if ($st !== '') {
            $steps[] = preg_replace('/^Bước\s*\d+\s*:\s*/ui', '', $st);
        }
    }
    if (empty($steps)) {
        $steps = ['Sơ chế nguyên liệu tươi sạch 9MEAL', 'Nấu theo hướng dẫn chuẩn 9 phút', 'Dọn ra đĩa và thưởng thức nóng hổi'];
    }

    $ingIds = array_filter(array_map('trim', explode(',', $art['NguyenLieuIds'] ?? '')));
    $ingredients = [];
    foreach ($ingIds as $iId) {
        if (isset($productMap[$iId])) {
            $ingredients[] = $productMap[$iId]['TenSP'] . ' (' . formatMoney($productMap[$iId]['GiaBan']) . ')';
        } else {
            $ingredients[] = $iId;
        }
    }
    if (empty($ingredients)) {
        $ingredients = ['Nguyên liệu tươi sạch định lượng sẵn', 'Gói sốt độc quyền 9MEAL'];
    }

    $firstId = !empty($ingIds) ? $ingIds[0] : '9M_GD_BAROI';
    $recipes[] = [
        'id'          => 'details.php?id=' . urlencode($firstId),
        'product_ids' => $art['NguyenLieuIds'] ?: $firstId,
        'icon'        => '🍲',
        'title'       => $art['TieuDe'],
        'time'        => $art['ThoiGianNau'] ?: '9-12 Phút',
        'servings'    => $art['KhauPhan'] ?: '2-4 Người',
        'calories'    => ($art['Calo'] ?: 550) . ' Kcal',
        'image'       => $art['HinhAnh'] ?: 'images/hero_9meal9life.jpg',
        'author'      => $art['TacGia'] ?: 'Ban Biên Tập 9MEAL9LIFE',
        'summary'     => $art['MoTaNgan'],
        'ingredients' => $ingredients,
        'steps'       => $steps,
        'tip'         => 'Luôn sử dụng nguyên liệu đã sơ chế và gói sốt định lượng sẵn để tiết kiệm 80% thời gian đứng bếp.'
    ];
}

renderView('blog', get_defined_vars());
