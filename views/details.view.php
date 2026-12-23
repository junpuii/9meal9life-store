<?php
/**
 * @var array $product
 * @var string|int $id
 * @var string $reviewMsg
 * @var array $reviews
 * @var array $ratingData
 * @var array $setIngredients
 * @var array $pantryMicroPacks
 * @var array $linkedSets
 * @var bool $isOutOfStock
 * @var array $substituteProducts
 * @var string $pairingType
 * @var string $pairingRationale
 * @var array|false $pairedDish
 * @var array $companionProducts
 * @var bool $isFav
 * @var array|null $currentUser
 * @var string $page_title
 * @var string $active_page
 * @var bool|null $isGiaViDetail
 */

require_once __DIR__ . '/../includes/header.php';

// Phân loại chuẩn xác món gia vị/ăn liền vs món cần nấu (không nhầm "Ba chỉ kho tiêu", "Bò sốt tiêu đen"...)
$prodMaDM = (int)($product['MaDM'] ?? 0);
$prodLoai = (string)($product['LoaiSP'] ?? '');
$prodCookMin = (int)($product['ThoiGianNau'] ?? 0);
$isGiaViDetail = ($prodMaDM === 8 || $prodLoai === 'gia_vi')
                 || ($prodLoai !== 'set_mon' && $prodMaDM !== 1 && $prodMaDM !== 7 && $prodCookMin <= 1);
