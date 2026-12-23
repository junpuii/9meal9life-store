<?php
/**
 * @var string|int $id
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>
<main class="container" style="padding: 80px 20px 100px; text-align: center; min-height: 60vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">
  <div style="width: 68px; height: 68px; border-radius: 50%; background: #FAF0F4; color: #880737; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 18px; border: 1px solid rgba(136,7,55,0.18);">
    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
  </div>
  <h1 style="font-size: clamp(22px, 3vw, 28px); font-weight: 900; color: #2D0212; margin: 0 0 12px;">
    Món ăn không tồn tại hoặc đã tạm dừng phục vụ
  </h1>
  <p style="color: #64748B; margin: 0 0 26px; max-width: 480px; line-height: 1.6;">
    Mã sản phẩm <strong style="color: #880737;"><?= e($id ?? '') ?></strong> không có trong thực đơn hiện tại của 9MEAL9LIFE.
  </p>
  <a href="products.php" class="btn btn-primary" style="min-height:48px;padding:12px 26px;display:inline-flex;align-items:center;gap:8px;">
    <span>Quay lại cửa hàng thực phẩm</span> <span>➔</span>
  </a>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
