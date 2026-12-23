<?php
/**
 * @var array $recipes
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<main style="padding:40px 0 70px;background:var(--bg-subtle)">
  <div class="container">

    <!-- TIÊU ĐỀ TRANG -->
    <div style="text-align:center;margin-bottom:40px">
      <span style="display:inline-block;padding:6px 18px;background:#FAF0F4;color:#880737;border-radius:9999px;font-size:13px;font-weight:800;letter-spacing:0.5px;margin-bottom:12px;border:1px solid rgba(136,7,55,0.2)">
        📖 CẨM NANG ẨM THỰC BẾP NHÀ 9MEAL9LIFE
      </span>
      <h1 style="font-size:clamp(26px, 4vw, 36px);color:#2D0212;margin:0 0 12px;font-weight:900;letter-spacing:-0.5px">
        Từ Cẩm Nang Đến Giỏ Hàng — Recipe-To-Cart 1-Click
      </h1>
      <p style="color:#64748B;font-size:16px;max-width:760px;margin:0 auto;line-height:1.6">
        Đọc công thức nấu nướng chuẩn vị và bấm 1 nút để gom trọn bộ nguyên liệu tươi vào giỏ hàng ngay lập tức!
      </p>
    </div>

    <!-- DANH SÁCH 5 BÀI VIẾT CẨM NANG THỰC TẾ -->
    <div style="display:flex;flex-direction:column;gap:32px;max-width:980px;margin:0 auto">
      <?php foreach ($recipes as $idx => $r): ?>
        <article style="background:#FFFFFF;border-radius:var(--radius-lg);border:1px solid var(--border-light);box-shadow:var(--shadow-card);overflow:hidden;display:grid;grid-template-columns:320px 1fr" class="recipe-card-row">
          
          <!-- HÌNH ẢNH MÓN ĂN -->
          <div style="position:relative;background:#F1F5F9;min-height:280px">
            <img src="<?= e(productImage($r['image'])) ?>" alt="<?= e($r['title']) ?>" style="width:100%;height:100%;object-fit:cover;display:block" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
            <div style="position:absolute;top:14px;left:14px;background:rgba(45,2,18,0.86);backdrop-filter:blur(4px);color:#fff;padding:4px 12px;border-radius:9999px;font-size:12px;font-weight:800">
              #<?= $idx + 1 ?> Cẩm Nang
            </div>
          </div>

          <!-- NỘI DUNG CÔNG THỨC CHI TIẾT -->
          <div style="padding:28px;display:flex;flex-direction:column;justify-content:space-between">
            <div>
              <div style="display:flex;gap:10px;align-items:center;margin-bottom:10px;flex-wrap:wrap">
                <span style="background:#FAF0F4;color:#880737;padding:4px 12px;border-radius:6px;font-size:12px;font-weight:800">
                  ⏱️ <?= e($r['time']) ?>
                </span>
                <span style="background:#EFF6FF;color:#1D4ED8;padding:4px 12px;border-radius:6px;font-size:12px;font-weight:800">
                  👥 <?= e($r['servings']) ?>
                </span>
                <span style="background:#FFFBEB;color:#B45309;padding:4px 12px;border-radius:6px;font-size:12px;font-weight:800">
                   <?= e($r['calories']) ?>
                </span>
              </div>

              <h2 style="font-size:20px;font-weight:900;color:#0F172A;margin:0 0 14px;line-height:1.4">
                <?= $r['icon'] ?> <?= e($r['title']) ?>
              </h2>

              <!-- NGUYÊN LIỆU ĐỊNH LƯỢNG -->
              <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:14px 18px;margin-bottom:16px">
                <strong style="font-size:13px;color:#0F172A;display:block;margin-bottom:8px">
                  🛒 Nguyên liệu định lượng trong set:
                </strong>
                <ul style="margin:0;padding-left:18px;font-size:13px;color:#475569;line-height:1.65">
                  <?php foreach ($r['ingredients'] as $ing): ?>
                    <li><?= e($ing) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <!-- CÁC BƯỚC THỰC HIỆN -->
              <div style="margin-bottom:14px">
                <strong style="font-size:13px;color:#0F172A;display:block;margin-bottom:6px">
                  👩‍🍳 Hướng dẫn nấu nhanh 9 phút:
                </strong>
                <ol style="margin:0;padding-left:18px;font-size:13.5px;color:#334155;line-height:1.65">
                  <?php foreach ($r['steps'] as $step): ?>
                    <li style="margin-bottom:4px"><?= e($step) ?></li>
                  <?php endforeach; ?>
                </ol>
              </div>

              <!-- MẸO BẾP -->
              <div style="background:#FEFCE8;border-left:3px solid #EAB308;padding:10px 14px;border-radius:0 8px 8px 0;font-size:13px;color:#854D0E;line-height:1.5">
                💡 <strong>Mẹo Bếp Trưởng:</strong> <?= e($r['tip']) ?>
              </div>
            </div>

            <!-- TÍNH NĂNG 1: 1-CLICK RECIPE-TO-CART BENTO ACTION BAR -->
            <div style="margin-top:22px;padding-top:18px;border-top:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
              <span style="font-size:12.5px;color:#64748B">
                Tác giả: <strong><?= e($r['author']) ?></strong>
              </span>

              <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                <button type="button" class="btn btn-accent" onclick="addRecipeToCart(<?= e(json_encode((string)$r['product_ids'], JSON_UNESCAPED_UNICODE)) ?>, <?= e(json_encode((string)$r['title'], JSON_UNESCAPED_UNICODE)) ?>, this)">
                  <span>🛒</span> Cho Trọn Bộ Nguyên Liệu Vào Giỏ (1-Click)
                </button>
                <a href="<?= e($r['id']) ?>" class="btn btn-outline" style="min-height:48px;font-size:13px">
                  Xem Món ➔
                </a>
              </div>
            </div>

          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</main>

<script>
// TÍNH NĂNG 1: RECIPE-TO-CART 1-CLICK QUA AJAX (HỖ TRỢ KHÁCH VÃNG LAI & THÀNH VIÊN)
function addRecipeToCart(ids, title, btn) {
  if (!window.IS_LOGGED_IN) {
    if (typeof window.openAuthPromptModal === 'function') {
      window.openAuthPromptModal('thêm nguyên liệu công thức vào giỏ hàng');
    } else {
      window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
    }
    return false;
  }
  playAudioPop();
  if (!ids) return;
  const oldText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<span style="font-size:12px;font-weight:700">Đang gom nguyên liệu...</span>';

  const params = new URLSearchParams();
  params.set('ids', ids);

  fetch('cart.php?action=add_multiple', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: params
  })
  .then(r => r.json())
  .then(data => {
    btn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-1px;margin-right:3px"><polyline points="20 6 9 17 4 12"/></svg><span style="font-size:12px;font-weight:700">Đã Thêm Trọn Bộ</span>';
    if (data.cartCount !== undefined && typeof window.syncCartBadges === 'function') {
      window.syncCartBadges(data.cartCount);
    } else if (data.cartCount !== undefined) {
      const badge = document.getElementById('headerCartCount');
      if (badge) badge.textContent = data.cartCount;
    }
    showAddToCartToast('Trọn bộ nguyên liệu: ' + title, data.cartCount);
    setTimeout(() => {
      btn.innerHTML = oldText;
      btn.disabled = false;
    }, 2000);
  })
  .catch(() => {
    btn.innerHTML = oldText;
    btn.disabled = false;
    alert('Không thể kết nối máy chủ');
  });
}
</script>

<style>
@media (max-width: 768px) {
  .recipe-card-row {
    grid-template-columns: 1fr !important;
  }
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
