<?php
/**
 * @var string $msg
 * @var string $msgType
 * @var string $step
 * @var string $currentAccount
 * @var string $currentName
 * @var string $demoOtpCode
 * @var bool $isLocalDev
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section auth-page-main">
  <div class="container" style="max-width:500px;margin:0 auto">
    <div class="auth-card" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:24px;padding:36px 30px;box-shadow:0 12px 36px rgba(0,0,0,0.06)">
      
      <div style="text-align:center;margin-bottom:24px">
        <div class="auth-icon-badge" style="width:58px;height:58px;margin:0 auto 12px;background:rgba(227,11,92,0.08);color:#880737;border-radius:50%;display:flex;align-items:center;justify-content:center">
          <?php if ($step === 'step2'): ?>
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
          <?php elseif ($step === 'success'): ?>
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
          <?php else: ?>
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>
          <?php endif; ?>
        </div>
        <h1 class="auth-title" style="font-size:22px;font-weight:900;color:#0F172A;margin:0 0 6px">
          <?php if ($step === 'step2'): ?>
            Xác Thực Mã OTP &amp; Đặt Mật Khẩu
          <?php elseif ($step === 'success'): ?>
            Đặt Lại Mật Khẩu Thành Công!
          <?php else: ?>
            Khôi Phục Mật Khẩu Qua OTP
          <?php endif; ?>
        </h1>
        <p class="auth-subtitle" style="font-size:13.5px;color:#64748B;margin:0;line-height:1.5">
          <?php if ($step === 'step2'): ?>
            Nhập mã OTP 6 số và mật khẩu mới để bảo vệ tài khoản của bạn.
          <?php elseif ($step === 'success'): ?>
            Mật khẩu mới của bạn đã sẵn sàng sử dụng để đăng nhập.
          <?php else: ?>
            Nhập Email hoặc Số điện thoại đã đăng ký để nhận mã xác thực OTP 6 số.
          <?php endif; ?>
        </p>
      </div>

      <!-- THÔNG BÁO HỆ THỐNG -->
      <?php if (!empty($msg)): ?>
        <div role="alert" style="background:<?= $msgType === 'success' ? '#ECFDF5' : ($msgType === 'info' ? '#FAF0F4' : '#FEF2F2') ?>;color:<?= $msgType === 'success' ? '#065F46' : ($msgType === 'info' ? '#880737' : '#991B1B') ?>;border:1px solid <?= $msgType === 'success' ? '#A7F3D0' : ($msgType === 'info' ? 'rgba(136,7,55,0.2)' : '#FECACA') ?>;border-radius:14px;padding:14px 16px;margin-bottom:20px;font-size:13.5px;line-height:1.6">
          <?= e($msg) ?>
        </div>
      <?php endif; ?>

      <!-- ===================================================================== -->
      <!-- BƯỚC 2: GIAO DIỆN NHẬP MÃ OTP 6 SỐ VÀ MẬT KHẨU MỚI                  -->
      <!-- ===================================================================== -->
      <?php if ($step === 'step2'): ?>

        <div style="background:#FAF0F4;border:1px solid rgba(136,7,55,0.18);border-radius:16px;padding:16px 20px;margin-bottom:20px;text-align:center">
          <div style="display:flex;align-items:center;justify-content:center;gap:6px;margin-bottom:6px">
            <span style="font-size:12px;font-weight:800;color:#880737;text-transform:uppercase;letter-spacing:0.8px">
              Xác Thực Bảo Mật 2 Lớp (OTP)
            </span>
          </div>
          <div style="font-size:13px;color:#374151;margin-bottom:4px">
            Mã xác thực OTP 6 chữ số đã được khởi tạo cho: <strong style="color:#2D0212"><?= e($currentAccount) ?></strong>
          </div>
          <div style="font-size:11.5px;color:#64748B">
            Mã có hiệu lực trong <strong>10 phút</strong> (tối đa 5 lần nhập sai).
          </div>
        </div>

        <form method="POST" action="forgot_password.php">
          <?= csrfField() ?>
          <input type="hidden" name="post_action" value="verify_otp_and_reset">

          <!-- Ô NHẬP MÃ OTP 6 CHỮ SỐ (DESIGNBOOKMARK 6-BOX VISUAL OTP) -->
          <div style="margin-bottom:18px">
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

            <!-- Underlying form POST input 'otp_code' 100% intact -->
            <input id="otp_code" type="hidden" name="otp_code" value="">

            <noscript>
              <input type="text" name="otp_code" required maxlength="6" pattern="[0-9]{6}" autocomplete="one-time-code" inputmode="numeric"
                     placeholder="VD: 123456"
                     style="width:100%;min-height:50px;padding:10px 14px;border:1.5px solid #CBD5E1;border-radius:12px;font-size:18px;font-weight:800;letter-spacing:6px;text-align:center;font-family:monospace;box-sizing:border-box;color:#880737">
            </noscript>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px">
              <small style="color:#64748B;font-size:12px">Nhập đúng 6 số đã nhận</small>
              <button type="submit" form="forgotResendOtpForm" style="background:none;border:none;padding:0;cursor:pointer;font-size:12px;font-weight:700;color:#E30B5C">
                ⟳ Gửi lại mã OTP
              </button>
            </div>
          </div>

          <!-- MẬT KHẨU MỚI (CHUẨN 100% DESIGNBOOKMARK PASSWORD STRENGTH) -->
          <div class="db-pw-block" style="margin-bottom:18px">
            <label for="new_password" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
              Mật khẩu mới (Tối thiểu 8 ký tự, gồm chữ &amp; số) <span style="color:#DC2626">*</span>
            </label>
            <div class="db-pw-field" style="position:relative;display:flex;align-items:center;height:50px;padding:0 6px 0 16px;border-radius:14px;background:#FFFFFF;border:1.5px solid #CBD5E1;box-shadow:0 1px 3px rgba(0,0,0,0.02);transition:border-color .2s,box-shadow .2s">
              <input id="new_password" type="password" name="new_password" required minlength="8" autocomplete="new-password" spellcheck="false"
                     placeholder="Nhập mật khẩu mới an toàn" aria-label="Mật khẩu mới" aria-describedby="forgotWord"
                     style="flex:1;min-width:0;border:none;outline:none;background:transparent;color:#0F172A;font-size:14.5px;font-weight:600;padding:0;margin:0;line-height:normal">
              <button type="button" class="db-pw-eye" id="toggleForgotNewPassword" aria-label="Hiện mật khẩu" aria-pressed="false"
                      style="width:38px;height:38px;border:none;border-radius:10px;background:transparent;color:#64748B;cursor:pointer;display:grid;place-items:center;transition:color .2s,background .2s">
                <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
                  <path class="db-lid" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                  <circle class="db-pupil" id="forgotPupil" cx="12" cy="12" r="2.8"/>
                  <path class="db-slash" id="forgotSlash" d="M4.5 4.5l15 15" style="stroke-dasharray:22;stroke-dashoffset:0;transition:stroke-dashoffset 0.24s cubic-bezier(0.2,0.8,0.2,1)"/>
                </svg>
              </button>
            </div>
            <!-- 4 Vạch nảy lò xo & Text đánh giá chuẩn DesignBookmark -->
            <div class="db-pw-bars" id="forgotBars" style="display:flex;gap:6px;margin-top:10px">
              <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
              <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
              <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
              <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
            </div>
            <div class="db-pw-foot" style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;font-size:12px;min-height:18px">
              <span class="db-pw-word" id="forgotWord" style="font-weight:800;color:#94A3B8;will-change:transform,opacity;transition:color .2s">Quá ngắn</span>
              <span class="db-pw-rules" style="color:#64748B;font-size:11.5px">8+ ký tự, gồm số & ký tự đặc biệt</span>
            </div>
          </div>

          <!-- XÁC NHẬN MẬT KHẨU MỚI -->
          <div style="margin-bottom:24px">
            <label for="confirm_password" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
              Xác nhận mật khẩu mới <span style="color:#DC2626">*</span>
            </label>
            <div style="position:relative;width:100%">
              <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password" spellcheck="false"
                     placeholder="Nhập lại chính xác mật khẩu mới"
                     class="auth-input-clean <?= ($msgType === 'error' && str_contains($msg, 'khớp')) ? 'input-error' : '' ?>"
                     style="padding-right:48px !important">
              <button type="button" id="toggleForgotConfirmPassword" aria-label="Hiện mật khẩu" aria-pressed="false"
                      style="position:absolute;right:6px;top:50%;transform:translateY(-50%);width:36px;height:36px;border:none;background:transparent;cursor:pointer;display:grid;place-items:center;color:#64748B;border-radius:10px;transition:color .2s,background .2s">
                <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
                  <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                  <circle cx="12" cy="12" r="2.8"/>
                  <path id="forgotConfirmSlash" d="M4.5 4.5l15 15" style="stroke-dasharray:22;stroke-dashoffset:0;transition:stroke-dashoffset 0.24s cubic-bezier(0.2,0.8,0.2,1)"/>
                </svg>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-primary motion-btn-spring" style="width:100%;min-height:50px;font-size:15px;font-weight:800;border-radius:14px;border:none;cursor:pointer;background:#880737;color:#fff;box-shadow:0 4px 14px rgba(136,7,55,0.3);display:flex;align-items:center;justify-content:center;gap:8px">
            <span>Xác Nhận OTP &amp; Cập Nhật Mật Khẩu</span> <span>➔</span>
          </button>

          <div style="text-align:center;margin-top:14px">
            <button type="submit" form="forgotResetFlowForm" style="background:none;border:none;padding:0;cursor:pointer;font-size:12.5px;color:#64748B">
              ← Sử dụng Email hoặc Số điện thoại khác
            </button>
          </div>
        </form>

        <form id="forgotResendOtpForm" method="POST" action="forgot_password.php" style="display:none">
          <?= csrfField() ?>
          <input type="hidden" name="post_action" value="resend_otp">
        </form>
        <form id="forgotResetFlowForm" method="POST" action="forgot_password.php" style="display:none">
          <?= csrfField() ?>
          <input type="hidden" name="post_action" value="reset_flow">
        </form>

      <!-- ===================================================================== -->
      <!-- THÀNH CÔNG: MẬT KHẨU ĐÃ ĐƯỢC ĐỔI                                      -->
      <!-- ===================================================================== -->
      <?php elseif ($step === 'success'): ?>

        <div style="text-align:center;padding:10px 0 20px">
          <div style="margin-bottom:24px;font-size:14px;color:#334155;line-height:1.6">
            Mật khẩu mới của bạn đã được cập nhật an toàn. Bây giờ bạn có thể đăng nhập và tiếp tục trải nghiệm mâm cơm tươi chuẩn vị 9 phút!
          </div>

          <a href="login.php" class="btn btn-primary motion-btn-spring" style="display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:14px 32px;background:#880737;color:#fff;border-radius:14px;text-decoration:none;font-weight:800;font-size:15px;box-shadow:0 4px 14px rgba(136,7,55,0.3)">
            <span>Đăng Nhập Ngay</span> <span>➔</span>
          </a>
        </div>

      <!-- ===================================================================== -->
      <!-- BƯỚC 1: NHẬP EMAIL HOẶC SỐ ĐIỆN THOẠI ĐỂ NHẬN OTP                     -->
      <!-- ===================================================================== -->
      <?php else: ?>

        <form method="POST" action="forgot_password.php">
          <?= csrfField() ?>
          <input type="hidden" name="post_action" value="request_otp">

          <div style="margin-bottom:20px">
            <label for="account" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
              Email hoặc Số điện thoại đăng ký <span style="color:#DC2626">*</span>
            </label>
            <input type="text" id="account" name="account" required autocomplete="username" spellcheck="false"
                   placeholder="Nhập email (@gmail.com) hoặc SĐT (10 số)"
                   value="<?= e($_POST['account'] ?? '') ?>"
                   class="auth-input-clean <?= ($msgType === 'error' && $msg !== '') ? 'input-error' : '' ?>">
            <p style="font-size:12px;color:#64748B;margin:6px 0 0 2px">Hệ thống sẽ tra cứu tài khoản và gửi mã OTP 6 số tới Gmail của bạn.</p>
          </div>

          <button type="submit" class="btn btn-primary motion-btn-spring" style="width:100%;min-height:50px;font-size:15px;font-weight:800;border-radius:14px;border:none;cursor:pointer;background:#880737;color:#fff;box-shadow:0 4px 14px rgba(136,7,55,0.3);display:flex;align-items:center;justify-content:center;gap:8px">
            <span>Nhận Mã OTP Khôi Phục</span> <span>➔</span>
          </button>
        </form>

      <?php endif; ?>

      <div style="margin-top:24px;padding-top:20px;border-top:1px solid #F1F5F9;text-align:center;font-size:13.5px;color:#64748B;display:flex;align-items:center;justify-content:center;gap:16px">
        <a href="login.php" style="color:#880737;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
          <span>← Quay lại Đăng nhập</span>
        </a>
        <span style="color:#CBD5E1">•</span>
        <a href="register.php" style="color:#E30B5C;font-weight:700;text-decoration:none">
          Tạo tài khoản mới
        </a>
      </div>

    </div>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Chỉ khởi tạo DesignBookmark Motion OTP khi đang ở Bước 2
  var otpContainer = document.getElementById('otpBoxesContainer');
  if (otpContainer && window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.initOTPBoxes === 'function') {
    var otpCtrl = window.DesignBookmarkMotion.initOTPBoxes('otpBoxesContainer', 'otp_code');
    if (otpCtrl) otpCtrl.focus(0);
  }

  // Khởi tạo DesignBookmark Motion Password Strength cho Bước 2
  if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.initPasswordStrength === 'function') {
    window.DesignBookmarkMotion.initPasswordStrength('new_password', {
      bars: '#forgotBars',
      word: '#forgotWord',
      eye: '#toggleForgotNewPassword',
      slash: '#forgotSlash',
      pupil: '#forgotPupil'
    });
  }

  // Toggle Confirm Password Eye ở Bước 2
  if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.initPasswordEyeToggle === 'function') {
    window.DesignBookmarkMotion.initPasswordEyeToggle('#toggleForgotConfirmPassword', 'confirm_password', '#forgotConfirmSlash');
  }

  // Đồng bộ và kiểm tra tính hợp lệ trước khi submit form
  var resetForm = document.querySelector('form[action="forgot_password.php"]');
  if (resetForm) {
    resetForm.addEventListener('submit', function (e) {
      var hidden = document.getElementById('otp_code');
      var actionInput = resetForm.querySelector('input[name="post_action"]');
      if (actionInput && actionInput.value === 'verify_otp_and_reset' && hidden) {
        var container = document.getElementById('otpBoxesContainer');
        if (container && container._otpController) {
          var ctrlVal = container._otpController.getValue();
          if (ctrlVal) hidden.value = ctrlVal;
        } else {
          var inputs = document.querySelectorAll('#otpBoxesContainer input');
          if (inputs.length > 0) {
            var code = '';
            inputs.forEach(function (b) { code += b.value.trim(); });
            if (code.length > 0) {
              hidden.value = code;
            }
          }
        }
        if (hidden.value.length < 6) {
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
