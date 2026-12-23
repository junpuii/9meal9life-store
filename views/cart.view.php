<?php
/**
 * @var float|int $subtotal
 * @var float|int $discount
 * @var float|int $shipping
 * @var float|int $grandTotal
 * @var string $voucherMsg
 * @var string $voucherType
 * @var array $cartItems
 * @var float|int $freeshipThreshold
 * @var float|int $remainingToFreeship
 * @var float|int $freeshipPercent
 * @var bool $isFreeshipUnlocked
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

  <main class="container" style="padding-top:30px;padding-bottom:96px">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px">
      <div>
        <nav aria-label="Breadcrumb" style="font-size:13.5px;color:var(--text-muted);display:flex;align-items:center;gap:6px">
          <a href="index.php" class="breadcrumb-link" style="color:#475569">Trang Chủ</a> /
          <strong style="color:var(--primary-dark)">Giỏ Hàng Mâm Cơm</strong>
        </nav>
        <h1 class="pc-title" id="cartMainTitle" style="font-size:28px;font-weight:900;color:#0F172A;margin-top:4px">
          <span>Giỏ Hàng Mâm Cơm Của Bạn</span>
        </h1>
        <span class="pc-line"></span>
      </div>
      <a href="products.php" class="btn btn-outline" style="min-height:48px;display:inline-flex;align-items:center">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right:6px"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>Chọn thêm món khác</span>
      </a>
    </div>

    <?php if (empty($_SESSION['cart'])): ?>
      <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:20px;padding:60px 20px;text-align:center;box-shadow:var(--shadow-sm)">
        <div style="width:72px;height:72px;border-radius:50%;background:#FAF0F4;border:1px solid rgba(136,7,55,0.2);display:inline-flex;align-items:center;justify-content:center;color:#880737;margin:0 auto 16px">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        </div>
        <h2 style="font-size:22px;color:#0F172A;font-weight:800;margin-bottom:8px">Giỏ hàng của bạn đang trống</h2>
        <p style="color:var(--text-muted);font-size:14.5px;max-width:480px;margin:0 auto 24px">
          Hãy khám phá các set mâm cơm gia đình, lẩu nướng hoặc món ăn kiêng Eat Clean được Cửa Hàng Thực Phẩm 9MEAL9LIFE sơ chế sẵn nhé!
        </p>
        <a href="products.php" class="btn btn-primary" style="padding:14px 28px;font-size:16px">
          Khám Phá Thực Đơn Ngay ➔
        </a>
      </div>
    <?php else: 
      $freeshipThreshold = 150000;
      $remainingToFreeship = max(0, $freeshipThreshold - (float)$subtotal);
      $freeshipPercent = min(100, (int)round(((float)$subtotal / $freeshipThreshold) * 100));
      $isFreeshipUnlocked = ($subtotal >= $freeshipThreshold);
    ?>

      <!-- THANH TIẾN TRÌNH FREESHIP ĐỘNG (DYNAMIC FREESHIP MILESTONE BAR) -->
      <div id="cartContentRegion">
      <div id="freeshipMilestoneCard" class="freeship-milestone-card <?= $isFreeshipUnlocked ? 'unlocked' : '' ?>" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:16px;padding:18px 24px;margin-bottom:24px;box-shadow:var(--shadow-sm);transition:all 0.3s ease">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:12px">
          <div style="display:flex;align-items:center;gap:12px">
            <div id="freeshipIconBox" style="width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:<?= $isFreeshipUnlocked ? '#ECFDF5' : '#FFF1F2' ?>;color:<?= $isFreeshipUnlocked ? '#059669' : '#880737' ?>;transition:all 0.3s ease;flex-shrink:0">
              <svg id="freeshipIconTruck" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="<?= $isFreeshipUnlocked ? 'display:none;' : '' ?>">
                <rect x="1" y="3" width="15" height="13"></rect>
                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                <circle cx="18.5" cy="18.5" r="2.5"></circle>
              </svg>
              <svg id="freeshipIconCheck" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="<?= $isFreeshipUnlocked ? '' : 'display:none;' ?>">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
            <div>
              <div id="freeshipStatusText" style="font-size:14.5px;font-weight:700;color:#0F172A">
                <?php if ($isFreeshipUnlocked): ?>
                  <span style="color:#059669;font-weight:800">🎉 Chúc mừng! Đơn hàng của bạn đã được MIỄN PHÍ VẬN CHUYỂN!</span>
                <?php else: ?>
                  <span>Mua thêm <strong id="freeshipNeedVal" style="color:var(--primary-dark);font-weight:900"><?= formatMoney($remainingToFreeship) ?></strong> để nhận <strong style="color:#059669">FREESHIP 0đ</strong> (Đơn từ 150.000đ)</span>
                <?php endif; ?>
              </div>
              <div style="font-size:12.5px;color:var(--text-muted);margin-top:2px">
                Giao hàng nhanh bằng túi vô trùng giữ nhiệt tiêu chuẩn 9MEAL9LIFE
              </div>
            </div>
          </div>
          <div style="font-size:13px;font-weight:800;color:<?= $isFreeshipUnlocked ? '#059669' : 'var(--primary-dark)' ?>">
            <span id="freeshipPercentText"><?= $freeshipPercent ?>%</span>
          </div>
        </div>

        <!-- Progress Track -->
        <div style="position:relative;width:100%;height:10px;background:#F1F5F9;border-radius:999px;overflow:hidden">
          <div id="freeshipProgressBar" style="position:absolute;left:0;top:0;height:100%;width:<?= $freeshipPercent ?>%;background:<?= $isFreeshipUnlocked ? 'linear-gradient(90deg, #10B981, #059669)' : 'linear-gradient(90deg, #880737, #E11D48)' ?>;border-radius:999px;transition:width 0.4s cubic-bezier(0.4, 0, 0.2, 1), background 0.4s ease"></div>
        </div>
      </div>
      
      <div style="display:grid;grid-template-columns:1.8fr 1.2fr;gap:32px;align-items:start" class="cart-layout">
        
        <!-- BẢNG DANH SÁCH MÓN ĂN TRONG GIỎ -->
        <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:18px;overflow:hidden;box-shadow:var(--shadow-sm)">
          <div style="padding:20px 24px;border-bottom:1px solid #E2E8F0;font-weight:800;color:var(--primary-dark);font-size:16px;display:flex;align-items:center;justify-content:space-between;gap:10px">
            <span>Danh Sách Mâm Cơm (<span id="cartTotalCountLabel" class="koko-rolling is-center" data-koko-val="<?= (int)getCartCount() ?>"><span class="koko-rolling-cur"><?= getCartCount() ?></span></span> phần)</span>
          </div>

          <div style="padding:12px 24px">
            <?php 
              $cartRowIdx = 0;
              foreach ($_SESSION['cart'] as $k => $item): 
              $lineTotal = (float)$item['price'] * (int)$item['qty'];
              $stackCount = min(max((int)$item['qty'], 1), 3);
            ?>
              <div style="--cart-idx:<?= $cartRowIdx++ ?>;display:grid;grid-template-columns:86px 1fr auto auto;gap:16px;align-items:center;padding:18px 0;border-bottom:1px solid #F1F5F9" class="cart-row">
                <div class="koko-img-stack" data-count="<?= $stackCount ?>">
                  <span class="koko-stack-layer" data-depth="2" aria-hidden="true"></span>
                  <span class="koko-stack-layer" data-depth="1" aria-hidden="true"></span>
                  <img class="koko-img-main" src="<?= e(productImage($item['image'])) ?>" alt="<?= e($item['name']) ?>" onerror="this.onerror=null;this.src='images/baroi_khotieu.jpg';">
                </div>
                
                <div>
                  <a href="details.php?id=<?= urlencode($item['id']) ?>" style="font-weight:800;color:#0F172A;font-size:15px;display:block;margin-bottom:4px">
                    <?= e($item['name']) ?>
                  </a>
                  <span style="display:inline-block;padding:2px 8px;background:var(--primary-soft);color:var(--primary-dark);border-radius:6px;font-size:12px;font-weight:700">
                    Khẩu phần: <?= e($item['portion']) ?>
                  </span>
                  <div style="font-size:13px;color:var(--text-muted);margin-top:4px">
                    Đơn giá: <?= formatMoney($item['price']) ?>
                  </div>
                </div>

                <!-- STEPPER SỐ LƯỢNG KOKONUTUI PILL + ROLLING NUMBER -->
                <div class="koko-stepper" role="group" aria-label="Điều chỉnh số lượng <?= e($item['name']) ?>">
                  <a href="cart.php?action=update&key=<?= urlencode($k) ?>&delta=-1" onclick="updateCartRowQty('<?= e($k) ?>', -1, event)" class="koko-step-btn" aria-label="Giảm 1 phần">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  </a>
                  <span class="qty-display-num koko-rolling is-center koko-stepper-val" data-koko-val="<?= (int)$item['qty'] ?>"><span class="koko-rolling-cur"><?= (int)$item['qty'] ?></span></span>
                  <a href="cart.php?action=update&key=<?= urlencode($k) ?>&delta=1" onclick="updateCartRowQty('<?= e($k) ?>', 1, event)" class="koko-step-btn" aria-label="Tăng 1 phần">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  </a>
                </div>

                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px">
                  <strong class="item-line-total koko-rolling" data-koko-val="<?= (int)$lineTotal ?>" style="font-size:16px;color:var(--primary-dark);display:inline-flex"><span class="koko-rolling-cur"><?= formatMoney($lineTotal) ?></span></strong>
                  <a href="cart.php?action=delete&key=<?= urlencode($k) ?>" style="font-size:12.5px;color:#EF4444;text-decoration:none;display:inline-flex;align-items:center;min-height:28px" onclick="deleteCartRow('<?= e($k) ?>', event)">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:4px"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    <span>Xóa</span>
                  </a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div style="padding:16px 24px;background:#F8FAFC;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
            <span style="font-size:13px;color:var(--text-muted);display:inline-flex;align-items:center;gap:6px">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
              <span>Nguyên liệu được đóng túi vô trùng Chuẩn Vị Bếp Trưởng</span>
            </span>
            <a href="products.php" style="color:var(--primary-dark);font-weight:700;font-size:13.5px">+ Thêm món khác</a>
          </div>
        </div>

        <!-- CỘT PHẢI: TỔNG KẾT & ÁP MÃ VOUCHER -->
        <div style="display:flex;flex-direction:column;gap:20px">
          
          <!-- HỘP NHẬP VOUCHER -->
          <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:18px;padding:24px;box-shadow:var(--shadow-sm)">
            <h3 style="font-size:15px;font-weight:800;color:var(--primary-dark);margin-bottom:12px;display:flex;align-items:center;gap:6px">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
              <span>Nhập Mã Giảm Giá (Voucher)</span>
            </h3>
            
            <div id="voucherAlertBox" style="<?= !empty($voucherMsg) ? '' : 'display:none;' ?>padding:10px 14px;border-radius:8px;margin-bottom:12px;font-size:13px;font-weight:700;<?= ($voucherType === 'success') ? 'background:#ECFDF5;color:#047857' : 'background:#FEF2F2;color:#B91C1C' ?>">
              <?= e($voucherMsg) ?>
            </div>

            <form method="POST" action="cart.php?action=apply_voucher" style="display:flex;gap:10px">
              <?= csrfField() ?>
              <input id="voucherCodeInput" type="text" name="voucher_code" value="<?= e($_SESSION['voucher']['code'] ?? '') ?>" placeholder="9MEALNEW, 9MEAL20K, FREESHIP..." style="flex:1;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;text-transform:uppercase;min-height:48px;box-sizing:border-box">
              <button type="submit" class="btn btn-outline" style="min-height:48px;white-space:nowrap">Áp Dụng</button>
            </form>
            <?php if (!empty($_SESSION['voucher']['code'])): ?>
              <form id="removeVoucherForm" method="POST" action="cart.php?action=remove_voucher" style="margin-top:10px;display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:12.5px;color:#475569">
                <?= csrfField() ?>
                <span>Đang dùng mã <strong style="color:#880737"><?= e($_SESSION['voucher']['code']) ?></strong></span>
                <button type="submit" style="background:none;border:none;color:#DC2626;font-weight:700;font-size:12.5px;cursor:pointer;padding:4px 8px;text-decoration:underline">Gỡ mã</button>
              </form>
            <?php endif; ?>
          </div>

          <!-- TỔNG KẾT HÓA ĐƠN (KOKONUTUI AI-CHECKOUT) -->
          <div class="koko-shell cart-summary" id="kokoCartSummaryShell">
            <div class="koko-topbar">
              <span class="koko-merchant">
                <span class="koko-merchant-dot" aria-hidden="true"></span>
                9MEAL9LIFE Kitchen
              </span>
              <span class="koko-secure">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Thanh toán bảo mật
              </span>
            </div>

            <div class="koko-card">
              <div class="koko-card-head">
                <div>
                  <h3 class="koko-card-title">Tóm Tắt Đơn Hàng</h3>
                  <div class="koko-card-sub">Túi giữ nhiệt vô trùng · Giao nóng 9 phút</div>
                </div>
                <span class="koko-count-badge">
                  <span id="kokoSummaryCountBadge" class="koko-rolling is-center" data-koko-val="<?= (int)getCartCount() ?>"><span class="koko-rolling-cur"><?= getCartCount() ?></span></span>
                  <span>phần</span>
                </span>
              </div>

              <dl class="koko-summary-dl">
                <div class="koko-summary-row">
                  <dt>Tạm tính món ăn</dt>
                  <dd>
                    <strong id="cartSubtotalVal" class="koko-rolling" data-koko-val="<?= (int)$subtotal ?>"><span class="koko-rolling-cur"><?= formatMoney($subtotal) ?></span></strong>
                  </dd>
                </div>

                <?php if ($discount > 0): ?>
                  <div id="cartDiscountRow" class="koko-summary-row is-discount">
                    <dt>Voucher (<span id="cartVoucherCodeLabel"><?= e($_SESSION['voucher']['code']) ?></span>)</dt>
                    <dd><strong id="cartDiscountVal">-<?= formatMoney($discount) ?></strong></dd>
                  </div>
                  <div id="cartVoucherTicket" class="voucher-ticket-punched" style="margin:2px 0 4px">
                    <div style="display:flex;justify-content:space-between;align-items:center">
                      <div>
                        <div style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase">Mã Ưu Đãi Áp Dụng</div>
                        <div style="font-size:14.5px;font-weight:900;color:#880737;letter-spacing:0.5px"><?= e($_SESSION['voucher']['code']) ?></div>
                      </div>
                      <span class="voucher-ruby-stamp">ĐÃ ÁP DỤNG</span>
                    </div>
                  </div>
                <?php endif; ?>

                <div class="koko-summary-row">
                  <dt>Phí vận chuyển</dt>
                  <dd>
                    <strong id="cartShippingVal" class="koko-rolling" data-koko-val="<?= (int)$shipping ?>" style="<?= ($shipping === 0.0) ? 'color:#059669' : '' ?>"><span class="koko-rolling-cur"><?= ($shipping === 0.0) ? 'Miễn phí' : formatMoney($shipping) ?></span></strong>
                  </dd>
                </div>
              </dl>

              <div class="koko-total-bar">
                <span class="koko-total-label">Tổng Thanh Toán</span>
                <strong id="cartGrandTotalVal" class="koko-total-amount koko-rolling" data-koko-val="<?= (int)$grandTotal ?>"><span class="koko-rolling-cur"><?= formatMoney($grandTotal) ?></span></strong>
              </div>
            </div>

            <div class="koko-footer-bar">
              <div class="koko-method-pill">
                <span class="koko-card-chip" aria-hidden="true">
                  <span class="koko-card-chip-emv"></span>
                  <span class="koko-card-chip-brand">QR</span>
                </span>
                <span class="koko-method-meta">
                  <span class="koko-method-code">VietQR · COD</span>
                  <span class="koko-method-eta">· Giao 9 phút</span>
                </span>
              </div>

              <a href="checkout.php" id="kokoCartCheckoutBtn" class="koko-pay-btn" data-state="review" aria-label="Tiến hành đặt hàng">
                <span class="koko-pay-label">
                  <span>Đặt hàng ·</span>
                  <span id="kokoCartBtnTotal" class="koko-rolling" data-koko-val="<?= (int)$grandTotal ?>"><span class="koko-rolling-cur"><?= formatMoney($grandTotal) ?></span></span>
                </span>
                <svg class="koko-pay-ring" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                  <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2" opacity="0.25"/>
                  <path d="M10 2a8 8 0 0 1 8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <svg class="koko-pay-check" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                  <path d="M5 10.5l3.2 3.2L15 6.8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </a>
            </div>
          </div>

        </div>

      </div>
      </div>

    <?php endif; ?>
  
  <script>
  function syncVoucherDisplayFromAjax(data) {
    const discountRow = document.getElementById('cartDiscountRow');
    const discountVal = document.getElementById('cartDiscountVal');
    const voucherTicket = document.getElementById('cartVoucherTicket');
    const removeForm = document.getElementById('removeVoucherForm');
    const voucherInput = document.getElementById('voucherCodeInput');
    const alertBox = document.getElementById('voucherAlertBox');

    if (data.voucherRemoved || !data.discount || Number(data.discount) <= 0) {
      if (discountRow) discountRow.style.display = 'none';
      if (voucherTicket) voucherTicket.style.display = 'none';
      if (removeForm) removeForm.style.display = 'none';
      if (data.voucherRemoved && voucherInput) voucherInput.value = '';
      if (data.voucherRemoved && data.voucherNotice && alertBox) {
        alertBox.textContent = data.voucherNotice;
        alertBox.style.background = '#FEF2F2';
        alertBox.style.color = '#B91C1C';
        alertBox.style.display = 'block';
      }
    } else {
      if (discountRow) discountRow.style.display = '';
      if (voucherTicket) voucherTicket.style.display = '';
      if (discountVal && data.discountFormatted) {
        discountVal.textContent = data.discountFormatted;
      }
    }
  }

  function deleteCartRow(key, e) {
    if (e) e.preventDefault();
    if (!confirm('Xóa set mâm cơm này khỏi giỏ?')) return;

    const row = e && e.target ? e.target.closest('.cart-row') : null;
    if (row && row.dataset.deleting === '1') return;
    if (row) row.dataset.deleting = '1';

    const fd = new FormData();
    fd.append('action', 'delete');
    fd.append('key', key);
    fd.append('ajax', '1');

    fetch('cart.php', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    })
    .then(r => r.json())
    .then(data => {
      if (!data.success) {
        if (row) delete row.dataset.deleting;
        return;
      }

      if (typeof window.playAudioPop === 'function') window.playAudioPop();

      if (typeof window.syncCartBadges === 'function') {
        window.syncCartBadges(data.cartCount);
      } else {
        const badge = document.getElementById('headerCartCount');
        if (badge) badge.textContent = data.cartCount;
        const dockBadge = document.getElementById('dockCartCount');
        if (dockBadge) {
          dockBadge.textContent = data.cartCount;
          dockBadge.classList.toggle('is-empty', data.cartCount <= 0);
          dockBadge.style.display = data.cartCount > 0 ? 'inline-flex' : 'none';
        }
      }

      // Nếu giỏ hàng đã trống hoàn toàn -> chuyển mượt sang giao diện trống ngay tại chỗ (không reload)
      if (data.isEmpty) {
        const region = document.getElementById('cartContentRegion');
        if (region) {
          region.style.transition = 'opacity 0.24s cubic-bezier(0.32, 0.72, 0, 1), transform 0.24s cubic-bezier(0.32, 0.72, 0, 1)';
          region.style.opacity = '0';
          region.style.transform = 'translateY(8px)';
          setTimeout(() => {
            region.outerHTML =
              '<div data-motion-reveal-ready="1" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:20px;padding:60px 20px;text-align:center;box-shadow:var(--shadow-sm);animation:kokoRollInUp 0.28s cubic-bezier(0.23,1,0.32,1) both">' +
                '<div style="width:72px;height:72px;border-radius:50%;background:#FAF0F4;border:1px solid rgba(136,7,55,0.2);display:inline-flex;align-items:center;justify-content:center;color:#880737;margin:0 auto 16px">' +
                  '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>' +
                '</div>' +
                '<h2 style="font-size:22px;color:#0F172A;font-weight:800;margin-bottom:8px">Giỏ hàng của bạn đang trống</h2>' +
                '<p style="color:var(--text-muted);font-size:14.5px;max-width:480px;margin:0 auto 24px">Hãy khám phá các set mâm cơm gia đình, lẩu nướng hoặc món ăn kiêng Eat Clean được Cửa Hàng Thực Phẩm 9MEAL9LIFE sơ chế sẵn nhé!</p>' +
                '<a href="products.php" class="btn btn-primary" style="padding:14px 28px;font-size:16px">Khám Phá Thực Đơn Ngay ➔</a>' +
              '</div>';
          }, 240);
        }
        return;
      }

      // Thu gọn mượt dòng món bị xóa
      if (row) {
        const h = row.offsetHeight;
        row.style.boxSizing = 'border-box';
        row.style.height = h + 'px';
        row.style.overflow = 'hidden';
        row.style.transition = 'height 0.26s cubic-bezier(0.32, 0.72, 0, 1), opacity 0.2s ease, padding 0.26s cubic-bezier(0.32, 0.72, 0, 1), border-color 0.2s ease, filter 0.2s ease';
        void row.offsetHeight;
        row.style.height = '0px';
        row.style.paddingTop = '0px';
        row.style.paddingBottom = '0px';
        row.style.opacity = '0';
        row.style.filter = 'blur(2px)';
        row.style.borderBottomColor = 'transparent';
        setTimeout(() => row.remove(), 270);
      }

      // Cuộn số (Rolling) cập nhật tức thì toàn bộ tổng tiền & số lượng
      const motion = window.DesignBookmarkMotion;
      const roll = (el, val, dir) => {
        if (!el) return;
        if (motion && typeof motion.rollKokoNumber === 'function') {
          motion.rollKokoNumber(el, val, dir);
        } else {
          el.textContent = val;
        }
      };

      roll(document.getElementById('cartSubtotalVal'), data.subtotalFormatted, -1);
      roll(document.getElementById('cartGrandTotalVal'), data.grandTotalFormatted, -1);
      roll(document.getElementById('kokoCartBtnTotal'), data.grandTotalFormatted, -1);
      roll(document.getElementById('cartTotalCountLabel'), String(data.cartCount), -1);
      roll(document.getElementById('kokoSummaryCountBadge'), String(data.cartCount), -1);

      const shippingEl = document.getElementById('cartShippingVal');
      if (shippingEl && data.shippingFormatted !== undefined) {
        const isFree = (data.shipping === 0 || data.shippingFormatted === 'Miễn phí');
        shippingEl.style.color = isFree ? '#059669' : '';
        roll(shippingEl, isFree ? 'Miễn phí' : data.shippingFormatted, isFree ? -1 : 1);
      }

      if (typeof syncVoucherDisplayFromAjax === 'function') {
        syncVoucherDisplayFromAjax(data);
      }

      if (typeof updateFreeshipMilestone === 'function' && data.subtotal !== undefined) {
        updateFreeshipMilestone(data.subtotal);
      }
    })
    .catch(err => {
      if (row) delete row.dataset.deleting;
      console.error('Delete cart error:', err);
    });
  }

  function updateCartRowQty(key, delta, e) {
    if (e) e.preventDefault();
    const row = e.target.closest('.cart-row');
    if (!row) return;
    const qtyEl = row.querySelector('.qty-display-num');
    const lineTotalEl = row.querySelector('.item-line-total');
    const subtotalEl = document.getElementById('cartSubtotalVal');
    const grandTotalEl = document.getElementById('cartGrandTotalVal');
    
    if (!qtyEl) return;

    // Nút +/- nảy nhẹ khi bấm & số lượng "nhích" khi đổi
    const btn = e && e.target ? e.target.closest('.koko-step-btn') : null;
    if (btn) {
      btn.classList.remove('btn-pop');
      void btn.offsetWidth;
      btn.classList.add('btn-pop');
      setTimeout(() => btn.classList.remove('btn-pop'), 220);
    }
    qtyEl.classList.remove('nudge-up', 'nudge-down');
    void qtyEl.offsetWidth;
    qtyEl.classList.add(delta > 0 ? 'nudge-up' : 'nudge-down');
    setTimeout(() => qtyEl.classList.remove('nudge-up', 'nudge-down'), 320);

    const motion = window.DesignBookmarkMotion;
    const roll = (el, val, dir) => {
      if (!el) return;
      if (motion && typeof motion.rollKokoNumber === 'function') {
        motion.rollKokoNumber(el, val, dir);
      } else {
        el.textContent = val;
      }
    };

    let cur = parseInt(qtyEl.dataset.kokoVal || qtyEl.textContent, 10) || 1;
    let next = cur + delta;
    if (next < 1) {
      deleteCartRow(key, e);
      return;
    }

    const dir = delta >= 0 ? 1 : -1;
    // Instant KokonutUI rolling feedback + dish stack depth (< 16ms)
    roll(qtyEl, String(next), dir);
    if (motion && typeof motion.updateKokoImageStack === 'function') {
      motion.updateKokoImageStack(row, next);
    }
    
    const fd = new FormData();
    fd.append('action', 'update');
    fd.append('key', key);
    fd.append('delta', delta);
    fd.append('ajax', '1');
    
    fetch('cart.php', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        roll(qtyEl, String(data.itemQty), dir);
        if (motion && typeof motion.updateKokoImageStack === 'function') {
          motion.updateKokoImageStack(row, data.itemQty);
        }

        roll(lineTotalEl, data.itemLineTotalFormatted, dir);
        roll(subtotalEl, data.subtotalFormatted, dir);
        roll(grandTotalEl, data.grandTotalFormatted, dir);
        roll(document.getElementById('kokoCartBtnTotal'), data.grandTotalFormatted, dir);
        roll(document.getElementById('cartTotalCountLabel'), String(data.cartCount), dir);
        roll(document.getElementById('kokoSummaryCountBadge'), String(data.cartCount), dir);

        const shippingEl = document.getElementById('cartShippingVal');
        if (shippingEl && data.shippingFormatted !== undefined) {
          const isFree = (data.shipping === 0 || data.shippingFormatted === 'Miễn phí');
          shippingEl.style.color = isFree ? '#059669' : '';
          roll(shippingEl, isFree ? 'Miễn phí' : data.shippingFormatted, isFree ? -1 : 1);
        }
        
        if (typeof window.syncCartBadges === 'function') {
          window.syncCartBadges(data.cartCount);
        } else {
          const badge = document.getElementById('headerCartCount');
          if (badge) badge.textContent = data.cartCount;
          const dockBadge = document.getElementById('dockCartCount');
          if (dockBadge) {
            dockBadge.textContent = data.cartCount;
            dockBadge.classList.toggle('is-empty', data.cartCount <= 0);
            dockBadge.style.display = data.cartCount > 0 ? 'inline-flex' : 'none';
          }
        }

        // Cập nhật voucher động & thanh FreeShip Milestone tức thì
        if (typeof syncVoucherDisplayFromAjax === 'function') {
          syncVoucherDisplayFromAjax(data);
        }
        if (typeof updateFreeshipMilestone === 'function' && data.subtotal !== undefined) {
          updateFreeshipMilestone(data.subtotal);
        }
      }
    })
    .catch(err => {
      console.error('Update cart error:', err);
    });
  }

  function updateFreeshipMilestone(subtotal) {
    const threshold = 150000;
    const card = document.getElementById('freeshipMilestoneCard');
    const bar = document.getElementById('freeshipProgressBar');
    const iconTruck = document.getElementById('freeshipIconTruck');
    const iconCheck = document.getElementById('freeshipIconCheck');
    const iconBox = document.getElementById('freeshipIconBox');
    const statusText = document.getElementById('freeshipStatusText');
    const pctText = document.getElementById('freeshipPercentText');
    if (!bar) return;

    const currentTotal = Number(subtotal) || 0;
    const pct = Math.min(100, Math.round((currentTotal / threshold) * 100));
    const remaining = Math.max(0, threshold - currentTotal);

    bar.style.width = pct + '%';
    if (pctText) pctText.textContent = pct + '%';

    if (currentTotal >= threshold) {
      if (card) card.classList.add('unlocked');
      bar.style.background = 'linear-gradient(90deg, #10B981, #059669)';
      if (iconBox) {
        iconBox.style.background = '#ECFDF5';
        iconBox.style.color = '#059669';
      }
      if (iconTruck) iconTruck.style.display = 'none';
      if (iconCheck) iconCheck.style.display = 'block';
      if (pctText) pctText.style.color = '#059669';
      if (statusText) {
        statusText.innerHTML = '<span style="color:#059669;font-weight:800">🎉 Chúc mừng! Đơn hàng của bạn đã được MIỄN PHÍ VẬN CHUYỂN!</span>';
      }
    } else {
      if (card) card.classList.remove('unlocked');
      bar.style.background = 'linear-gradient(90deg, #880737, #E11D48)';
      if (iconBox) {
        iconBox.style.background = '#FFF1F2';
        iconBox.style.color = '#880737';
      }
      if (iconTruck) iconTruck.style.display = 'block';
      if (iconCheck) iconCheck.style.display = 'none';
      if (pctText) pctText.style.color = 'var(--primary-dark)';
      const formattedNeed = new Intl.NumberFormat('vi-VN').format(remaining) + 'đ';
      if (statusText) {
        statusText.innerHTML = 'Mua thêm <strong id="freeshipNeedVal" style="color:var(--primary-dark);font-weight:900">' + formattedNeed + '</strong> để nhận <strong style="color:#059669">FREESHIP 0đ</strong> (Đơn từ 150.000đ)';
      }
    }
  }

  // Khởi chạy chuyển động êm ái khi tải trang
  document.addEventListener('DOMContentLoaded', function() {
    // 1. Tiêu đề trượt lên, gạch chân rượu vang -> champagne
    const title = document.getElementById('cartMainTitle');
    if (title) {
      setTimeout(() => title.classList.add('in'), 120);
    }

    // 2. Thanh FreeShip chạy mượt từ 0 đến mức hiện tại
    const bar = document.getElementById('freeshipProgressBar');
    if (bar) {
      const targetWidth = bar.style.width || '<?= $freeshipPercent ?? 0 ?>%';
      bar.style.width = '0%';
      setTimeout(() => {
        bar.style.width = targetWidth;
      }, 150);
    }
  });
  </script>

  </main>

  <style>
  :root {
    --wine: #8a0f3c;
    --gold: #c9a96e;
    --ease: cubic-bezier(.22, .61, .36, 1);
  }

  /* 1. Tiêu đề trượt lên, gạch chân rượu vang -> champagne */
  .pc-title {
    overflow: hidden;
    display: block;
    padding-bottom: 4px;
  }
  .pc-title > span {
    display: block;
    transform: translateY(110%);
    transition: transform 1.1s var(--ease);
  }
  .pc-title.in > span {
    transform: none;
  }
  .pc-line {
    display: block;
    height: 1.5px;
    width: 0;
    margin-top: 10px;
    background: linear-gradient(90deg, var(--wine), var(--gold));
    transition: width 1.4s .45s var(--ease);
  }
  .pc-title.in + .pc-line {
    width: 90px;
  }

  /* 2. Từng dòng món hiện lần lượt, hover có nền hồng rất nhạt */
  .cart-row {
    opacity: 0;
    transform: translateY(12px);
    animation: cartRowFadeIn 0.45s var(--ease) forwards;
    animation-delay: calc(var(--cart-idx, 0) * 0.075s);
    transition: background-color 0.25s var(--ease), padding 0.25s var(--ease), border-radius 0.25s var(--ease) !important;
  }
  @keyframes cartRowFadeIn {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  .cart-row:hover {
    background: rgba(201, 24, 91, 0.035) !important;
    border-radius: 12px;
  }

  /* 3. Ảnh món: zoom nhẹ khi rê vào dòng */
  .cart-row .koko-img-main,
  .cart-row img {
    transition: transform 0.6s var(--ease) !important;
    will-change: transform;
  }
  .cart-row:hover .koko-img-main,
  .cart-row:hover img {
    transform: scale(1.06) !important;
  }

  /* 4. Nút +/-: nảy nhẹ khi bấm, số lượng "nhích" khi đổi */
  .koko-step-btn {
    transition: transform 0.18s var(--ease), background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease !important;
  }
  .koko-step-btn:hover {
    background: #FAF0F4 !important;
    border-color: var(--wine, #8a0f3c) !important;
    color: var(--wine, #8a0f3c) !important;
  }
  .koko-step-btn:active,
  .koko-step-btn.btn-pop {
    transform: scale(0.86) !important;
  }
  .qty-display-num {
    display: inline-block;
    transition: transform 0.2s var(--ease);
  }
  .qty-display-num.nudge-up {
    animation: qtyNudgeUp 0.32s var(--ease);
  }
  .qty-display-num.nudge-down {
    animation: qtyNudgeDown 0.32s var(--ease);
  }
  @keyframes qtyNudgeUp {
    0% { transform: translateY(0); }
    45% { transform: translateY(-4px) scale(1.12); color: var(--wine, #8a0f3c); }
    100% { transform: translateY(0) scale(1); }
  }
  @keyframes qtyNudgeDown {
    0% { transform: translateY(0); }
    45% { transform: translateY(4px) scale(0.92); color: var(--wine, #8a0f3c); }
    100% { transform: translateY(0) scale(1); }
  }

  /* 5. Thanh miễn phí vận chuyển: vệt sáng lướt qua */
  #freeshipProgressBar {
    position: relative;
    overflow: hidden;
    transition: width 0.75s var(--ease), background 0.4s ease !important;
  }
  #freeshipProgressBar::after {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.55), transparent);
    transform: translateX(-100%);
    animation: freeshipShimmer 3.2s ease-in-out infinite;
    pointer-events: none;
  }
  @keyframes freeshipShimmer {
    0%, 20% { transform: translateX(-100%); }
    60%, 100% { transform: translateX(200%); }
  }

  /* 7. Nút "Đặt hàng": nhịp thở rất nhẹ + vệt sáng champagne thỉnh thoảng lướt qua */
  #kokoCartCheckoutBtn {
    position: relative !important;
    overflow: hidden !important;
    animation: orderPulse 4s ease-in-out infinite !important;
    transition: transform 0.25s var(--ease), box-shadow 0.25s var(--ease) !important;
  }
  @keyframes orderPulse {
    0%, 100% {
      transform: scale(1);
      box-shadow: 0 8px 24px rgba(138, 15, 60, 0.25);
    }
    50% {
      transform: scale(1.018);
      box-shadow: 0 12px 30px rgba(201, 169, 110, 0.35);
    }
  }
  #kokoCartCheckoutBtn::after {
    content: "";
    position: absolute;
    top: -60%;
    left: -70%;
    width: 55%;
    height: 220%;
    background: linear-gradient(90deg, transparent, rgba(201, 169, 110, 0.4), rgba(255, 255, 255, 0.6), transparent);
    transform: rotate(25deg);
    animation: orderShine 5.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    pointer-events: none;
  }
  @keyframes orderShine {
    0%, 70% {
      transform: translateX(-200%) rotate(25deg);
      opacity: 0;
    }
    75% {
      opacity: 1;
    }
    90%, 100% {
      transform: translateX(520%) rotate(25deg);
      opacity: 0;
    }
  }

  @media (max-width: 860px) {
    .cart-layout {
      grid-template-columns: 1fr !important;
    }
    .cart-row {
      grid-template-columns: 70px 1fr !important;
      gap: 12px !important;
    }
  }
  </style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