?>

  <main class="container" style="padding-top:30px;padding-bottom:92px">
    <!-- MỤC STICKY TOP NUTRITION & QUICK-BUY BAR (HIỂN THỊ GỌN NGAY DƯỚI HEADER) -->
    <div id="stickyDetailBar" class="sticky-detail-bar" style="position:fixed;top:72px;left:0;right:0;z-index:995;background:rgba(255,255,255,0.96);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid rgba(136,7,55,0.14);box-shadow:0 6px 20px rgba(45,2,18,0.08);transform:translateY(-16px);opacity:0;pointer-events:none;transition:transform 0.25s cubic-bezier(0.16,1,0.3,1), opacity 0.22s ease;will-change:transform, opacity">
      <div class="container" style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding-top:8px;padding-bottom:8px;min-height:54px">
        <div style="display:flex;align-items:center;gap:12px;min-width:0">
          <img src="<?= e(productImage($product['HinhAnh'])) ?>" alt="<?= e($product['TenSP']) ?>" style="width:40px;height:40px;border-radius:8px;object-fit:cover;border:1px solid #E2E8F0;flex-shrink:0" onerror="this.onerror=null;this.src='images/hero_9meal9life.jpg';">
          <div style="min-width:0">
            <strong style="display:block;font-size:14px;color:#0F172A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:280px">
              <?= e($product['TenSP']) ?>
            </strong>
            <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--text-muted)">
              <span style="color:#059669;font-weight:700"><?= $product['Calo'] ? "{$product['Calo']} Kcal" : '450 Kcal' ?></span>
              <span class="sticky-meta-hide">•</span>
              <span class="sticky-meta-hide"><?= (!empty($isGiaViDetail)) ? 'Ăn liền' : ($product['ThoiGianNau'] ?? 9) . ' Phút nấu' ?></span>
            </div>
          </div>
        </div>

        <div style="display:flex;align-items:center;gap:14px;flex-shrink:0">
          <strong id="stickyDisplayPrice" style="font-size:17px;font-weight:900;color:var(--primary-dark)">
            <?= formatMoney($product['GiaBan']) ?>
          </strong>
          <?php if ($isOutOfStock): ?>
            <span style="background:#FEE2E2;color:#DC2626;font-size:12.5px;font-weight:800;padding:6px 12px;border-radius:8px">
              Tạm Hết Hàng
            </span>
          <?php else: ?>
            <button type="button" onclick="triggerStickyAddToCart(this)" class="btn btn-primary" style="min-height:40px;padding:6px 16px;font-size:13px;display:inline-flex;align-items:center;gap:6px;border-radius:8px;font-weight:800">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
              <span>Thêm Giỏ Hàng</span>
            </button>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- BREADCRUMB -->
    <nav aria-label="Breadcrumb" class="detail-breadcrumb">
      <a href="index.php" class="breadcrumb-link" style="color:#475569">Trang Chủ</a> /
      <a href="products.php" class="breadcrumb-link" style="color:#475569">Cửa Hàng Thực Phẩm</a> /
      <a href="products.php?cat=<?= urlencode($product['MaDM']) ?>" class="breadcrumb-link" style="color:#475569"><?= e($product['TenDM']) ?></a> /
      <strong style="color:var(--primary-dark)"><?= e($product['TenSP']) ?></strong>
    </nav>

    <!-- KHUNG CHI TIẾT SẢN PHẨM -->
    <div class="detail-grid">
      
      <!-- CỘT TRÁI: HÌNH ẢNH & THUMBNAILS -->
      <div class="detail-gallery-col">
        <div class="detail-main-img-wrap">
          <img src="<?= e(productImage($product['HinhAnh'])) ?>" id="mainDetailImg" alt="<?= e($product['TenSP']) ?>" style="width:100%;height:100%;object-fit:cover" onerror="this.onerror=null;this.src='images/hero_9meal9life.jpg';">
          
          <!-- BADGE TẠM HẾT HÀNG NẾU TỒN KHO <= 0 -->
          <?php if ($isOutOfStock): ?>
            <div style="position:absolute;top:14px;left:14px;background:#EF4444;color:#fff;font-size:12px;font-weight:800;padding:6px 14px;border-radius:9999px;box-shadow:0 2px 8px rgba(239,68,68,0.4)">
              ⚠️ Tạm Hết Hàng Trong Ngày
            </div>
          <?php endif; ?>

          <!-- NÚT YÊU THÍCH -->
          <button type="button" class="btn-wishlist-toggle <?= $isFav ? 'active' : '' ?>" onclick="toggleWishlist('<?= e($product['MaSP']) ?>', this)" title="Lưu yêu thích" aria-label="Yêu thích" style="position:absolute;top:14px;right:14px;width:38px;height:38px;border-radius:50%;background:#fff;border:1px solid #E2E8F0;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,0.08)">
            <?php if ($isFav): ?>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="#E30B5C" stroke="#E30B5C" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <?php else: ?>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#64748B" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <?php endif; ?>
          </button>
        </div>
        <?php
          $mainImgSrc = productImage($product['HinhAnh']);
          $detailGallery = [
            ['src' => $mainImgSrc, 'label' => $product['TenSP']]
          ];
          $seenGallerySrcs = [$mainImgSrc => true];
          if (!empty($setIngredients) && is_array($setIngredients)) {
            foreach ($setIngredients as $ingItem) {
              $ingSrc = productImage($ingItem['HinhAnh'] ?? '');
              if ($ingSrc !== '' && !isset($seenGallerySrcs[$ingSrc])) {
                $seenGallerySrcs[$ingSrc] = true;
                $detailGallery[] = [
                  'src'   => $ingSrc,
                  'label' => $ingItem['TenSP'] ?? 'Nguyên liệu trong set'
                ];
                if (count($detailGallery) >= 4) break;
              }
            }
          }
        ?>
        <?php if (count($detailGallery) > 1): ?>
          <div class="detail-thumb-strip" id="detailThumbStrip">
            <?php foreach ($detailGallery as $gIdx => $gItem): ?>
              <img src="<?= e($gItem['src']) ?>"
                   onclick="changeDetailThumb(this.src, this)"
                   alt="<?= e($gItem['label']) ?>"
                   title="<?= e($gItem['label']) ?>"
                   class="detail-thumb-item <?= $gIdx === 0 ? 'is-active' : '' ?>"
                   style="border:<?= $gIdx === 0 ? '2px solid var(--primary)' : '1px solid #CBD5E1' ?>">
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- CỘT PHẢI: THÔNG TIN CHI TIẾT & BỘ CHỌN KHẨU PHẦN -->
      <div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;flex-wrap:wrap">
          <span class="badge-fresh" style="padding:4px 12px;border-radius:9999px;font-size:12px;font-weight:700">
            <?= e($product['Badge'] ?: 'Tươi trong ngày') ?>
          </span>
          <span style="font-size:12.5px;color:var(--text-muted)">
            <?= e($product['TenDM']) ?> • Mã: <strong><?= e($product['MaSP']) ?></strong>
          </span>
        </div>

        <h1 style="font-size:28px;font-weight:900;color:#0F172A;line-height:1.3;margin-bottom:8px">
          <?= e($product['TenSP']) ?>
        </h1>

        <!-- ĐÁNH GIÁ SAO VÀ ĐÃ BÁN -->
        <div style="display:flex;align-items:center;flex-wrap:wrap;gap:6px 12px;margin-bottom:14px;font-size:13.5px">
          <span style="color:#F59E0B;font-weight:800">
            ⭐ <?= number_format($ratingData['avg'], 1) ?> / 5.0 (<?= $ratingData['count'] ?> đánh giá)
          </span>
          <span style="color:var(--text-muted)">•</span>
          <span style="color:var(--text-muted)">Đã bán: <strong><?= $product['LuotBan'] ?></strong></span>
          <span style="color:var(--text-muted)">•</span>
          <span style="color:#880737;font-weight:700">Quy cách: <?= e($product['DonViTinh'] ?: 'Khay sơ chế') ?></span>
        </div>

        <p style="font-size:14.5px;color:var(--text-muted);line-height:1.6;margin-bottom:20px">
          <?= e($product['MoTa']) ?>
        </p>

        <!-- CHỈ SỐ NHANH SẢN PHẨM -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(90px, 1fr));gap:12px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:14px;margin-bottom:24px">
          <div>
            <span style="font-size:11.5px;color:var(--text-muted);display:block">Chuẩn Bị</span>
            <strong style="font-size:15px;color:#0F172A"><?= $isGiaViDetail ? 'Ăn liền' : ($product['PrepTime'] ?? 5) . ' Phút' ?></strong>
          </div>
          <div>
            <span style="font-size:11.5px;color:var(--text-muted);display:block">Nấu Chín</span>
            <strong style="font-size:15px;color:var(--accent)"><?= $isGiaViDetail ? 'Không cần nấu' : ($product['ThoiGianNau'] ?? 9) . ' Phút' ?></strong>
          </div>
          <div>
            <span style="font-size:11.5px;color:var(--text-muted);display:block">Năng Lượng</span>
            <strong style="font-size:14px;color:var(--c-green-on-white)"><?= $product['Calo'] ? "{$product['Calo']} Kcal" : '450 Kcal' ?></strong>
          </div>
          <div>
            <span style="font-size:11.5px;color:var(--text-muted);display:block">Bảo Quản Lạnh</span>
            <strong style="font-size:13.5px;color:var(--primary-dark)">Ngăn mát</strong>
          </div>
        </div>

        <?php if ($product['LoaiSP'] === 'set_mon'): ?>
          <!-- BỘ CHỌN KHẨU PHẦN ĐỘNG CHO SET MÂM CƠM -->
          <div style="margin-bottom:24px">
            <label style="font-size:13.5px;font-weight:800;color:var(--primary-dark);display:block;margin-bottom:10px">
              Chọn Khẩu Phần (Định lượng &amp; Giá tự động nhảy số):
            </label>
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(110px, 1fr));gap:8px" id="portionSelector">
              <button type="button" class="btn btn-outline portion-pill active" onclick="selectPortion('1 Người', 1.0, this)" style="padding:8px;font-size:13px;border-color:var(--primary);background:var(--primary-soft);color:var(--primary-dark)">
                1 Người<br><small style="color:var(--text-muted)">(x1.0)</small>
              </button>
              <button type="button" class="btn btn-outline portion-pill" onclick="selectPortion('2 Người', 1.8, this)" style="padding:8px;font-size:13px">
                2 Người<br><small style="color:var(--text-muted)">(x1.8)</small>
              </button>
              <button type="button" class="btn btn-outline portion-pill" onclick="selectPortion('3-4 Người', 2.8, this)" style="padding:8px;font-size:13px">
                3-4 Người<br><small style="color:var(--text-muted)">(x2.8)</small>
              </button>
              <button type="button" class="btn btn-outline portion-pill" onclick="selectPortion('Gia đình 5-6 Người', 4.0, this)" style="padding:8px;font-size:13px">
                Gia đình 5-6N<br><small style="color:var(--text-muted)">(x4.0)</small>
              </button>
            </div>
          </div>
        <?php endif; ?>

        <!-- GIÁ TIỀN NHẢY ĐỘNG -->
        <div style="display:flex;align-items:baseline;gap:14px;margin-bottom:24px;border-top:1px solid #E2E8F0;padding-top:20px">
          <span style="font-size:32px;font-weight:900;color:var(--primary-dark)" id="displayPrice">
            <?= formatMoney($product['GiaBan']) ?>
          </span>
          <span style="font-size:14px;color:var(--text-muted)">/ <?= e($product['DonViTinh'] ?: 'khay sơ chế tươi sạch') ?></span>
          <span id="bundleSavingsBadge" style="display:none;background:#FEF2F2;color:#DC2626;border:1px solid #FECACA;padding:4px 10px;border-radius:9999px;font-size:12px;font-weight:800"></span>
        </div>

        <?php if ($isOutOfStock): ?>
          <!-- ============================================================= -->
          <!-- MỤC 4: THUẬT TOÁN GỢI Ý THAY THẾ KHI HẾT HÀNG (SMART OUT-OF-STOCK SWAP) -->
          <!-- ============================================================= -->
          <div style="background:#FFFBEB;border:1.5px solid #FCD34D;border-radius:14px;padding:20px;margin-bottom:24px">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
              <div style="width:36px;height:36px;border-radius:50%;background:#FEF3C7;border:1px solid #FDE68A;display:flex;align-items:center;justify-content:center;color:#D97706;flex-shrink:0">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
              </div>
              <div>
                <strong style="color:#92400E;font-size:14.5px">Món này vừa tạm hết suất tươi hôm nay!</strong>
                <p style="margin:2px 0 0;font-size:13px;color:#B45309">Bếp Trưởng 9MEAL gợi ý các món tương đồng cùng phong vị &amp; mức giá:</p>
              </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:12px">
              <?php foreach ($substituteProducts as $sub): 
                $priceDiff = $sub['GiaBan'] - $product['GiaBan'];
                $diffText = ($priceDiff == 0) ? 'Đồng giá' : (($priceDiff > 0 ? '+' : '') . number_format($priceDiff) . 'đ');
              ?>
                <div style="background:#fff;border:1px solid #FDE68A;border-radius:12px;padding:12px;display:flex;align-items:center;gap:12px;box-shadow:0 1px 3px rgba(0,0,0,0.05)">
                  <img src="<?= e(productImage($sub['HinhAnh'])) ?>" alt="" style="width:54px;height:54px;border-radius:8px;object-fit:cover" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
                  <div style="flex:1">
                    <a href="details.php?id=<?= urlencode($sub['MaSP']) ?>" style="font-weight:800;font-size:13px;color:#0F172A;text-decoration:none;display:block">
                      <?= e($sub['TenSP']) ?>
                    </a>
                    <div style="font-size:12px;color:#64748B;margin-top:2px">
                      <strong style="color:var(--c-raspberry-cta, #E30B5C)"><?= formatMoney($sub['GiaBan']) ?></strong>
                      <span style="background:#EFF6FF;color:#2563EB;padding:2px 6px;border-radius:4px;font-size:10.5px;margin-left:4px"><?= $diffText ?></span>
                    </div>
                  </div>
                  <a href="details.php?id=<?= urlencode($sub['MaSP']) ?>" class="btn btn-sm btn-outline" style="min-height:38px;padding:4px 10px;font-size:11.5px;white-space:nowrap;color:#D97706;border-color:#F59E0B;display:inline-flex;align-items:center">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right:4px"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                    <span>Đổi Sang</span>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php else:
          $maxOrderQty = max(1, min(50, (int)($product['TonKho'] ?? 50)));
        ?>
          <!-- FORM THÊM GIỎ HÀNG AJAX CHÍNH -->
          <form id="detailAddToCartForm" onsubmit="return handleDetailAddToCart(event)">
            <input type="hidden" name="id" value="<?= e($product['MaSP']) ?>">
            <input type="hidden" name="khau_phan" id="selectedPortionInput" value="1 Người">

            <!-- DESIGNBOOKMARK NUMBER STEPPER (#db-number-stepper) -->
            <div class="db-stp" id="detailQtyStepper" data-number-stepper data-min="1" data-max="<?= $maxOrderQty ?>" data-initial="1" tabindex="0" role="group" aria-label="Chọn số lượng phần">
              <input type="hidden" id="detailQty" name="qty" value="1">
              <div class="db-stp-txt">
                <b>Số lượng phần</b>
                <span>Tối đa <?= $maxOrderQty ?> phần sẵn kho</span>
              </div>
              <div class="db-stp-ctl">
                <button type="button" class="db-stp-btn is-minus off" aria-label="Giảm 1 phần">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 12h12"/></svg>
                </button>
                <div class="db-stp-num" aria-live="polite">
                  <span class="db-stp-na">1</span>
                  <span class="db-stp-nb"></span>
                </div>
                <button type="button" class="db-stp-btn is-plus" aria-label="Tăng 1 phần">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 12h12M12 6v12"/></svg>
                </button>
              </div>
            </div>

            <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
              <button type="submit" class="btn btn-primary" id="btnDetailSubmit" style="flex:1;min-width:200px;min-height:48px;display:inline-flex;align-items:center;justify-content:center;gap:8px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <span>Thêm Vào Giỏ Hàng</span>
              </button>

              <a href="fridge.php" class="btn btn-accent" style="min-height:48px;display:inline-flex;align-items:center;gap:6px;padding:10px 18px">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                <span>Tủ Lạnh Thông Minh</span>
              </a>
            </div>
          </form>
        <?php endif; ?>

        <div style="margin-top:20px;font-size:13px;color:var(--text-muted);display:flex;gap:16px;flex-wrap:wrap">
          <span style="display:inline-flex;align-items:center;gap:4px">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            <span>Tồn kho: <strong><?= $product['TonKho'] ?> sản phẩm</strong></span>
          </span>
          <span>Tiêu chuẩn tươi sạch &amp; ISO 22000</span>
        </div>
      </div>
    </div>

    <!-- ============================================================= -->
    <!-- MỤC 3: BẢNG CHECKBOX MUA KÈM NGUYÊN LIỆU & GIA VỊ ƯU ĐÃI (ADD-ON PACK -20%) -->
    <!-- ============================================================= -->
    <?php if ($product['LoaiSP'] === 'set_mon' && (!empty($setIngredients) || !empty($pantryMicroPacks))): ?>
      <div style="background:#FFFFFF;border:1.5px solid rgba(136,7,55,0.18);border-radius:18px;padding:28px;margin-bottom:32px;box-shadow:0 4px 16px rgba(45,2,18,0.05)">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px">
          <div>
            <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;background:#FAF0F4;color:#880737;border-radius:9999px;font-size:12px;font-weight:800;border:1px solid rgba(136,7,55,0.2);margin-bottom:6px">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="m3 9 18 0"/><path d="M9 21V9"/></svg>
              <span>ƯU ĐÃI KÈM THEO SET MÂM CƠM</span>
            </span>
            <h3 style="font-size:20px;font-weight:900;color:#2D0212;margin:0">
              Mua Thêm Nguyên Liệu &amp; Gói Gia Vị Tiện Lợi (Giảm -20% Add-on)
            </h3>
            <p style="font-size:13.5px;color:#64748B;margin:4px 0 0">
              Thích ăn nhiều đạm hoặc cần thêm gói gia vị sơ chế sẵn? Tick chọn ngay để hưởng mức giá giảm độc quyền:
            </p>
          </div>
          <div style="text-align:right">
            <span style="font-size:12px;color:#64748B;display:block">Tổng tiền Set + Món mua kèm:</span>
            <strong style="font-size:22px;color:var(--c-raspberry-cta, #E30B5C)" id="bundleLiveTotal"><?= formatMoney($product['GiaBan']) ?></strong>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:12px;margin-bottom:20px">
          <!-- 1. CÁC NGUYÊN LIỆU CHÍNH TRONG SET -->
          <?php foreach ($setIngredients as $ing): 
            $discPrice = round(($ing['GiaBan'] * 0.8) / 1000) * 1000;
          ?>
            <label style="display:flex;align-items:center;gap:12px;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:12px;padding:12px;cursor:pointer;transition:transform 0.15s ease, border-color 0.15s ease, background-color 0.15s ease" class="addon-checkbox-card">
              <input type="checkbox" class="addon-check-input" value="<?= e($ing['MaSP']) ?>" data-orig-price="<?= (float)$ing['GiaBan'] ?>" data-disc-price="<?= (float)$discPrice ?>" onchange="recalculateBundleTotal()" style="width:20px;height:20px;accent-color:#880737;cursor:pointer">
              <img src="<?= e(productImage($ing['HinhAnh'])) ?>" alt="" style="width:48px;height:48px;border-radius:8px;object-fit:cover" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
              <div style="flex:1">
                <strong style="font-size:13px;color:#0F172A;display:block"><?= e($ing['TenSP']) ?></strong>
                <div style="font-size:12px;margin-top:2px">
                  <span style="color:#880737;font-weight:800">+<?= formatMoney($discPrice) ?></span>
                  <del style="color:#64748B;margin-left:4px"><?= formatMoney($ing['GiaBan']) ?></del>
                  <span style="background:#FFF0F5;color:#7A4B5C;padding:1px 5px;border-radius:4px;font-size:10px;font-weight:800;margin-left:4px">-20%</span>
                </div>
              </div>
            </label>
          <?php endforeach; ?>

          <!-- 2. CÁC GÓI GIA VỊ NHỎ TIỆN LỢI -->
          <?php foreach ($pantryMicroPacks as $gp): 
            $discGvPrice = round(($gp['GiaBan'] * 0.8) / 1000) * 1000;
          ?>
            <label style="display:flex;align-items:center;gap:12px;background:#FEFCE8;border:1.5px solid #FEF08A;border-radius:12px;padding:12px;cursor:pointer;transition:transform 0.15s ease, border-color 0.15s ease, background-color 0.15s ease" class="addon-checkbox-card">
              <input type="checkbox" class="addon-check-input" value="<?= e($gp['MaSP']) ?>" data-orig-price="<?= (float)$gp['GiaBan'] ?>" data-disc-price="<?= (float)$discGvPrice ?>" onchange="recalculateBundleTotal()" style="width:20px;height:20px;accent-color:#D97706;cursor:pointer">
              <img src="<?= e(productImage($gp['HinhAnh'])) ?>" alt="" style="width:48px;height:48px;border-radius:8px;object-fit:cover" onerror="this.onerror=null;this.src='images/gv_hanhtoi_bocvo.jpg';">
              <div style="flex:1">
                <strong style="font-size:13px;color:#854D0E;display:block"><?= e($gp['TenSP']) ?></strong>
                <div style="font-size:12px;margin-top:2px">
                  <span style="color:#D97706;font-weight:800">+<?= formatMoney($discGvPrice) ?></span>
                  <del style="color:#A1A1AA;margin-left:4px"><?= formatMoney($gp['GiaBan']) ?></del>
                  <span style="background:#FEF3C7;color:#92400E;padding:1px 5px;border-radius:4px;font-size:10px;font-weight:800;margin-left:4px">-20%</span>
                </div>
              </div>
            </label>
          <?php endforeach; ?>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;border-top:1px dashed #CBD5E1;padding-top:16px">
          <span style="font-size:13.5px;color:#64748B" id="bundleSelectedCountText">
            Đã chọn: <strong>0 món mua kèm</strong>
          </span>
          <button type="button" class="btn btn-primary" onclick="submitBundleToCart(this)" style="min-height:48px;padding:10px 16px;font-size:13.5px;display:inline-flex;align-items:center;justify-content:center;gap:8px;max-width:100%;box-sizing:border-box;white-space:normal;text-align:center">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            <span>Thêm Set &amp; Toàn Bộ Món Mua Kèm Vào Giỏ Hàng</span>
          </button>
        </div>
      </div>
    <?php endif; ?>

    <!-- ============================================================= -->
    <!-- MỤC 3: LIÊN KẾT 2 CHIỀU: NGUYÊN LIỆU NÀY CÓ TRONG CÁC SET NÀO -->
    <!-- ============================================================= -->
    <?php if (!empty($linkedSets)): ?>
      <div style="background:#FAF0F4;border:1.5px solid rgba(136,7,55,0.18);border-radius:18px;padding:26px;margin-bottom:32px">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px">
          <div>
            <span style="font-size:12px;font-weight:800;color:#880737;text-transform:uppercase;letter-spacing:0.5px;display:inline-flex;align-items:center;gap:4px">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
              <span>GỢI Ý MÂM CƠM TỪ NGUYÊN LIỆU NÀY</span>
            </span>
            <h3 style="font-size:19px;font-weight:900;color:#2D0212;margin:4px 0 0">
              Món Lẻ Này Có Trong Các Set Nấu Nhanh 9 Phút Sau:
            </h3>
          </div>
          <span style="font-size:13px;color:#880737;font-weight:600">Có sẵn sốt ướp &amp; công thức trọn gói</span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:14px">
          <?php foreach ($linkedSets as $ls): ?>
            <div style="background:#FFFFFF;border:1px solid rgba(136,7,55,0.16);border-radius:14px;padding:14px;display:flex;align-items:center;gap:12px;box-shadow:0 2px 6px rgba(45,2,18,0.05)">
              <img src="<?= e(productImage($ls['HinhAnh'])) ?>" alt="" style="width:60px;height:60px;border-radius:10px;object-fit:cover" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
              <div style="flex:1">
                <a href="details.php?id=<?= urlencode($ls['MaSP']) ?>" style="font-weight:800;font-size:13.5px;color:#2D0212;text-decoration:none;display:block">
                  <?= e($ls['TenSP']) ?>
                </a>
                <div style="font-size:12.5px;color:#64748B;margin-top:2px;display:flex;align-items:center;gap:4px">
                  <strong style="color:var(--c-raspberry-cta, #E30B5C)"><?= formatMoney($ls['GiaBan']) ?></strong> • 
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  <span><?= $ls['ThoiGianNau'] ?> phút</span>
                </div>
              </div>
              <div style="display:flex;flex-direction:column;gap:6px">
                <a href="details.php?id=<?= urlencode($ls['MaSP']) ?>" class="btn btn-sm btn-outline" style="min-height:36px;padding:4px 10px;font-size:11.5px;white-space:nowrap">
                  Xem Set
                </a>
                <button type="button" class="btn btn-sm btn-primary" onclick="quickAddToCart(<?= e(json_encode((string)$ls['MaSP'], JSON_UNESCAPED_UNICODE)) ?>, <?= e(json_encode((string)$ls['TenSP'], JSON_UNESCAPED_UNICODE)) ?>, this)" style="min-height:36px;padding:4px 10px;font-size:11.5px;white-space:nowrap;display:inline-flex;align-items:center;gap:4px">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                  <span>Mua</span>
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- ============================================================= -->
    <!-- MỤC 5: THUẬT TOÁN PHỐI VỊ MÂM CƠM HỢP GU (CULINARY PAIRING ENGINE) -->
    <!-- ============================================================= -->
    <?php if ($pairedDish): 
      $comboPairPrice = round(($product['GiaBan'] + $pairedDish['GiaBan']) * 0.9 / 1000) * 1000;
      $origPairPrice = $product['GiaBan'] + $pairedDish['GiaBan'];
    ?>
      <div style="background:#FFF7ED;border:1.5px solid #FFEDD5;border-radius:18px;padding:26px;margin-bottom:36px;box-shadow:0 3px 12px rgba(234,88,12,0.06)">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:14px">
          <div style="display:flex;align-items:center;gap:10px">
            <div style="width:40px;height:40px;border-radius:10px;background:#FFEDD5;color:#C2410C;display:flex;align-items:center;justify-content:center;flex-shrink:0">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
            </div>
            <div>
              <span style="display:inline-block;padding:3px 10px;background:#FFEDD5;color:#C2410C;border-radius:9999px;font-size:11.5px;font-weight:800">
                THUẬT TOÁN PHỐI VỊ BẾP TRƯỞNG 9MEAL
              </span>
              <h3 style="font-size:19px;font-weight:900;color:#9A3412;margin:2px 0 0">
                Cặp Món Ăn Kèm Hoàn Hảo Cho Bữa Cơm Tròn Vị (-10% Combo)
              </h3>
            </div>
          </div>
          <div style="background:#FFEDD5;color:#9A3412;padding:6px 14px;border-radius:10px;font-size:13px;font-weight:800">
            Tiết kiệm: -<?= formatMoney($origPairPrice - $comboPairPrice) ?>
          </div>
        </div>

        <!-- DÒNG LÝ GIẢI PHONG VỊ (FLAVOR RATIONALE) -->
        <div style="background:#fff;border-left:4px solid #EA580C;padding:12px 16px;border-radius:0 10px 10px 0;font-size:13.5px;color:#7C2D12;line-height:1.6;margin-bottom:16px">
          <?= $pairingRationale ?>
        </div>

        <div style="display:grid;grid-template-columns:1fr auto 1fr auto;gap:16px;align-items:center;background:#fff;border:1px solid #FED7AA;border-radius:14px;padding:18px" class="pair-combo-row">
          <!-- MÓN 1 (HIỆN TẠI) -->
          <div style="display:flex;align-items:center;gap:12px">
            <img src="<?= e(productImage($product['HinhAnh'])) ?>" alt="" style="width:58px;height:58px;border-radius:10px;object-fit:cover" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
            <div>
              <strong style="font-size:13.5px;color:#0F172A;display:block"><?= e($product['TenSP']) ?></strong>
              <small style="color:#64748B"><?= formatMoney($product['GiaBan']) ?></small>
            </div>
          </div>

          <span style="font-size:22px;color:#EA580C;font-weight:900">+</span>

          <!-- MÓN 2 (BẮT CẶP HỢP GU) -->
          <div style="display:flex;align-items:center;gap:12px">
            <img src="<?= e(productImage($pairedDish['HinhAnh'])) ?>" alt="" style="width:58px;height:58px;border-radius:10px;object-fit:cover" onerror="this.onerror=null;this.src='images/hero_9meal9life.jpg';">
            <div>
              <a href="details.php?id=<?= urlencode($pairedDish['MaSP']) ?>" style="font-size:13.5px;color:#9A3412;font-weight:800;text-decoration:none;display:block">
                <?= e($pairedDish['TenSP']) ?>
              </a>
              <small style="color:#64748B"><?= formatMoney($pairedDish['GiaBan']) ?></small>
            </div>
          </div>

          <!-- NÚT MUA CẢ CẶP -->
          <div>
            <button type="button" class="btn btn-accent" onclick="addPairToCart('<?= e($product['MaSP']) ?>', '<?= e($pairedDish['MaSP']) ?>', this)" style="min-height:48px;padding:10px 20px;font-size:13.5px;white-space:nowrap;display:inline-flex;align-items:center;gap:6px">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
              <span>Thêm Cả Cặp Món Này (<?= formatMoney($comboPairPrice) ?>)</span>
            </button>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- TABS HƯỚNG DẪN NẤU 3 BƯỚC & NGUYÊN LIỆU ĐÍNH KÈM -->
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:30px;margin-bottom:40px;box-shadow:var(--shadow-sm)">
      <h3 style="font-size:20px;font-weight:800;color:var(--primary-dark);margin-bottom:16px;display:flex;align-items:center;gap:8px">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10"/><path d="M6 10h10"/></svg>
        <span>Hướng Dẫn Chế Biến 3 Bước Nhanh Chuẩn Vị (5p Chuẩn Bị • 9p Bật Bếp)</span>
      </h3>

      <div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:30px;align-items:start" class="recipe-layout">
        <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:24px">
          <div style="white-space:pre-line;line-height:1.85;font-size:15px;color:#334155">
            <?= e(formatRecipeSteps($product['HuongDanNau'] ?? '')) ?>
          </div>
        </div>

        <div style="border:1.5px dashed rgba(136,7,55,0.35);border-radius:12px;padding:22px;background:#FAF0F4">
          <h4 style="font-size:15px;font-weight:800;color:var(--primary-dark);margin-bottom:10px;display:flex;align-items:center;gap:6px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
            <span>Thành Phần Trong Túi Sơ Chế:</span>
          </h4>
          <p style="font-size:13.5px;color:#334155;margin-bottom:12px;line-height:1.6">
            <?= e($product['ThanhPhan']) ?>
          </p>
          <div style="border-top:1px solid rgba(136,7,55,0.2);padding-top:10px;font-size:13px;color:var(--primary-dark);font-weight:700;display:flex;align-items:center;gap:6px">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v6"/><path d="m4.93 10.93 4.24 4.24"/><path d="M2 18h20"/><path d="M20 18v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2"/></svg>
            <span>Gói sốt đi kèm: <?= e(!empty($product['GoiSot']) ? $product['GoiSot'] : 'Sốt gia vị chuẩn Bếp Trưởng 9MEAL') ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- GỢI Ý MÓN ĂN KÈM HỢP VỊ KHÁC -->
    <div style="margin-bottom:50px">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px">
        <div>
          <h3 style="font-size:22px;font-weight:900;color:#0F172A;margin:0">Món Ăn Kèm Nấu Nhanh 9 Phút</h3>
          <p style="color:var(--text-muted);font-size:14px;margin:4px 0 0">Kết hợp cùng thực đơn để hoàn thiện bữa cơm đủ chất cho cả nhà.</p>
        </div>
        <a href="products.php" style="color:var(--primary);font-weight:700;font-size:14px;min-height:44px;display:inline-flex;align-items:center">Xem toàn bộ ➔</a>
      </div>

      <div class="products-grid">
        <?php foreach ($companionProducts as $cp): ?>
          <?php $cpFav = isWishlisted($cp['MaSP']); ?>
          <div class="product-bento-card" onclick="if(!event.target.closest('button, a') && !event.ctrlKey && !event.metaKey && !event.shiftKey) window.location.href='details.php?id=<?= urlencode($cp['MaSP']) ?>'" style="cursor:pointer">
            <div class="product-thumb-wrap">
              <a href="details.php?id=<?= urlencode($cp['MaSP']) ?>" style="display:block;width:100%;height:100%">
                <img src="<?= e(productImage($cp['HinhAnh'])) ?>" alt="<?= e($cp['TenSP']) ?>" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
              </a>
              <span class="product-frosted-badge"><?= e($cp['TenDM']) ?></span>
              <button type="button" class="btn-wishlist-toggle <?= $cpFav ? 'active' : '' ?>" onclick="event.stopPropagation(); toggleWishlist('<?= e($cp['MaSP']) ?>', this)" title="Lưu yêu thích" aria-label="Yêu thích" style="position:absolute;top:10px;right:10px;z-index:2;background:rgba(255,255,255,0.92);backdrop-filter:blur(6px);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:none;box-shadow:0 2px 6px rgba(0,0,0,0.08);cursor:pointer">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="<?= $cpFav ? '#E30B5C' : 'none' ?>" stroke="<?= $cpFav ? '#E30B5C' : '#64748B' ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
              </button>
            </div>
            <div class="product-body-content">
              <a href="details.php?id=<?= urlencode($cp['MaSP']) ?>" class="product-title"><?= e($cp['TenSP']) ?></a>
              <div class="product-footer-row" style="margin-top:auto">
                <span class="product-price-val"><?= formatMoney($cp['GiaBan']) ?></span>
                <button type="button" class="btn-quick-add" onclick="event.stopPropagation(); quickAddToCart(<?= e(json_encode((string)$cp['MaSP'], JSON_UNESCAPED_UNICODE)) ?>, <?= e(json_encode((string)$cp['TenSP'], JSON_UNESCAPED_UNICODE)) ?>, this)" style="position:relative;z-index:2">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <span>Thêm</span>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ĐÁNH GIÁ & FEEDBACK (UC15: DANHGIA) -->
    <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:32px">
      <h3 style="font-size:22px;font-weight:900;color:#0F172A;margin-bottom:20px;display:flex;align-items:center;gap:8px">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="#F59E0B" stroke="#F59E0B" stroke-width="1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        <span>Đánh Giá Từ Khách Hàng (<?= count($reviews) ?> nhận xét)</span>
      </h3>

      <?php if (!empty($reviewMsg)): ?>
        <div style="padding:12px 18px;border-radius:8px;background:#FFF0F5;color:#7A4B5C;font-weight:700;margin-bottom:20px">
          <?= e($reviewMsg) ?>
        </div>
      <?php endif; ?>

      <!-- FORM GỬI ĐÁNH GIÁ -->
      <form method="POST" action="details.php?id=<?= urlencode($id) ?>" style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:20px;margin-bottom:30px">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="add_review">
        
        <h4 style="font-size:15px;font-weight:800;color:var(--primary-dark);margin-bottom:12px">Viết đánh giá của bạn</h4>
        
        <div class="review-meta-grid">
          <div>
            <label style="font-size:12.5px;font-weight:700;display:block;margin-bottom:6px;color:#2D0212">Họ và tên *</label>
            <input type="text" name="ten_nguoi" value="<?= e($currentUser['name'] ?? '') ?>" placeholder="Nhập tên của bạn" required style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:12px;font-size:14px;min-height:48px;box-sizing:border-box;background:#FFFFFF">
          </div>
          <div>
            <div class="db-star-rate" data-star-rating data-initial="5">
              <input type="hidden" name="so_sao" value="5">
              <p class="db-star-q">Món ăn này có hợp vị bạn không?</p>
              <div class="db-stars" role="radiogroup" aria-label="Đánh giá số sao">
                <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="1 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
                <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="2 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
                <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="3 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
                <button type="button" class="db-star-btn" role="radio" aria-checked="false" aria-label="4 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
                <button type="button" class="db-star-btn" role="radio" aria-checked="true" aria-label="5 sao"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.2l2.6 5.5 6 .8-4.4 4.1 1.1 5.9L12 16.6l-5.3 2.9 1.1-5.9-4.4-4.1 6-.8z"/></svg></button>
              </div>
              <div class="db-star-word">
                <span class="db-star-col">
                  <b>Chạm để chấm sao</b>
                  <b>Rất tệ (1 sao)</b>
                  <b>Tạm được (2 sao)</b>
                  <b>Bình thường (3 sao)</b>
                  <b>Hài lòng (4 sao)</b>
                  <b>Xuất sắc chuẩn 9 phút! (5 sao)</b>
                </span>
              </div>
            </div>
          </div>
        </div>

        <div>
          <label for="detailsReviewText" style="font-size:12.5px;font-weight:700;display:block;margin-bottom:6px;color:#2D0212">Nội dung nhận xét * <span style="font-weight:500;color:#7A4B5C">(tối đa 200 ký tự)</span></label>
          <div class="ll-stage" data-letter-limit="200" data-letter-near="25">
            <div class="ll-card">
              <div class="ll-area">
                <textarea id="detailsReviewText" name="binh_luan" rows="3" class="ll-ta" aria-describedby="llCountDetails" spellcheck="false" autocomplete="off" placeholder="Chia sẻ cảm nhận về độ tươi của nguyên liệu, hương vị sốt tẩm ướp và thời gian nấu 9 phút..." required></textarea>
                <div class="ll-mirror" aria-hidden="true"></div>
              </div>
              <div class="ll-foot">
                <svg class="ll-meter" viewBox="0 0 24 24" aria-hidden="true"><circle class="ll-track" cx="12" cy="12" r="9"/><circle class="ll-fill" cx="12" cy="12" r="9" pathLength="1"/></svg>
                <span class="ll-count" id="llCountDetails" aria-live="polite">200</span>
                <span class="ll-hint">ký tự còn lại</span>
                <button type="submit" class="btn btn-primary ll-post">Gửi Đánh Giá Ngay</button>
              </div>
            </div>
            <div class="ll-pile" aria-hidden="true"></div>
          </div>
        </div>
      </form>

      <!-- DANH SÁCH REVIEW CŨ -->
      <div style="display:flex;flex-direction:column;gap:14px">
        <?php if (empty($reviews)): ?>
          <p style="color:var(--text-muted);font-size:14px;font-style:italic">Chưa có đánh giá nào cho sản phẩm này. Hãy là người đầu tiên trải nghiệm và để lại nhận xét nhé!</p>
        <?php else: ?>
          <?php foreach ($reviews as $rv): ?>
            <div style="border-bottom:1px solid #E2E8F0;padding-bottom:14px">
              <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px">
                <strong style="font-size:14px;color:#0F172A"><?= e($rv['TenNguoiDanhGia']) ?></strong>
                <span style="color:#F59E0B"><?= str_repeat('⭐', (int)$rv['SoSao']) ?></span>
              </div>
              <p style="font-size:13.5px;color:#475569"><?= e($rv['BinhLuan']) ?></p>
              <small style="color:#64748B;font-size:12px"><?= date('d/m/Y H:i', strtotime($rv['NgayDanhGia'])) ?></small>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <style>
  @media (max-width: 860px) {
    .detail-grid, .recipe-layout, .pair-combo-row {
      grid-template-columns: 1fr !important;
      text-align: left;
    }
  }
  .addon-checkbox-card:hover {
    border-color: var(--primary) !important;
    background: #FAF0F4 !important;
  }
  </style>

  <script>
  const BASE_PRICE = <?= (float)$product['GiaBan'] ?>;
  let currentPortionMultiplier = 1.0;
  let currentQty = 1;

  function selectPortion(portionName, multiplier, btn) {
    document.querySelectorAll('.portion-pill').forEach(function (p) {
      p.classList.remove('active');
      p.style.borderColor = '#CBD5E1';
      p.style.background = '#FFFFFF';
      p.style.color = '#0F172A';
    });

    btn.classList.add('active');
    btn.style.borderColor = 'var(--primary)';
    btn.style.background = 'var(--primary-soft)';
    btn.style.color = 'var(--primary-dark)';

    document.getElementById('selectedPortionInput').value = portionName;
    currentPortionMultiplier = multiplier;

    recalculateBundleTotal();
  }

  function adjustQty(delta) {
    const stepper = document.getElementById('detailQtyStepper');
    if (stepper && typeof stepper._dbStepperChange === 'function') {
      stepper._dbStepperChange(delta);
      return;
    }
    const input = document.getElementById('detailQty');
    if (!input) return;
    let val = parseInt(input.value, 10) + delta;
    if (val < 1) val = 1;
    if (val > 50) val = 50;
    input.value = val;
    currentQty = val;
    recalculateBundleTotal();
  }

  document.addEventListener('DOMContentLoaded', function () {
    const qtyInput = document.getElementById('detailQty');
    if (qtyInput) {
      qtyInput.addEventListener('change', function () {
        currentQty = Math.max(1, parseInt(qtyInput.value, 10) || 1);
        recalculateBundleTotal();
      });
    }
  });

  // TÍNH TOÁN GIÁ TIỀN REALTIME (OPTIMISTIC UI - 0.01S)
  function recalculateBundleTotal() {
    playAudioClick();
    const portionPrice = Math.round((BASE_PRICE * currentPortionMultiplier) / 1000) * 1000;
    const baseTotal = portionPrice * currentQty;

    let addonTotal = 0;
    let totalSavings = 0;
    let selectedAddonCount = 0;

    document.querySelectorAll('.addon-check-input:checked').forEach(chk => {
      const disc = parseFloat(chk.dataset.discPrice || 0);
      const orig = parseFloat(chk.dataset.origPrice || 0);
      addonTotal += disc;
      totalSavings += (orig - disc);
      selectedAddonCount++;
    });

    const grandTotal = baseTotal + addonTotal;

    const displayEl = document.getElementById('displayPrice');
    if (displayEl) {
      displayEl.textContent = new Intl.NumberFormat('vi-VN').format(grandTotal) + 'đ';
    }

    const stickyDisplayEl = document.getElementById('stickyDisplayPrice');
    if (stickyDisplayEl) {
      stickyDisplayEl.textContent = new Intl.NumberFormat('vi-VN').format(grandTotal) + 'đ';
    }

    const liveTotalEl = document.getElementById('bundleLiveTotal');
    if (liveTotalEl) {
      liveTotalEl.textContent = new Intl.NumberFormat('vi-VN').format(grandTotal) + 'đ';
    }

    const countTextEl = document.getElementById('bundleSelectedCountText');
    if (countTextEl) {
      countTextEl.innerHTML = `Đã chọn: <strong>${selectedAddonCount} món mua kèm</strong> ${totalSavings > 0 ? `(Tiết kiệm: <span style="color:#DC2626;font-weight:800">-${new Intl.NumberFormat('vi-VN').format(totalSavings)}đ</span>)` : ''}`;
    }

    const badgeEl = document.getElementById('bundleSavingsBadge');
    if (badgeEl) {
      if (totalSavings > 0) {
        badgeEl.textContent = 'Tiết kiệm -' + new Intl.NumberFormat('vi-VN').format(totalSavings) + 'đ';
        badgeEl.style.display = 'inline-block';
      } else {
        badgeEl.style.display = 'none';
      }
    }
  }

  // GỬI BUNDLE LÊN GIỎ HÀNG QUA AJAX (MỤC 3 — HỖ TRỢ KHÁCH VÃNG LAI & THÀNH VIÊN)
  function submitBundleToCart(btn) {
    if (!window.IS_LOGGED_IN) {
      if (typeof window.openAuthPromptModal === 'function') {
        window.openAuthPromptModal('thêm set & món mua kèm vào giỏ hàng');
      } else {
        window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
      }
      return false;
    }
    playAudioPop();
    const oldHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span style="font-size:12px;font-weight:700">Đang thêm...</span>';

    const portion = document.getElementById('selectedPortionInput')?.value || '1 Người';
    const qty = document.getElementById('detailQty')?.value || 1;
    
    const checkedAddons = [];
    document.querySelectorAll('.addon-check-input:checked').forEach(c => checkedAddons.push(c.value));

    const params = new URLSearchParams();
    params.set('main_id', '<?= e($product['MaSP']) ?>');
    params.set('qty', qty);
    params.set('portion', portion);
    params.set('addon_ids', checkedAddons.join(','));

    fetch('cart.php?action=add_bundle', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: params
    })
    .then(r => r.json())
    .then(data => {
      btn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-1px;margin-right:3px"><polyline points="20 6 9 17 4 12"/></svg><span style="font-size:12px;font-weight:700">Đã Thêm</span>';
      if (data.cartCount !== undefined && typeof window.syncCartBadges === 'function') {
        window.syncCartBadges(data.cartCount);
      } else if (data.cartCount !== undefined) {
        const badge = document.getElementById('headerCartCount');
        if (badge) badge.textContent = data.cartCount;
      }
      showAddToCartToast('Set & ' + checkedAddons.length + ' món mua kèm ưu đãi (-20%)', data.cartCount);
      setTimeout(() => {
        btn.innerHTML = oldHtml;
        btn.disabled = false;
      }, 2000);
    })
    .catch(() => {
      btn.innerHTML = oldHtml;
      btn.disabled = false;
      alert('Không thể kết nối máy chủ');
    });
  }

  // GỬI CẶP MÓN PHỐI VỊ MÂM CƠM QUA AJAX (MỤC 5)
  function addPairToCart(id1, id2, btn) {
    if (!window.IS_LOGGED_IN) {
      if (typeof window.openAuthPromptModal === 'function') {
        window.openAuthPromptModal('thêm cặp món phối vị vào giỏ hàng');
      } else {
        window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
      }
      return false;
    }
    playAudioPop();
    const oldHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span style="font-size:12px;font-weight:700">Đang thêm...</span>';

    const params = new URLSearchParams();
    params.set('id1', id1);
    params.set('id2', id2);

    fetch('cart.php?action=add_pair', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: params
    })
    .then(r => r.json())
    .then(data => {
      btn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-1px;margin-right:3px"><polyline points="20 6 9 17 4 12"/></svg><span style="font-size:12px;font-weight:700">Đã Thêm Cặp Món</span>';
      if (data.cartCount !== undefined && typeof window.syncCartBadges === 'function') {
        window.syncCartBadges(data.cartCount);
      } else if (data.cartCount !== undefined) {
        const badge = document.getElementById('headerCartCount');
        if (badge) badge.textContent = data.cartCount;
      }
      showAddToCartToast('Cặp Món Phối Vị Mâm Cơm (-10%)', data.cartCount);
      setTimeout(() => {
        btn.innerHTML = oldHtml;
        btn.disabled = false;
      }, 2000);
    })
    .catch(() => {
      btn.innerHTML = oldHtml;
      btn.disabled = false;
      alert('Không thể kết nối máy chủ');
    });
  }

  function handleDetailAddToCart(e) {
    e.preventDefault();
    if (!window.IS_LOGGED_IN) {
      if (typeof window.openAuthPromptModal === 'function') {
        window.openAuthPromptModal('thêm món ăn vào giỏ hàng');
      } else {
        window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
      }
      return false;
    }
    playAudioPop();
    const btn = document.getElementById('btnDetailSubmit');
    const oldText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span style="font-size:12px;font-weight:700">Đang thêm...</span>';

    const form = document.getElementById('detailAddToCartForm');
    const formData = new FormData(form);

    fetch('cart.php?action=add', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: formData
    })
    .then(r => r.json())
    .then(data => {
      btn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-1px;margin-right:3px"><polyline points="20 6 9 17 4 12"/></svg><span style="font-size:12px;font-weight:700">Đã Thêm</span>';
      if (data.cartCount !== undefined && typeof window.syncCartBadges === 'function') {
        window.syncCartBadges(data.cartCount);
      } else if (data.cartCount !== undefined) {
        const badge = document.getElementById('headerCartCount');
        if (badge) badge.textContent = data.cartCount;
      }
      showAddToCartToast(<?= json_encode((string)$product['TenSP'], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>, data.cartCount);
      setTimeout(() => {
        btn.innerHTML = oldText;
        btn.disabled = false;
      }, 1500);
    })
    .catch(() => {
      btn.innerHTML = oldText;
      btn.disabled = false;
      alert('Lỗi thêm giỏ hàng');
    });
    return false;
  }

  function changeDetailThumb(src, thumbEl) {
    playAudioClick();
    if (thumbEl) {
      document.querySelectorAll('#detailThumbStrip .detail-thumb-item').forEach(function (img) {
        img.style.border = '1px solid #CBD5E1';
        img.classList.remove('is-active');
      });
      thumbEl.style.border = '2px solid var(--primary)';
      thumbEl.classList.add('is-active');
    }
    const mainImg = document.getElementById('mainDetailImg');
    if (!mainImg || mainImg.src === src) return;
    // CROSSFADE ẢNH GALLERY CHI TIẾT SẢN PHẨM (160MS)
    mainImg.style.transition = 'opacity 160ms cubic-bezier(0.2, 0, 0, 1)';
    mainImg.style.opacity = '0.35';
    setTimeout(() => {
      const revealMain = () => { mainImg.style.opacity = '1'; };
      mainImg.onload = revealMain;
      mainImg.onerror = revealMain;
      mainImg.src = src;
      if (mainImg.complete && mainImg.naturalWidth > 0) {
        revealMain();
      }
    }, 60);
  }

  // KÍCH HOẠT THÊM GIỎ HÀNG TỪ STICKY TOP BAR
  function triggerStickyAddToCart(btn) {
    const form = document.getElementById('detailAddToCartForm');
    if (form) {
      if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
      } else {
        form.dispatchEvent(new Event('submit', { cancelable: true }));
      }
    }
  }

  // TỰ ĐỘNG HIỆN/ẨN STICKY TOP BAR NGAY DƯỚI HEADER BẰNG INTERSECTION OBSERVER (ZERO-LAG)
  document.addEventListener('DOMContentLoaded', function() {
    const stickyBar = document.getElementById('stickyDetailBar');
    const targetEl = document.getElementById('detailAddToCartForm') || document.querySelector('.detail-grid');
    if (!stickyBar || !targetEl) return;

    function syncStickyOffset() {
      const headerEl = document.querySelector('.site-header');
      const headerHeight = headerEl ? Math.ceil(headerEl.getBoundingClientRect().height) : 72;
      stickyBar.style.top = headerHeight + 'px';
    }
    syncStickyOffset();
    window.addEventListener('resize', syncStickyOffset, { passive: true });

    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (!entry.isIntersecting && entry.boundingClientRect.top < 0) {
            syncStickyOffset();
            stickyBar.style.transform = 'translateY(0)';
            stickyBar.style.opacity = '1';
            stickyBar.style.pointerEvents = 'auto';
          } else {
            stickyBar.style.transform = 'translateY(-16px)';
            stickyBar.style.opacity = '0';
            stickyBar.style.pointerEvents = 'none';
          }
        });
      }, {
        threshold: 0,
        rootMargin: '-76px 0px 0px 0px'
      });
      observer.observe(targetEl);
    }
  });
  </script>

  <style>
  @media (max-width: 640px) {
    .sticky-meta-hide {
      display: none !important;
    }
    #stickyDetailBar .container {
      padding-left: 12px !important;
      padding-right: 12px !important;
    }
  }
  </style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
