<?php
/**
 * @var array $products
 * @var array $danhMucs
 * @var array $allRatings
 * @var array $catCounts
 * @var int $totalAll
 * @var int $totalFiltered
 * @var int $perPage
 * @var int $currentPage
 * @var int $totalPages
 * @var string $madm
 * @var string $price_range
 * @var string $search
 * @var string $sort
 * @var string $mainHeading
 * @var string $subHeading
 * @var string $breadcrumbCurrent
 * @var callable $buildPageUrl
 * @var array $queryParams
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

  <main class="container" style="padding-top:30px;padding-bottom:96px">
    <!-- BREADCRUMB & TIÊU ĐỀ TRANG -->
    <div id="catalogHeaderBar" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px">
      <div>
        <nav aria-label="Breadcrumb" style="font-size:13.5px;color:var(--text-muted);display:flex;align-items:center;gap:6px">
          <a href="index.php" class="breadcrumb-link" style="color:#475569">Trang Chủ</a> /
          <strong style="color:var(--primary-dark)"><?= e($breadcrumbCurrent) ?></strong>
        </nav>
        <h1 style="font-size:28px;font-weight:900;color:#0F172A;margin-top:4px">
          <?= e($mainHeading) ?>
        </h1>
        <p style="font-size:14px;color:var(--text-muted);margin:4px 0 0">
          <?= e($subHeading) ?>
        </p>
      </div>
      <div style="font-size:14px;color:var(--text-muted)">
        Hiển thị <strong><?= count($products) ?></strong> / <?= $totalFiltered ?> sản phẩm<?= ($totalFiltered < $totalAll) ? ' <span style="opacity:0.75">(tổng ' . $totalAll . ')</span>' : '' ?>
      </div>
    </div>

    <!-- BỐ CỤC 2 CỘT: SIDEBAR BÊN TRÁI + LƯỚI BÊN PHẢI -->
    <!-- MỤC 6: BỘ THANH LỌC DANH MỤC NHANH (QUICK CATEGORY PILLS STRIP) -->
    <div id="catalogQuickPills" style="display:flex;align-items:center;gap:8px;overflow-x:auto;padding-bottom:14px;margin-bottom:24px;border-bottom:1px solid #E2E8F0" class="quick-pills-bar no-scrollbar">
      <a href="products.php?cat=all" class="pill-cat <?= ($madm === 'all' || empty($madm)) ? 'active' : '' ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
        <span>Tất Cả (<?= $totalAll ?>)</span>
      </a>
      <a href="products.php?cat=1" class="pill-cat <?= ($madm === '1') ? 'active' : '' ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m2 7 10-5 10 5-10 5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
        <span>Set Mâm Cơm &amp; Lẩu (<?= $catCounts[1] ?? 0 ?>)</span>
      </a>
      <a href="products.php?cat=healthy" class="pill-cat <?= ($madm === 'healthy' || $madm === 'eatclean') ? 'active' : '' ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
        <span>Healthy &amp; Eat Clean</span>
      </a>
      <a href="products.php?cat=sot" class="pill-cat <?= ($madm === '7' || $madm === 'sot') ? 'active' : '' ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v6"/><path d="m4.93 10.93 4.24 4.24"/><path d="M2 18h20"/><path d="M20 18v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2"/></svg>
        <span>Sốt &amp; Nước Cốt (<?= $sauceTotalCount ?? ($catCounts[7] ?? 0) ?>)</span>
        <span style="background:#E30B5C;color:#FFFFFF;font-size:10px;font-weight:800;padding:1px 6px;border-radius:999px;line-height:1.4;letter-spacing:0.3px">HOT</span>
      </a>
      <a href="products.php?cat=thithaisan" class="pill-cat <?= (in_array($madm, ['thithaisan', 'thit_haisan', '2', '3'], true)) ? 'active' : '' ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
        <span>Thịt &amp; Thủy Hải Sản (<?= ($catCounts[2] ?? 0) + ($catCounts[3] ?? 0) ?>)</span>
      </a>
      <a href="products.php?cat=raunam" class="pill-cat <?= ($madm === 'raunam' || $madm === '4' || $madm === '5') ? 'active' : '' ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
        <span>Rau Củ &amp; Nấm (<?= ($catCounts[4] ?? 0) + ($catCounts[5] ?? 0) ?>)</span>
      </a>
      <a href="products.php?cat=8" class="pill-cat <?= ($madm === '8' || $madm === 'giavi') ? 'active' : '' ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        <span>Gia Vị Gói Nhỏ (<?= $catCounts[8] ?? 0 ?>)</span>
      </a>
    </div>

    <div style="display:grid;grid-template-columns:280px 1fr;gap:32px;align-items:start" class="catalog-layout">
      
      <!-- CỘT TRÁI: STICKY FILTER SIDEBAR (280PX) -->
      <aside style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:22px;box-shadow:var(--shadow-sm);position:sticky;top:90px" class="filter-sidebar">
        <form method="GET" action="products.php" id="filterForm">
          
          <!-- TÌM KIẾM TỪ KHÓA -->
          <div style="margin-bottom:24px">
            <label for="productSearch" style="font-size:12.5px;font-weight:800;color:var(--primary-dark);text-transform:uppercase;letter-spacing:0.5px;display:flex;align-items:center;gap:6px;margin-bottom:8px">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              <span>Tìm Kiếm Sản Phẩm</span>
            </label>
            <div style="display:flex;gap:8px">
              <input id="productSearch" type="search" name="search" value="<?= e($search) ?>" aria-label="Tìm kiếm sản phẩm" placeholder="Tìm món, sốt, thịt..." style="flex:1;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box;min-height:46px">
              <button type="submit" class="btn btn-primary motion-btn-spring" style="padding:0 16px;min-height:46px;font-size:13.5px;font-weight:800;white-space:nowrap;border-radius:8px">Tìm</button>
            </div>
          </div>

          <details class="catalog-filter-details" open>
          <summary class="catalog-filter-summary">
            <span>Bộ lọc &amp; sắp xếp</span>
            <span class="catalog-filter-summary-hint">Chạm để mở</span>
          </summary>

          <!-- LỌC THEO NHÓM DANH MỤC ĐỘNG -->
          <div style="margin-bottom:24px;border-top:1px solid #F1F5F9;padding-top:16px">
            <span style="font-size:12.5px;font-weight:800;color:var(--primary-dark);text-transform:uppercase;letter-spacing:0.5px;display:flex;align-items:center;gap:6px;margin-bottom:10px">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/></svg>
              <span>Danh Mục Bán Lẻ</span>
            </span>
            <div class="catalog-filter-categories" style="display:flex;flex-direction:column;gap:6px">
              <a href="products.php?cat=all&search=<?= urlencode($search) ?>&price_range=<?= urlencode($price_range) ?>&sort=<?= urlencode($sort) ?>" 
                 class="sidebar-cat-link <?= ($madm === 'all') ? 'active' : '' ?>"
                 style="<?= ($madm === 'all') ? 'background:var(--primary-dark);color:#fff;font-weight:700' : 'color:#334155' ?>">
                <span>Tất Cả Sản Phẩm</span>
                <span style="font-size:11.5px;padding:2px 8px;border-radius:9999px;background:rgba(0,0,0,0.08)"><?= $totalAll ?></span>
              </a>

              <?php foreach ($danhMucs as $dm): ?>
                <?php 
                  $dmId = (string)$dm['MaDM']; 
                  $isCatActive = ($madm === $dmId || ($madm === 'sot' && $dmId === '7') || (in_array($madm, ['thithaisan', 'thit_haisan'], true) && in_array($dmId, ['2', '3'], true)) || ($madm === 'raunam' && in_array($dmId, ['4', '5'], true)));
                ?>
                <a href="products.php?cat=<?= $dmId ?>&search=<?= urlencode($search) ?>&price_range=<?= urlencode($price_range) ?>&sort=<?= urlencode($sort) ?>" 
                   class="sidebar-cat-link <?= $isCatActive ? 'active' : '' ?>"
                   style="<?= $isCatActive ? 'background:var(--primary-dark);color:#fff;font-weight:700' : 'color:#334155' ?>">
                  <span><?= e($dm['TenDM']) ?></span>
                  <span style="font-size:11.5px;padding:2px 8px;border-radius:9999px;background:rgba(0,0,0,0.08)"><?= $catCounts[$dm['MaDM']] ?? 0 ?></span>
                </a>
              <?php endforeach; ?>
            </div>
            <input type="hidden" name="cat" value="<?= e($madm) ?>">
          </div>

          <!-- LỌC THEO KHOẢNG GIÁ -->
          <div style="margin-bottom:24px;border-top:1px solid #F1F5F9;padding-top:16px">
            <span style="font-size:12.5px;font-weight:800;color:var(--primary-dark);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:10px">
              Mức Giá Ngân Sách
            </span>
            <div style="display:flex;flex-direction:column;gap:8px;font-size:13.5px">
              <label style="display:flex;align-items:center;gap:8px;cursor:pointer;min-height:36px">
                <input type="radio" name="price_range" value="all" <?= ($price_range === 'all') ? 'checked' : '' ?> onchange="if(window.submitCatalogFilter){window.submitCatalogFilter();}else{this.form.submit();}">
                <span>Tất cả mức giá</span>
              </label>
              <label style="display:flex;align-items:center;gap:8px;cursor:pointer;min-height:36px">
                <input type="radio" name="price_range" value="under30" <?= ($price_range === 'under30') ? 'checked' : '' ?> onchange="if(window.submitCatalogFilter){window.submitCatalogFilter();}else{this.form.submit();}">
                <span>Dưới 30.000đ (Rau củ &amp; Sốt)</span>
              </label>
              <label style="display:flex;align-items:center;gap:8px;cursor:pointer;min-height:36px">
                <input type="radio" name="price_range" value="30to70" <?= ($price_range === '30to70') ? 'checked' : '' ?> onchange="if(window.submitCatalogFilter){window.submitCatalogFilter();}else{this.form.submit();}">
                <span>30.000đ – 70.000đ (Thịt tươi / Món lẻ)</span>
              </label>
              <label style="display:flex;align-items:center;gap:8px;cursor:pointer;min-height:36px">
                <input type="radio" name="price_range" value="above70" <?= ($price_range === 'above70') ? 'checked' : '' ?> onchange="if(window.submitCatalogFilter){window.submitCatalogFilter();}else{this.form.submit();}">
                <span>Trên 70.000đ (Set Mâm Cơm &amp; Hải Sản)</span>
              </label>
            </div>
          </div>

          <!-- SẮP XẾP -->
          <div style="margin-bottom:16px;border-top:1px solid #F1F5F9;padding-top:16px">
            <label style="font-size:12.5px;font-weight:800;color:var(--primary-dark);text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:8px">
              Sắp Xếp
            </label>
            <select name="sort" onchange="if(window.submitCatalogFilter){window.submitCatalogFilter();}else{this.form.submit();}" style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:13.5px;min-height:48px;box-sizing:border-box">
              <option value="popular" <?= ($sort === 'popular') ? 'selected' : '' ?>>Bán chạy nhất</option>
              <option value="price_asc" <?= ($sort === 'price_asc') ? 'selected' : '' ?>>Giá tăng dần</option>
              <option value="price_desc" <?= ($sort === 'price_desc') ? 'selected' : '' ?>>Giá giảm dần</option>
              <option value="name" <?= ($sort === 'name') ? 'selected' : '' ?>>Tên sản phẩm A-Z</option>
            </select>
          </div>

          <div class="catalog-filter-actions" style="display:flex;gap:8px;margin-top:4px">
            <button type="submit" class="btn btn-primary motion-btn-spring" style="flex:1;min-height:44px">Áp Dụng</button>
            <a href="products.php" class="btn btn-outline motion-btn-spring" style="min-height:44px" title="Xóa bộ lọc">Làm mới</a>
          </div>
          </details>
        </form>
      </aside>

      <!-- CỘT PHẢI: LƯỚI SẢN PHẨM 3 CỘT -->
      <section id="catalogProductsSection">
        <?php if (empty($products)): ?>
          <div style="background:#fff;border-radius:18px;border:1px solid #E2E8F0;padding:50px 20px;text-align:center">
            <div style="margin-bottom:16px"><svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--text-muted)"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
            <h3 style="font-size:18px;color:#0F172A;margin-bottom:8px">Không tìm thấy sản phẩm phù hợp</h3>
            <p style="color:var(--text-muted);font-size:14px;margin-bottom:20px">Thử chọn từ khóa khác hoặc xóa bớt tiêu chí lọc ngân sách.</p>
            <a href="products.php" class="btn btn-primary" style="min-height:48px">Xem toàn bộ thực đơn</a>
          </div>
        <?php else: ?>
          <!-- SKELETON LOADING GRID (INSTANT FEEDBACK KHI CHUYỂN DANH MỤC) -->
          <div id="productsSkeletonGrid" class="products-grid" style="display:none;" aria-hidden="true">
            <?php for ($sk = 0; $sk < 6; $sk++): ?>
              <div class="product-bento-card skeleton-card-item" style="pointer-events:none;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:18px;overflow:hidden;padding:12px">
                <div class="skeleton-liquid-silk" style="aspect-ratio:1/1;width:100%;border-radius:12px;margin-bottom:12px"></div>
                <div style="padding:4px">
                  <div style="display:flex;gap:6px;margin-bottom:10px">
                    <div class="skeleton-liquid-silk" style="height:16px;width:70px;border-radius:4px"></div>
                    <div class="skeleton-liquid-silk" style="height:16px;width:50px;border-radius:4px"></div>
                  </div>
                  <div class="skeleton-liquid-silk" style="height:18px;width:85%;border-radius:4px;margin-bottom:8px"></div>
                  <div class="skeleton-liquid-silk" style="height:14px;width:60%;border-radius:4px;margin-bottom:14px"></div>
                  <div style="display:flex;gap:6px;margin-bottom:16px">
                    <div class="skeleton-liquid-silk" style="height:22px;width:45px;border-radius:999px"></div>
                    <div class="skeleton-liquid-silk" style="height:22px;width:65px;border-radius:999px"></div>
                    <div class="skeleton-liquid-silk" style="height:22px;width:55px;border-radius:999px"></div>
                  </div>
                  <div style="display:flex;justify-content:space-between;align-items:center;padding-top:8px;border-top:1px solid #F1F5F9">
                    <div class="skeleton-liquid-silk" style="height:22px;width:80px;border-radius:4px"></div>
                    <div class="skeleton-liquid-silk" style="height:32px;width:60px;border-radius:8px"></div>
                  </div>
                </div>
              </div>
            <?php endfor; ?>
          </div>

          <div class="products-grid" id="mainProductsGrid">
            <?php foreach ($products as $sp): ?>
              <?php 
                $rData = $allRatings[$sp['MaSP']] ?? ['avg' => 5.0, 'count' => 0]; 
                $isFav = isWishlisted($sp['MaSP']);
                $spMaDM = (int)($sp['MaDM'] ?? 0);
                $spLoai = (string)($sp['LoaiSP'] ?? '');
                $isGiaVi = ($spMaDM === 8 || $spLoai === 'gia_vi')
                           || ($spLoai !== 'set_mon' && $spMaDM !== 1 && $spMaDM !== 7 && (int)($sp['ThoiGianNau'] ?? 0) <= 1);
              ?>
              <div class="product-bento-card" onclick="if(!event.target.closest('button, a') && !event.ctrlKey && !event.metaKey && !event.shiftKey) window.location.href='details.php?id=<?= urlencode($sp['MaSP']) ?>'" style="cursor:pointer">
                <div class="product-thumb-wrap">
                  <a href="details.php?id=<?= urlencode($sp['MaSP']) ?>" style="display:block;width:100%;height:100%">
                    <img src="<?= e(productImage($sp['HinhAnh'])) ?>" alt="<?= e($sp['TenSP']) ?>" loading="lazy" decoding="async" width="300" height="300" style="aspect-ratio:1/1;object-fit:cover" onload="this.classList.add('is-loaded')" onerror="this.classList.add('is-loaded');this.onerror=null;this.src='images/baroi_khotieu.jpg';">
                  </a>
                  <span class="product-frosted-badge"><?= e($sp['TenDM']) ?></span>
                  
                  <!-- NÚT YÊU THÍCH ❤️ -->
                  <button type="button" class="btn-wishlist-toggle <?= $isFav ? 'active' : '' ?>" onclick="event.stopPropagation(); toggleWishlist('<?= e($sp['MaSP']) ?>', this)" title="Lưu yêu thích" aria-label="Yêu thích" style="position:absolute;top:10px;right:10px;z-index:2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="<?= $isFav ? '#EF4444' : 'none' ?>" stroke="<?= $isFav ? '#EF4444' : '#64748B' ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                  </button>

                  <?php if (!$isGiaVi && !empty($sp['ThoiGianNau']) && $sp['ThoiGianNau'] > 1): ?>
                    <span style="position:absolute;bottom:10px;left:10px;background:rgba(15,23,42,0.75);backdrop-filter:blur(4px);color:#fff;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px"><?= (int)$sp['ThoiGianNau'] ?> phút</span>
                  <?php endif; ?>
                </div>

                <div class="product-body-content">
                  <div style="display:flex;align-items:center;gap:6px;margin-bottom:6px">
                    <span class="badge-fresh" style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:4px">
                      <?= e($sp['Badge'] ?: 'Tươi trong ngày') ?>
                    </span>
                    <span style="font-size:12px;color:var(--text-muted)">
                      • <?= e($sp['DonViTinh'] ?: 'Khay sơ chế') ?>
                    </span>
                  </div>

                  <a href="details.php?id=<?= urlencode($sp['MaSP']) ?>" class="product-title">
                    <?= e($sp['TenSP']) ?>
                  </a>
                  <p style="font-size:13px;color:var(--text-muted);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:12px;line-height:1.5">
                    <?= e($sp['MoTa']) ?>
                  </p>

                  <div class="product-pills-row">
                    <span class="nutrition-pill" style="color:var(--c-gold-star);background:rgba(255,184,0,0.12);display:inline-flex;align-items:center;gap:4px">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="#F59E0B" stroke="#F59E0B" stroke-width="1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                      <strong style="color:var(--text-body)"><?= number_format($rData['avg'], 1) ?></strong>
                    </span>
                    <span class="nutrition-pill" style="color:var(--c-green-on-white);background:rgba(11,227,146,0.12);font-weight:700"><?= $sp['Calo'] ?: 450 ?> Kcal</span>
                    <?php if (!$isGiaVi && !empty($sp['ThoiGianNau']) && $sp['ThoiGianNau'] > 1): ?>
                      <span class="nutrition-pill" style="display:inline-flex;align-items:center;gap:4px">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span><?= (int)$sp['ThoiGianNau'] ?> Phút</span>
                      </span>
                    <?php else: ?>
                      <span class="nutrition-pill">Đã bán: <?= $sp['LuotBan'] ?></span>
                    <?php endif; ?>
                  </div>

                  <div class="product-footer-row" style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:nowrap">
                    <div style="min-width:0">
                      <span class="product-price-val"><?= formatMoney($sp['GiaBan']) ?></span>
                      <?php if ($sp['GiaGoc']): ?>
                        <span class="product-orig-price" style="font-size:12px;color:#64748B;text-decoration:line-through;margin-left:4px"><?= formatMoney($sp['GiaGoc']) ?></span>
                      <?php endif; ?>
                    </div>
                    <button type="button" class="btn-quick-add motion-btn-spring" onclick="event.stopPropagation(); quickAddToCart(<?= e(json_encode((string)$sp['MaSP'], JSON_UNESCAPED_UNICODE)) ?>, <?= e(json_encode((string)$sp['TenSP'], JSON_UNESCAPED_UNICODE)) ?>, this)" style="position:relative;z-index:2;flex-shrink:0" title="Thêm vào giỏ">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                      <span>Thêm</span>
                    </button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <?php if ($totalPages > 1): ?>
            <!-- PHÂN TRANG BENTO LUXURY (WCAG Touch Targets >= 44px) -->
            <nav class="pagination-container" aria-label="Phân trang danh sách món ăn" style="display:flex;justify-content:center;align-items:center;gap:8px;margin-top:40px;flex-wrap:wrap">
              <?php
                $queryParams = $_GET;
                $buildPageUrl = function($p) use ($queryParams) {
                    $queryParams['page'] = $p;
                    return 'products.php?' . http_build_query($queryParams);
                };
              ?>
              <?php if ($currentPage > 1): ?>
                <a href="<?= e($buildPageUrl($currentPage - 1)) ?>" class="pagination-link pagination-prev" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:44px;padding:0 18px;border-radius:9999px;background:#FFFFFF;border:1px solid rgba(136,7,55,0.15);color:var(--c-midnight-wine);font-weight:700;font-size:14px;box-shadow:var(--shadow-xs);transition:var(--transition)" aria-label="Trang trước">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                  <span>Trước</span>
                </a>
              <?php endif; ?>

              <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <?php if ($p == 1 || $p == $totalPages || ($p >= $currentPage - 2 && $p <= $currentPage + 2)): ?>
                  <?php if ($p == $currentPage): ?>
                    <span class="pagination-link is-active" style="display:inline-flex;align-items:center;justify-content:center;min-width:44px;min-height:44px;padding:0 14px;border-radius:9999px;background:var(--c-raspberry-cta);color:#FFFFFF;font-weight:800;font-size:14px;box-shadow:0 4px 14px rgba(227,11,92,0.35)" aria-current="page"><?= $p ?></span>
                  <?php else: ?>
                    <a href="<?= e($buildPageUrl($p)) ?>" class="pagination-link" style="display:inline-flex;align-items:center;justify-content:center;min-width:44px;min-height:44px;padding:0 14px;border-radius:9999px;background:#FFFFFF;border:1px solid rgba(136,7,55,0.15);color:var(--c-midnight-wine);font-weight:700;font-size:14px;box-shadow:var(--shadow-xs);transition:var(--transition)"><?= $p ?></a>
                  <?php endif; ?>
                <?php elseif ($p == 2 || $p == $totalPages - 1): ?>
                  <span class="pagination-dots" style="display:inline-flex;align-items:center;justify-content:center;min-width:36px;color:var(--text-muted);font-weight:800">…</span>
                <?php endif; ?>
              <?php endfor; ?>

              <?php if ($currentPage < $totalPages): ?>
                <a href="<?= e($buildPageUrl($currentPage + 1)) ?>" class="pagination-link pagination-next" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:44px;padding:0 18px;border-radius:9999px;background:#FFFFFF;border:1px solid rgba(136,7,55,0.15);color:var(--c-midnight-wine);font-weight:700;font-size:14px;box-shadow:var(--shadow-xs);transition:var(--transition)" aria-label="Trang tiếp">
                  <span>Tiếp</span>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </a>
              <?php endif; ?>
            </nav>
          <?php endif; ?>
        <?php endif; ?>
      </section>

    </div>
  </main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
