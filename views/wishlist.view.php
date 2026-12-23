<?php
/**
 * @var array $items
 * @var array $wishlistIds
 * @var PDO $pdo
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section" style="padding:40px 0;background:#F8FAFC;min-height:75vh">
  <div class="container">

    <div class="section-title" style="text-align:center;margin-bottom:32px">
      <span style="display:inline-block;padding:6px 16px;background:#FEE2E2;color:#DC2626;border-radius:9999px;font-size:13px;font-weight:700;margin-bottom:10px">
        ❤️ BỘ SƯU TẬP CỦA BẠN
      </span>
      <h1 style="font-size:32px;color:var(--text-title, #2D0212);margin:0 0 10px;font-weight:800">Món Ăn & Nguyên Liệu Yêu Thích</h1>
      <p style="color:#64748B;font-size:15px;max-width:640px;margin:0 auto">
        Lưu lại các món ăn tươi ngon, nguyên liệu và gói sốt bạn quan tâm để dễ dàng đặt lại bất cứ lúc nào.
      </p>
    </div>

    <?php if (empty($items)): ?>
      <div style="background:#fff;border-radius:24px;border:1px solid #E2E8F0;padding:60px 20px;text-align:center;max-width:600px;margin:0 auto;box-shadow:0 4px 16px rgba(0,0,0,0.03)">
        <div style="width:72px;height:72px;margin:0 auto 18px;background:rgba(227,11,92,0.08);color:#E30B5C;border-radius:50%;display:flex;align-items:center;justify-content:center">
          <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
        </div>
        <h2 style="font-size:20px;color:#1E293B;margin:0 0 10px;font-weight:800">Danh sách yêu thích đang trống</h2>
        <p style="color:#64748B;font-size:14.5px;margin:0 0 24px;line-height:1.6">
          Bạn chưa lưu món ăn hay nguyên liệu nào. Hãy bấm vào biểu tượng Trái tim trên các thẻ món ăn để lưu lại nhé!
        </p>
        <a href="products.php" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:12px 28px;background:var(--c-raspberry-cta, #E30B5C);color:#fff;border-radius:9999px;text-decoration:none;font-weight:700;box-shadow:0 4px 14px rgba(227,11,92,0.3)">
          <span>Khám Phá Cửa Hàng Ngay</span> <span>➔</span>
        </a>
      </div>
    <?php else: ?>
      <div id="wishlistItemsGrid" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));gap:24px">
        <?php foreach ($items as $p): ?>
          <?php $rating = $allRatings[$p['MaSP']] ?? ['avg' => 5.0, 'count' => 0]; ?>
          <article class="product-card" id="wishlist-item-<?= e($p['MaSP']) ?>" style="background:#fff;border-radius:20px;border:1px solid #E2E8F0;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.03);position:relative;display:flex;flex-direction:column;justify-content:space-between">
            
            <div>
              <div style="position:relative;aspect-ratio:4/3;overflow:hidden;background:#F1F5F9">
                <a href="details.php?id=<?= e($p['MaSP']) ?>">
                  <img src="<?= e(productImage($p['HinhAnh'])) ?>" alt="<?= e($p['TenSP']) ?>" style="width:100%;height:100%;object-fit:cover" loading="lazy">
                </a>
                
                <!-- BADGE -->
                <span style="position:absolute;top:12px;left:12px;background:var(--primary-dark);color:#fff;font-size:11.5px;font-weight:700;padding:4px 10px;border-radius:9999px">
                  <?= e($p['Badge'] ?? 'Tươi trong ngày') ?>
                </span>

                <!-- HEART BUTTON -->
                <button type="button" class="btn-wishlist-toggle active" data-id="<?= e($p['MaSP']) ?>" onclick="toggleWishlist('<?= e($p['MaSP']) ?>', this)" style="position:absolute;top:10px;right:10px;width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,0.95);border:none;box-shadow:0 2px 8px rgba(0,0,0,0.12);display:flex;align-items:center;justify-content:center;cursor:pointer" title="Bỏ yêu thích">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="#E30B5C" stroke="#E30B5C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </button>
              </div>

              <div style="padding:16px 18px">
                <div style="font-size:12px;color:var(--primary-dark);font-weight:700;margin-bottom:4px;text-transform:uppercase">
                  <?= e($p['TenDM']) ?> · <?= e($p['DonViTinh'] ?? 'Khay/Gói') ?>
                </div>
                <h3 style="font-size:16px;font-weight:800;color:#0F172A;margin:0 0 8px;line-height:1.4">
                  <a href="details.php?id=<?= e($p['MaSP']) ?>" style="color:inherit;text-decoration:none">
                    <?= e($p['TenSP']) ?>
                  </a>
                </h3>

                <?php
                  $pMaDM = (int)($p['MaDM'] ?? 0);
                  $pLoai = (string)($p['LoaiSP'] ?? '');
                  $isGiaViW = ($pMaDM === 8 || $pLoai === 'gia_vi')
                              || ($pLoai !== 'set_mon' && $pMaDM !== 1 && $pMaDM !== 7 && (int)($p['ThoiGianNau'] ?? 0) <= 1);
                ?>
                <div style="display:flex;align-items:center;gap:6px;font-size:12.5px;margin-bottom:12px">
                  <span style="color:var(--c-gold-star,#FFB800);display:inline-flex;align-items:center;gap:3px">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="#F59E0B" stroke="#F59E0B" stroke-width="1"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <strong style="color:var(--text-body,#2B2622)"><?= $rating['avg'] ?></strong>
                  </span>
                  <span style="color:#64748B">(<?= $rating['count'] ?> đánh giá)</span>
                  <?php if (!$isGiaViW && !empty($p['ThoiGianNau']) && $p['ThoiGianNau'] > 1): ?>
                    <span style="color:#CBD5E1">•</span>
                    <span style="color:#64748B;display:inline-flex;align-items:center;gap:3px">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      <span><?= (int)$p['ThoiGianNau'] ?>' nấu</span>
                    </span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <div style="padding:0 18px 18px;display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap">
              <div>
                <span style="font-size:18px;font-weight:800;color:var(--primary-dark)"><?= formatMoney($p['GiaBan']) ?></span>
                <?php if ($p['GiaGoc'] > $p['GiaBan']): ?>
                  <span style="font-size:12px;color:#64748B;text-decoration:line-through;margin-left:4px"><?= formatMoney($p['GiaGoc']) ?></span>
                <?php endif; ?>
              </div>

              <div style="display:flex;align-items:center;gap:6px">
                <a href="details.php?id=<?= e($p['MaSP']) ?>" class="btn-view-detail" title="Xem chi tiết món">
                  <span>Xem chi tiết</span>
                </a>
                <button type="button" class="btn btn-sm btn-primary add-to-cart-ajax" 
                        data-id="<?= e($p['MaSP']) ?>" 
                        data-name="<?= e($p['TenSP']) ?>"
                        data-portion="1 Người"
                        onclick="quickAddToCart(<?= e(json_encode((string)$p['MaSP'], JSON_UNESCAPED_UNICODE)) ?>, <?= e(json_encode((string)$p['TenSP'], JSON_UNESCAPED_UNICODE)) ?>, this)"
                        style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:10px;border:none;font-size:13px;font-weight:700;cursor:pointer">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                  <span>Thêm</span>
                </button>
              </div>
            </div>

          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
