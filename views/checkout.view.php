<?php
/**
 * @var string $errorMsg
 * @var array $cartItems
 * @var float|int $subtotal
 * @var float|int $discount
 * @var float|int $shipping
 * @var float|int $grandTotal
 * @var array $currentUser
 * @var array $deliverySlots
 * @var array $vietQR
 * @var string $tempOrderId
 * @var string $vietQrUrl
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

  <main class="container" style="padding-top:30px;padding-bottom:96px">
    <nav aria-label="Breadcrumb" style="font-size:13.5px;color:var(--text-muted);display:flex;align-items:center;gap:6px;margin-bottom:24px">
      <a href="index.php" class="breadcrumb-link" style="color:#475569">Trang Chủ</a> /
      <a href="cart.php" class="breadcrumb-link" style="color:#475569">Giỏ Hàng</a> /
      <strong style="color:var(--primary-dark)">Thanh Toán Mâm Cơm</strong>
    </nav>

    <h1 style="font-size:28px;font-weight:900;color:#0F172A;margin-bottom:20px">
      Xác Nhận Đặt Mâm Cơm &amp; Thanh Toán
    </h1>

    <!-- ĐỒNG HỒ ĐẾM NGƯỢC KHÓA TẠM TỒN KHO 15 PHÚT (HOLD STOCK) -->
    <div class="hold-stock-banner" style="background:#ECFDF5;border:1.5px solid #10B981;border-radius:14px;padding:12px 18px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;box-shadow:0 2px 8px rgba(16,185,129,0.08)">
      <div style="display:flex;align-items:center;gap:12px">
        <div style="width:36px;height:36px;border-radius:10px;background:rgba(16,185,129,0.15);color:#065F46;display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </div>
        <div>
          <strong style="color:#065F46;font-size:14px;display:block">Khóa Tạm Tồn Kho Tươi Sống: 15 Phút</strong>
          <span style="font-size:12.5px;color:#047857">Nguyên liệu trong giỏ hàng của bạn đang được ưu tiên giữ chỗ tại kho bảo quản lạnh.</span>
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:8px">
        <span style="font-size:12px;color:#065F46;font-weight:700">Thời gian giữ:</span>
        <div style="background:#059669;color:#fff;padding:6px 14px;border-radius:20px;font-weight:900;font-size:15px;letter-spacing:1px;box-shadow:0 2px 6px rgba(5,150,105,0.3)" id="holdStockTimer">
          15:00
        </div>
      </div>
    </div>

    <?php if (!empty($errorMsg)): ?>
      <div style="background:#FEF2F2;color:#B91C1C;padding:14px 20px;border-radius:12px;margin-bottom:24px;font-weight:700">
        <?= e($errorMsg) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="checkout.php" id="checkoutForm" style="display:grid;grid-template-columns:1.4fr 1fr;gap:32px;align-items:start" class="checkout-layout">
      <?= csrfField() ?>
      <input type="hidden" name="demo_lecturer_paid" id="demoLecturerPaid" value="0">

      <!-- CỘT TRÁI: THÔNG TIN GIAO HÀNG & KHUNG GIỜ NHẬN -->
      <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:18px;padding:30px;box-shadow:var(--shadow-sm)">
        <h3 style="font-size:18px;font-weight:800;color:var(--primary-dark);margin-bottom:20px;display:flex;align-items:center;gap:8px">
          1. Thông Tin Nhận Mâm Cơm
        </h3>

        <?php
          $prefillName    = trim((string)($_POST['ho_ten'] ?? ($currentUser['name'] ?? '')));
          $prefillPhone   = trim((string)($_POST['so_dien_thoai'] ?? ($currentUser['sdt'] ?? $currentUser['phone'] ?? '')));
          $prefillAddress = trim((string)($_POST['dia_chi'] ?? ($currentUser['dia_chi'] ?? $currentUser['address'] ?? '')));
          $prefillNote    = trim((string)($_POST['ghi_chu'] ?? ''));
          $prefillSlot    = trim((string)($_POST['khung_gio'] ?? 'Bữa trưa (10:00 - 11:30)'));
          $prefillPttt    = trim((string)($_POST['pttt'] ?? 'VietQR Techcombank'));
          $isCodSelected  = ($prefillPttt === 'COD');
        ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px" class="checkout-name-phone-grid">
          <div>
            <label for="checkoutName" class="checkout-field-label">Họ và tên người nhận *</label>
            <input id="checkoutName" type="text" name="ho_ten" autocomplete="name" value="<?= e($prefillName) ?>" required placeholder="Ví dụ: Nguyễn Văn An" style="width:100%;padding:11px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;min-height:48px;box-sizing:border-box">
          </div>
          <div>
            <label for="checkoutPhone" class="checkout-field-label">Số điện thoại nhận hàng *</label>
            <input id="checkoutPhone" type="tel" name="so_dien_thoai" inputmode="tel" autocomplete="tel" value="<?= e($prefillPhone) ?>" required placeholder="Ví dụ: 0987654321" style="width:100%;padding:11px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;min-height:48px;box-sizing:border-box">
          </div>
        </div>

        <div style="margin-bottom:20px">
          <label for="checkoutAddress" class="checkout-field-label">Địa chỉ nhận hàng chi tiết *</label>
          <input id="checkoutAddress" type="text" name="dia_chi" autocomplete="street-address" value="<?= e($prefillAddress) ?>" required placeholder="Số nhà, đường, phường/xã, quận/huyện" style="width:100%;padding:11px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;min-height:48px;box-sizing:border-box">
        </div>

        <!-- KHUNG GIỜ GIAO HÀNG TRONG NGÀY -->
        <div style="margin-bottom:24px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:18px">
          <label style="font-size:13.5px;font-weight:700;color:var(--text-title);display:block;margin-bottom:12px">
            Khung Giờ Nhận Mâm Cơm:
          </label>
          <div style="display:flex;flex-direction:column;gap:10px">
            <label style="display:flex;align-items:center;gap:10px;padding:12px 16px;background:#fff;border-radius:8px;border:1px solid #E2E8F0;cursor:pointer;font-size:14px;font-weight:600;color:#0F172A">
              <input type="radio" name="khung_gio" value="Bữa trưa (10:00 - 11:30)" <?= ($prefillSlot !== 'Bữa tối (16:30 - 18:30)') ? 'checked' : '' ?>>
              <span>Bữa trưa (10:00 - 11:30)</span>
            </label>

            <label style="display:flex;align-items:center;gap:10px;padding:12px 16px;background:#fff;border-radius:8px;border:1px solid #E2E8F0;cursor:pointer;font-size:14px;font-weight:600;color:#0F172A">
              <input type="radio" name="khung_gio" value="Bữa tối (16:30 - 18:30)" <?= ($prefillSlot === 'Bữa tối (16:30 - 18:30)') ? 'checked' : '' ?>>
              <span>Bữa tối (16:30 - 18:30)</span>
            </label>
          </div>
        </div>

        <div>
          <label for="checkoutNote" class="checkout-field-label">Ghi chú cho Bếp &amp; Shipper</label>
          <textarea id="checkoutNote" name="ghi_chu" rows="2" placeholder="Ví dụ: Giảm cay, để sốt riêng, gọi trước khi đến..." style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box"><?= e($prefillNote) ?></textarea>
        </div>
      </div>

      <!-- CỘT PHẢI: PHƯƠNG THỨC THANH TOÁN & VIETQR TECHCOMBANK (KOKONUTUI AI-CHECKOUT) -->
      <div style="display:flex;flex-direction:column;gap:20px">
        
        <div class="koko-shell" id="kokoCheckoutShell">
          <div class="koko-topbar">
            <span class="koko-merchant">
              <span class="koko-merchant-dot" aria-hidden="true"></span>
              9MEAL9LIFE Kitchen
            </span>
            <span class="koko-secure">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              Bảo mật thanh toán
            </span>
          </div>

          <div class="koko-card">
            <div style="padding:22px 22px 16px">
              <h3 style="font-size:17px;font-weight:800;color:var(--primary-dark);margin-bottom:16px;display:flex;align-items:center;gap:8px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                <span>2. Phương Thức Thanh Toán</span>
              </h3>

              <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:20px">
                <label id="paymentOptVietQR" class="payment-method-option<?= !$isCodSelected ? ' is-active' : '' ?>" style="display:flex;align-items:center;gap:10px;padding:12px 14px;border:<?= !$isCodSelected ? '1.5px solid var(--primary)' : '1px solid #E2E8F0' ?>;border-radius:10px;background:<?= !$isCodSelected ? 'var(--primary-soft)' : '#fff' ?>;cursor:pointer;transition:border-color 0.2s ease, background-color 0.2s ease">
                  <input type="radio" name="pttt" value="VietQR Techcombank" <?= !$isCodSelected ? 'checked' : '' ?> onchange="togglePaymentView(this.value)">
                  <div>
                    <strong style="color:var(--primary-dark)">Chuyển khoản VietQR qua Techcombank</strong>
                    <small style="color:var(--text-muted);display:block">Mã QR Động tự động khớp lệnh nhanh chóng</small>
                  </div>
                </label>

                <label id="paymentOptCOD" class="payment-method-option<?= $isCodSelected ? ' is-active' : '' ?>" style="display:flex;align-items:center;gap:10px;padding:12px 14px;border:<?= $isCodSelected ? '1.5px solid var(--primary)' : '1px solid #E2E8F0' ?>;border-radius:10px;background:<?= $isCodSelected ? 'var(--primary-soft)' : '#fff' ?>;cursor:pointer;transition:border-color 0.2s ease, background-color 0.2s ease">
                  <input type="radio" name="pttt" value="COD" <?= $isCodSelected ? 'checked' : '' ?> onchange="togglePaymentView(this.value)">
                  <div>
                    <strong style="color:#0F172A">COD (Thanh toán tiền mặt khi nhận hàng)</strong>
                    <small style="color:var(--text-muted);display:block">Kiểm tra túi chân không trước khi trả tiền</small>
                  </div>
                </label>
              </div>

              <!-- KHUNG HIỂN THỊ VIETQR TECHCOMBANK -->
              <div id="vietqrBox" style="<?= $isCodSelected ? 'display:none;' : '' ?>background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:20px;text-align:center">
                <div style="font-weight:800;color:#0F172A;font-size:14px;margin-bottom:10px">
                  Quét Mã VietQR Napas247 Techcombank
                </div>

                <div style="width:200px;height:200px;margin:0 auto 14px;border-radius:12px;overflow:hidden;border:1.5px solid #CBD5E1;background:#fff;display:flex;align-items:center;justify-content:center">
                  <img src="<?= $vietQrUrl ?>" alt="VietQR Techcombank" style="width:100%;height:100%;object-fit:contain" onerror="this.onerror=null;this.src='images/vietqr_techcombank.png';">
                </div>

                <!-- THÔNG TIN TÀI KHOẢN CHÍNH XÁC -->
                <div style="text-align:left;background:#fff;border-radius:8px;padding:12px 16px;border:1px solid #E2E8F0;font-size:13px;line-height:1.7;margin-bottom:14px">
                  <div>Ngân hàng: <strong>Techcombank (Napas 970407)</strong></div>
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <span>Số tài khoản: <strong>19038446476015</strong></span>
                    <button type="button" class="btn btn-sm btn-outline copy-btn" style="min-height:36px;padding:4px 10px;font-size:11.5px;transition:all 0.2s" onclick="copyText('19038446476015', 'Đã sao chép STK!', this)">Copy</button>
                  </div>
                  <div>Chủ tài khoản: <strong>9MEAL9LIFE STORE</strong></div>
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <span>Nội dung CK: <strong style="color:var(--primary-dark)"><?= e('9MEAL ' . ($tempOrderId ?? 'ORDER')) ?></strong></span>
                    <button type="button" class="btn btn-sm btn-outline copy-btn" style="min-height:36px;padding:4px 10px;font-size:11.5px;transition:all 0.2s" onclick="copyText('<?= e('9MEAL ' . ($tempOrderId ?? 'ORDER')) ?>', 'Đã sao chép nội dung CK!', this)">Copy</button>
                  </div>
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <span>Số tiền: <strong style="color:var(--primary-dark)"><?= formatMoney($grandTotal) ?></strong></span>
                    <button type="button" class="btn btn-sm btn-outline copy-btn" style="min-height:36px;padding:4px 10px;font-size:11.5px;transition:all 0.2s" onclick="copyText('<?= (int)$grandTotal ?>', 'Đã sao chép số tiền!', this)">Copy</button>
                  </div>
                </div>

                <!-- NÚT XÁC NHẬN ĐÃ CHUYỂN KHOẢN NHANH -->
                <div style="background:#FAF0F4;border:1.5px dashed rgba(136,7,55,0.32);border-radius:10px;padding:12px">
                  <button type="button" class="btn btn-accent" style="width:100%;font-size:13.5px;padding:10px;min-height:48px" onclick="submitLecturerDemo()">
                    Tôi Đã Chuyển Khoản — Xác Nhận Ngay
                  </button>
                </div>
              </div>
            </div>

            <!-- TỔNG TIỀN ĐƠN HÀNG (KOKONUTUI SUMMARY) -->
            <dl class="koko-summary-dl">
              <div class="koko-summary-row">
                <dt>Tạm tính tiền món</dt>
                <dd><strong><?= formatMoney($subtotal) ?></strong></dd>
              </div>
              <?php if ($discount > 0): ?>
                <div class="koko-summary-row is-discount">
                  <dt>Voucher (<?= e($_SESSION['voucher']['code'] ?? '') ?>)</dt>
                  <dd><strong>-<?= formatMoney($discount) ?></strong></dd>
                </div>
                <div class="voucher-ticket-punched" style="margin:2px 0 4px">
                  <div style="display:flex;justify-content:space-between;align-items:center">
                    <div>
                      <div style="font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase">Mã Ưu Đãi Áp Dụng</div>
                      <div style="font-size:14.5px;font-weight:900;color:#880737;letter-spacing:0.5px"><?= e($_SESSION['voucher']['code'] ?? '') ?></div>
                    </div>
                    <span class="voucher-ruby-stamp">ĐÃ ÁP DỤNG</span>
                  </div>
                </div>
              <?php endif; ?>
              <div class="koko-summary-row">
                <dt>Phí vận chuyển</dt>
                <dd><strong><?= ($shipping === 0.0) ? '<span style="color:#059669">Miễn phí</span>' : formatMoney($shipping) ?></strong></dd>
              </div>
            </dl>

            <div class="koko-total-bar">
              <span class="koko-total-label">Tổng Thanh Toán</span>
              <strong class="koko-total-amount"><?= formatMoney($grandTotal) ?></strong>
            </div>
          </div>

          <!-- THANH XÁC NHẬN THANH TOÁN KOKONUTUI -->
          <div class="koko-footer-bar">
            <div class="koko-method-pill">
              <span id="kokoCheckoutChip" class="koko-card-chip" aria-hidden="true">
                <span class="koko-card-chip-emv"></span>
                <span id="kokoCheckoutChipBrand" class="koko-card-chip-brand">QR</span>
              </span>
              <span class="koko-method-meta">
                <span id="kokoCheckoutMethodCode" class="koko-method-code">TCB ···· 6015</span>
                <span class="koko-method-eta">· Giữ kho 15p</span>
              </span>
            </div>

            <button type="submit" id="btnPlaceOrder" class="koko-pay-btn" data-state="review" aria-label="Đặt mâm cơm ngay">
              <span class="koko-pay-label">Đặt ngay · <?= formatMoney($grandTotal) ?></span>
              <svg class="koko-pay-ring" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="2" opacity="0.25"/>
                <path d="M10 2a8 8 0 0 1 8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
              <svg class="koko-pay-check" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <path d="M5 10.5l3.2 3.2L15 6.8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>
        </div>

      </div>
    </form>
  </main>

  <style>
  @media (max-width: 860px) {
    .checkout-layout {
      grid-template-columns: 1fr !important;
    }
  }
  @media (max-width: 540px) {
    .checkout-name-phone-grid {
      grid-template-columns: 1fr !important;
    }
    #vietqrBox img {
      max-width: 100% !important;
      height: auto !important;
    }
  }

  @keyframes urgencyBlink {
    0%, 100% { transform: scale(1); box-shadow: 0 2px 6px rgba(220, 38, 38, 0.3); }
    50% { transform: scale(1.05); box-shadow: 0 4px 14px rgba(220, 38, 38, 0.6); }
  }
  .timer-pulse-fast {
    animation: urgencyBlink 1.1s ease-in-out infinite;
  }
  </style>

  <script>
  function togglePaymentView(method) {
    const isVietQR = (method === 'VietQR Techcombank');
    const box = document.getElementById('vietqrBox');
    if (box) {
      box.style.display = isVietQR ? 'block' : 'none';
    }
    const optQR = document.getElementById('paymentOptVietQR');
    const optCOD = document.getElementById('paymentOptCOD');
    if (optQR && optCOD) {
      optQR.style.border = isVietQR ? '1.5px solid var(--primary)' : '1px solid #E2E8F0';
      optQR.style.background = isVietQR ? 'var(--primary-soft)' : '#FFFFFF';
      optCOD.style.border = !isVietQR ? '1.5px solid var(--primary)' : '1px solid #E2E8F0';
      optCOD.style.background = !isVietQR ? 'var(--primary-soft)' : '#FFFFFF';
    }
  }

  // NÂNG CẤP COPY STK & SỐ TIỀN VỚI PHẢN HỒI IN-PLACE VÀ MICRO-TOAST
  function copyText(val, successMsg, btn) {
    if (typeof playAudioPop === 'function') playAudioPop();
    
    const originalText = btn ? btn.innerHTML : 'Copy';
    const originalBorder = btn ? btn.style.borderColor : '';
    const originalBg = btn ? btn.style.background : '';
    const originalColor = btn ? btn.style.color : '';

    function onSuccess() {
      if (btn) {
        btn.innerHTML = '<span style="color:#059669;font-weight:800;display:inline-flex;align-items:center;gap:3px"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg> Đã chép</span>';
        btn.style.borderColor = '#10B981';
        btn.style.background = '#ECFDF5';
        setTimeout(() => {
          btn.innerHTML = originalText;
          btn.style.borderColor = originalBorder;
          btn.style.background = originalBg;
          btn.style.color = originalColor;
        }, 1800);
      }
      showMicroToast(successMsg || 'Đã sao chép vào bộ nhớ tạm!');
    }

    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(val).then(onSuccess).catch(() => {
        fallbackCopy(val, onSuccess);
      });
    } else {
      fallbackCopy(val, onSuccess);
    }
  }

  function fallbackCopy(text, cb) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand('copy');
      if (cb) cb();
    } catch (err) {
      alert('Không thể sao chép tự động: ' + text);
    }
    document.body.removeChild(ta);
  }

  function showMicroToast(msg) {
    let toast = document.getElementById('checkoutMicroToast');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'checkoutMicroToast';
      toast.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:9999;background:#0F172A;color:#FFFFFF;padding:10px 18px;border-radius:10px;font-size:13.5px;font-weight:700;box-shadow:0 8px 24px rgba(0,0,0,0.18);display:flex;align-items:center;gap:8px;transform:translateY(100px);opacity:0;transition:all 0.3s cubic-bezier(0.16,1,0.3,1);pointer-events:none;';
      document.body.appendChild(toast);
    }
    toast.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg><span>' + msg + '</span>';
    toast.style.transform = 'translateY(0)';
    toast.style.opacity = '1';
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => {
      toast.style.transform = 'translateY(100px)';
      toast.style.opacity = '0';
    }, 2200);
  }

  function submitLecturerDemo() {
    if (typeof window.triggerKokoCheckoutSubmit === 'function') {
      window.triggerKokoCheckoutSubmit(true);
      return;
    }
    document.getElementById('demoLecturerPaid').value = '1';
    document.getElementById('checkoutForm').submit();
  }
  
  // ĐỒNG HỒ ĐẾM NGƯỢC KHÓA TẠM TỒN KHO 15 PHÚT VỚI URGENCY VISUALS
  (function() {
    let timeLeft = 15 * 60;
    const timerEl = document.getElementById('holdStockTimer');
    const banner = document.querySelector('.hold-stock-banner');
    const bannerSubtext = banner ? banner.querySelector('span') : null;

    if (timerEl) {
      const timerInterval = setInterval(function() {
        timeLeft--;
        if (timeLeft <= 0) {
          clearInterval(timerInterval);
          timerEl.textContent = '00:00';
          alert('Đã hết 15 phút giữ tạm tồn kho! Hệ thống sẽ tải lại giỏ hàng để cập nhật trạng thái kho.');
          window.location.href = 'cart.php';
        } else {
          const m = Math.floor(timeLeft / 60);
          const s = timeLeft % 60;
          timerEl.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;

          // Cảnh báo khẩn cấp cấp độ 2: Dưới 2 phút (< 120s)
          if (timeLeft <= 120) {
            if (banner) {
              banner.style.background = '#FEF2F2';
              banner.style.borderColor = '#EF4444';
            }
            timerEl.style.background = '#DC2626';
            timerEl.classList.add('timer-pulse-fast');
            if (bannerSubtext) {
              bannerSubtext.innerHTML = '<strong style="color:#DC2626">⚠️ Sắp hết hạn ưu tiên giữ chỗ mâm cơm tươi sống! Xin vui lòng đặt hàng ngay.</strong>';
            }
          } 
          // Cảnh báo cấp độ 1: Dưới 5 phút (< 300s)
          else if (timeLeft <= 300) {
            if (banner) {
              banner.style.background = '#FFFBEB';
              banner.style.borderColor = '#F59E0B';
            }
            timerEl.style.background = '#D97706';
            if (bannerSubtext) {
              bannerSubtext.textContent = 'Chỉ còn dưới 5 phút ưu tiên giữ chỗ mâm cơm trong ngày!';
            }
          }
        }
      }, 1000);
    }
  })();
  </script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
