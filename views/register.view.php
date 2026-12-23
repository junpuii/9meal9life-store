<?php
/**
 * @var string $step
 * @var string $error
 * @var string $success
 * @var string $hoten
 * @var string $email
 * @var string $sdt
 * @var string $diachi
 * @var string $maskedEmail
 * @var string $demoOtpCode
 * @var bool   $isLocalDev
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section auth-page-main">
  <div class="container" style="max-width:520px;margin:0 auto">
    <div class="auth-card" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:24px;padding:36px 30px;box-shadow:0 12px 36px rgba(0,0,0,0.06)">
      
      <!-- =================================================================== -->
      <!-- BƯỚC 2: XÁC THỰC MÃ OTP 6 CHỮ SỐ GỬI QUA GMAIL                     -->
      <!-- =================================================================== -->
      <?php if ($step === 'step2_otp'): ?>

        <div style="text-align:center;margin-bottom:24px">
          <div class="auth-icon-badge" style="width:58px;height:58px;margin:0 auto 12px;background:rgba(227,11,92,0.08);color:#880737;border-radius:50%;display:flex;align-items:center;justify-content:center">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
          </div>
          <h1 class="auth-title" style="font-size:22px;font-weight:900;color:#0F172A;margin:0 0 6px">
            Xác Thực Email Đăng Ký
          </h1>
          <p class="auth-subtitle" style="font-size:13.5px;color:#64748B;margin:0;line-height:1.5">
            Nhập mã OTP 6 chữ số để kích hoạt tài khoản thành viên 9MEAL9LIFE.
          </p>
        </div>

        <?php if ($success !== ''): ?>
          <div role="alert" style="background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0;border-radius:14px;padding:12px 16px;margin-bottom:18px;font-size:13.5px;line-height:1.5;display:flex;align-items:flex-start;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
            <div><?= e($success) ?></div>
          </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
          <div role="alert" style="background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;border-radius:14px;padding:12px 16px;margin-bottom:18px;font-size:13.5px;line-height:1.5;display:flex;align-items:flex-start;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div><?= e($error) ?></div>
          </div>
        <?php endif; ?>

        <div style="background:#FAF0F4;border:1px solid rgba(136,7,55,0.18);border-radius:16px;padding:16px 20px;margin-bottom:20px;text-align:center">
          <div style="display:flex;align-items:center;justify-content:center;gap:6px;margin-bottom:4px">
            <span style="font-size:12px;font-weight:800;color:#880737;text-transform:uppercase;letter-spacing:0.8px">
              Hộp Thư Xác Thực
            </span>
          </div>
          <div style="font-size:13.5px;color:#374151;margin-bottom:4px">
            Mã OTP 6 số đã được gửi tới: <strong style="color:#880737"><?= e($maskedEmail) ?></strong>
          </div>
          <div style="font-size:12px;color:#64748B">
            Mã có hiệu lực trong <strong>5 phút</strong> (tối đa 5 lần thử).
          </div>
        </div>

        <form method="POST" action="register.php">
          <?= csrfField() ?>
          <input type="hidden" name="post_action" value="verify_register_otp">
          <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

          <div style="margin-bottom:20px">
            <label for="otp_code" style="display:block;font-size:13px;font-weight:700;color:#1E293B;margin-bottom:10px">
              Mã Xác Thực OTP (6 Chữ Số) *
            </label>

            <!-- 6 Visual Boxes Container -->
            <div id="otpBoxesContainer" class="motion-otp-container" style="margin-bottom:12px">
              <input type="text" class="motion-otp-box" inputmode="numeric" pattern="[0-9]*" maxlength="1" data-index="0" autocomplete="one-time-code" aria-label="OTP chữ số 1" style="border:1.5px solid #CBD5E1;color:#880737;background:#FFF">
              <input type="text" class="motion-otp-box" inputmode="numeric" pattern="[0-9]*" maxlength="1" data-index="1" autocomplete="off" aria-label="OTP chữ số 2" style="border:1.5px solid #CBD5E1;color:#880737;background:#FFF">
              <input type="text" class="motion-otp-box" inputmode="numeric" pattern="[0-9]*" maxlength="1" data-index="2" autocomplete="off" aria-label="OTP chữ số 3" style="border:1.5px solid #CBD5E1;color:#880737;background:#FFF">
              <input type="text" class="motion-otp-box" inputmode="numeric" pattern="[0-9]*" maxlength="1" data-index="3" autocomplete="off" aria-label="OTP chữ số 4" style="border:1.5px solid #CBD5E1;color:#880737;background:#FFF">
              <input type="text" class="motion-otp-box" inputmode="numeric" pattern="[0-9]*" maxlength="1" data-index="4" autocomplete="off" aria-label="OTP chữ số 5" style="border:1.5px solid #CBD5E1;color:#880737;background:#FFF">
              <input type="text" class="motion-otp-box" inputmode="numeric" pattern="[0-9]*" maxlength="1" data-index="5" autocomplete="off" aria-label="OTP chữ số 6" style="border:1.5px solid #CBD5E1;color:#880737;background:#FFF">
            </div>

            <!-- Underlying form POST input -->
            <input id="otp_code" type="hidden" name="otp_code" value="">

            <noscript>
              <input type="text" name="otp_code" required maxlength="6" pattern="[0-9]{6}" autocomplete="one-time-code" inputmode="numeric"
                     placeholder="VD: 123456"
                     style="width:100%;min-height:50px;padding:10px 14px;border:1.5px solid #CBD5E1;border-radius:12px;font-size:18px;font-weight:800;letter-spacing:6px;text-align:center;font-family:monospace;box-sizing:border-box;color:#880737">
            </noscript>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
              <small style="color:#64748B;font-size:12px">Nhập đủ 6 số nhận từ Gmail</small>
              <button type="submit" form="regResendOtpForm" style="background:none;border:none;padding:0;cursor:pointer;font-size:12px;font-weight:700;color:#E30B5C">
                ⟳ Gửi lại mã OTP
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary motion-btn-spring" style="width:100%;min-height:50px;font-size:15px;font-weight:800;border-radius:14px;border:none;cursor:pointer;background:#880737;color:#fff;box-shadow:0 4px 14px rgba(136,7,55,0.3);display:flex;align-items:center;justify-content:center;gap:8px">
            <span>Xác Nhận OTP &amp; Kích Hoạt Tài Khoản</span> <span>➔</span>
          </button>

          <div style="text-align:center;margin-top:16px">
            <button type="submit" form="regEditInfoForm" style="background:none;border:none;padding:0;cursor:pointer;font-size:12.5px;color:#64748B">
              ← Chỉnh sửa thông tin đăng ký
            </button>
          </div>
        </form>

        <form id="regResendOtpForm" method="POST" action="register.php" style="display:none">
          <?= csrfField() ?>
          <input type="hidden" name="post_action" value="resend_otp">
        </form>
        <form id="regEditInfoForm" method="POST" action="register.php" style="display:none">
          <?= csrfField() ?>
          <input type="hidden" name="post_action" value="edit_info">
        </form>

      <!-- =================================================================== -->
      <!-- BƯỚC 1: BIỂU MẪU ĐIỀN THÔNG TIN ĐĂNG KÝ                           -->
      <!-- =================================================================== -->
      <?php else: ?>

        <div style="text-align:center;margin-bottom:20px">
          <div class="auth-icon-badge" style="width:52px;height:52px;margin:0 auto 12px;background:rgba(227,11,92,0.08);color:#880737;border-radius:50%;display:flex;align-items:center;justify-content:center">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
          </div>
          <h1 class="auth-title" style="font-size:22px;font-weight:900;color:#0F172A;margin:0 0 6px">Tạo Tài Khoản Mới</h1>
          <p class="auth-subtitle" style="font-size:13.5px;color:#64748B;margin:0;line-height:1.5">
            Nhận ngay voucher giảm 20.000đ cho đơn hàng mâm cơm đầu tiên!
          </p>
        </div>

        <?php if ($error !== ''): ?>
          <div role="alert" style="background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:13.5px;display:flex;align-items:center;gap:8px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span><?= e($error) ?></span>
          </div>
        <?php endif; ?>

        <form method="POST" action="register.php" class="auth-register-form">
          <?= csrfField() ?>
          <input type="hidden" name="post_action" value="submit_form">
          <input type="hidden" name="redirect" value="<?= e($redirect) ?>">

          <!-- HỌ VÀ TÊN -->
          <div style="margin-bottom:18px">
            <label for="hoten" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
              Họ và Tên <span style="color:#DC2626">*</span>
            </label>
            <input type="text" id="hoten" name="hoten" required autocomplete="name" spellcheck="false"
                   placeholder="Ví dụ: Nguyễn Văn An"
                   value="<?= e($hoten) ?>"
                   class="auth-input-clean <?= ($error !== '' && str_contains($error, 'Họ và tên')) ? 'input-error' : '' ?>">
          </div>

          <!-- ĐỊA CHỈ EMAIL -->
          <div style="margin-bottom:18px">
            <label for="email" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
              Địa chỉ Email (@gmail.com) <span style="color:#DC2626">*</span>
            </label>
            <input type="email" id="email" name="email" required autocomplete="email" spellcheck="false"
                   pattern="[a-zA-Z0-9._%+-]+@(gmail\.com|9meal9life\.vn)" title="Chỉ chấp nhận email @gmail.com thật"
                   placeholder="Ví dụ: yourname@gmail.com"
                   value="<?= e($email) ?>"
                   class="auth-input-clean <?= ($error !== '' && (str_contains($error, 'Email') || str_contains($error, 'hộp thư'))) ? 'input-error' : '' ?>">
            <p style="font-size:12px;color:#64748B;margin:6px 0 0 2px">Email chính thức (@gmail.com) để nhận mã OTP kích hoạt tài khoản.</p>
          </div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px">
            <!-- SỐ ĐIỆN THOẠI -->
            <div>
              <label for="sdt" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
                Số điện thoại <span style="color:#DC2626">*</span>
              </label>
              <input type="tel" id="sdt" name="sdt" required inputmode="tel" autocomplete="tel" spellcheck="false"
                     pattern="^(0[35789])[0-9]{8}$" title="10 chữ số nhà mạng Việt Nam"
                     placeholder="Ví dụ: 0912345678"
                     value="<?= e($sdt) ?>"
                     class="auth-input-clean <?= ($error !== '' && str_contains($error, 'thoại')) ? 'input-error' : '' ?>">
              <p style="font-size:11.5px;color:#64748B;margin:5px 0 0 2px">10 số (Viettel, Mobi...)</p>
            </div>
            <!-- ĐỊA CHỈ -->
            <div>
              <label for="diachi" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
                Địa chỉ nhận hàng
              </label>
              <input type="text" id="diachi" name="diachi" autocomplete="street-address" spellcheck="false"
                     placeholder="Số nhà, đường, quận..."
                     value="<?= e($diachi) ?>"
                     class="auth-input-clean">
            </div>
          </div>

          <!-- MẬT KHẨU (CHUẨN 100% DESIGNBOOKMARK PASSWORD STRENGTH) -->
          <div class="db-pw-block" style="margin-bottom:18px">
            <label for="password" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
              Mật khẩu <span style="color:#DC2626">*</span>
            </label>
            <div class="db-pw-field" style="position:relative;display:flex;align-items:center;height:50px;padding:0 6px 0 16px;border-radius:14px;background:#FFFFFF;border:1.5px solid #CBD5E1;box-shadow:0 1px 3px rgba(0,0,0,0.02);transition:border-color .2s,box-shadow .2s">
              <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" spellcheck="false"
                     placeholder="Tối thiểu 8 ký tự (gồm chữ & số)" aria-label="Mật khẩu" aria-describedby="regWord"
                     style="flex:1;min-width:0;border:none;outline:none;background:transparent;color:#0F172A;font-size:14.5px;font-weight:600;padding:0;margin:0;line-height:normal">
              <button type="button" class="db-pw-eye" id="toggleRegPassword" aria-label="Hiện mật khẩu" aria-pressed="false"
                      style="width:38px;height:38px;border:none;border-radius:10px;background:transparent;color:#64748B;cursor:pointer;display:grid;place-items:center;transition:color .2s,background .2s">
                <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
                  <path class="db-lid" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                  <circle class="db-pupil" id="regPupil" cx="12" cy="12" r="2.8"/>
                  <path class="db-slash" id="regSlash" d="M4.5 4.5l15 15" style="stroke-dasharray:22;stroke-dashoffset:0;transition:stroke-dashoffset 0.24s cubic-bezier(0.2,0.8,0.2,1)"/>
                </svg>
              </button>
            </div>
            <!-- 4 Vạch nảy lò xo & Text đánh giá chuẩn DesignBookmark -->
            <div class="db-pw-bars" id="regBars" style="display:flex;gap:6px;margin-top:10px">
              <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
              <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
              <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
              <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
            </div>
            <div class="db-pw-foot" style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;font-size:12px;min-height:18px">
              <span class="db-pw-word" id="regWord" style="font-weight:800;color:#94A3B8;will-change:transform,opacity;transition:color .2s">Quá ngắn</span>
              <span class="db-pw-rules" style="color:#64748B;font-size:11.5px">8+ ký tự, gồm số & ký tự đặc biệt</span>
            </div>
          </div>

          <!-- NHẬP LẠI MẬT KHẨU -->
          <div style="margin-bottom:18px">
            <label for="confirm_password" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
              Nhập lại mật khẩu <span style="color:#DC2626">*</span>
            </label>
            <div style="position:relative;width:100%">
              <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password" spellcheck="false"
                     placeholder="Nhập lại chính xác mật khẩu"
                     class="auth-input-clean <?= ($error !== '' && str_contains($error, 'khớp')) ? 'input-error' : '' ?>"
                     style="padding-right:48px !important">
              <button type="button" id="toggleRegConfirmPassword" aria-label="Hiện mật khẩu" aria-pressed="false"
                      style="position:absolute;right:6px;top:50%;transform:translateY(-50%);width:36px;height:36px;border:none;background:transparent;cursor:pointer;display:grid;place-items:center;color:#64748B;border-radius:10px;transition:color .2s,background .2s">
                <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
                  <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                  <circle cx="12" cy="12" r="2.8"/>
                  <path id="regConfirmSlash" d="M4.5 4.5l15 15" style="stroke-dasharray:22;stroke-dashoffset:0;transition:stroke-dashoffset 0.24s cubic-bezier(0.2,0.8,0.2,1)"/>
                </svg>
              </button>
            </div>
          </div>

          <!-- MÃ BẢO VỆ -->
          <div style="margin-bottom:24px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
              <label for="captcha" style="font-size:13px;font-weight:700;color:#1E293B">
                Mã bảo vệ: <strong style="color:#880737;font-size:15px"><?= e($_SESSION['reg_captcha']['q'] ?? '12 + 15 = ?') ?></strong> <span style="color:#DC2626">*</span>
              </label>
              <a href="register.php?refresh_captcha=1" style="font-size:12px;color:#880737;text-decoration:none;display:inline-flex;align-items:center;gap:4px" title="Đổi mã bảo vệ khác">
                <span>⟳ Đổi mã khác</span>
              </a>
            </div>
            <input type="text" id="captcha" name="captcha" required inputmode="numeric" pattern="[0-9]+" autocomplete="off"
                   placeholder="Nhập kết quả phép tính"
                   class="auth-input-clean">
          </div>

          <button type="submit" class="btn btn-primary motion-btn-spring" style="width:100%;min-height:50px;font-size:15px;font-weight:700;border-radius:14px;border:none;cursor:pointer;background:#880737;color:#fff;box-shadow:0 4px 14px rgba(136,7,55,0.28);display:flex;align-items:center;justify-content:center;gap:8px">
            <span>Tiếp Tục Nhận Mã OTP Gmail</span> <span>➔</span>
          </button>
        </form>

        <div style="margin-top:24px;padding-top:20px;border-top:1px solid #F1F5F9;text-align:center;font-size:13.5px;color:#64748B;display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap">
          <span>Đã có tài khoản 9MEAL9LIFE?</span>
          <a href="login.php" style="color:#880737;font-weight:700;text-decoration:none;min-height:48px;display:inline-flex;align-items:center;padding:0 10px">Đăng nhập</a>
        </div>

      <?php endif; ?>

    </div>
  </div>
</main>

<script>
function fillLocalOtp(code) {
  var digits = String(code || '').replace(/\D/g, '').slice(0, 6);
  var container = document.getElementById('otpBoxesContainer');
  if (container && container._otpController) {
    container._otpController.setValue(digits);
  } else {
    var hidden = document.getElementById('otp_code');
    if (hidden) hidden.value = digits;
    var inputs = container ? container.querySelectorAll('input') : [];
    inputs.forEach(function (inp, idx) { inp.value = digits.charAt(idx) || ''; });
  }
}

document.addEventListener('DOMContentLoaded', function () {
  // BƯỚC 2: Khởi tạo OTP 6-code Component (DesignBookmark Motion #db-otp-code)
  var otpContainer = document.getElementById('otpBoxesContainer');
  if (otpContainer && window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.initOTPBoxes === 'function') {
    var otpCtrl = window.DesignBookmarkMotion.initOTPBoxes('otpBoxesContainer', 'otp_code');
    if (otpCtrl) otpCtrl.focus(0);
  }

  // =========================================================================
  // DESIGNBOOKMARK MOTION: PASSWORD STRENGTH COMPONENT (100% CHUẨN GỐC)
  // =========================================================================
  if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.initPasswordStrength === 'function') {
    window.DesignBookmarkMotion.initPasswordStrength('password', {
      bars: '#regBars',
      word: '#regWord',
      eye: '#toggleRegPassword',
      slash: '#regSlash',
      pupil: '#regPupil'
    });
  }

  // Toggle Confirm Password Eye
  if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.initPasswordEyeToggle === 'function') {
    window.DesignBookmarkMotion.initPasswordEyeToggle('#toggleRegConfirmPassword', 'confirm_password', '#regConfirmSlash');
  }

  var form = document.querySelector('form[action="register.php"]');
  if (form) {
    form.addEventListener('submit', function (e) {
      var actionInput = form.querySelector('input[name="post_action"]');
      if (actionInput && actionInput.value === 'verify_register_otp') {
        var hidden = document.getElementById('otp_code');
        var container = document.getElementById('otpBoxesContainer');
        if (container && container._otpController) {
          var ctrlVal = container._otpController.getValue();
          if (ctrlVal && hidden) hidden.value = ctrlVal;
        } else {
          var inputs = document.querySelectorAll('#otpBoxesContainer input');
          if (inputs.length > 0) {
            var code = '';
            inputs.forEach(function (b) { code += b.value.trim(); });
            if (code.length > 0 && hidden) hidden.value = code;
          }
        }
        if (!hidden || hidden.value.length < 6) {
          e.preventDefault();
          if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.shake === 'function') {
            window.DesignBookmarkMotion.shake('#otpBoxesContainer');
          }
          if (container && container._otpController) {
            container._otpController.focus();
          }
        }
      }
    });
  }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
