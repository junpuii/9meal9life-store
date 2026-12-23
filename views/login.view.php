<?php
/**
 * @var string $error
 * @var string $success
 * @var string $redirect
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section auth-page-main">
  <div class="container" style="max-width:480px;margin:0 auto">
    <div class="auth-card" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:24px;padding:36px 30px;box-shadow:0 12px 36px rgba(0,0,0,0.06)">
      
      <div style="text-align:center;margin-bottom:20px">
        <div class="auth-icon-badge" style="width:52px;height:52px;margin:0 auto 12px;background:rgba(227,11,92,0.08);color:#880737;border-radius:50%;display:flex;align-items:center;justify-content:center">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <h1 class="auth-title" style="font-size:22px;font-weight:900;color:#0F172A;margin:0 0 6px">Đăng Nhập Hệ Thống</h1>
        <p class="auth-subtitle" style="font-size:13.5px;color:#64748B;margin:0;line-height:1.5">
          <strong>9MEAL9LIFE</strong> — Mâm cơm sơ chế sẵn 9 phút nấu nhanh
        </p>
      </div>

      <?php if (!empty($infoMsg)): ?>
        <div role="alert" style="background:#EFF6FF;color:#1E40AF;border:1px solid #BFDBFE;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:13.5px;display:flex;align-items:center;gap:8px">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
          <span><?= e($infoMsg) ?></span>
        </div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div role="alert" style="background:#ECFDF5;color:#065F46;border:1px solid #A7F3D0;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:13.5px;display:flex;align-items:center;gap:8px">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          <span><?= e($success) ?></span>
        </div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
        <div role="alert" style="background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:13.5px;display:flex;align-items:center;gap:8px">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php" id="loginForm">
        <?= csrfField() ?>
        <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
        
        <!-- TÀI KHOẢN: EMAIL HOẶC SỐ ĐIỆN THOẠI -->
        <div style="margin-bottom:18px">
          <label for="username" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
            Email hoặc Số điện thoại <span style="color:#DC2626">*</span>
          </label>
          <input type="text" id="username" name="username" required autocomplete="username" spellcheck="false"
                 placeholder="Nhập email (@gmail.com) hoặc SĐT (10 số)"
                 value="<?= e($_POST['username'] ?? '') ?>"
                 class="auth-input-clean <?= ($error !== '' && (str_contains($error, 'Tài khoản') || str_contains($error, 'Thông tin'))) ? 'input-error' : '' ?>">
          <p style="font-size:12px;color:#64748B;margin:6px 0 0 2px">Bạn có thể dùng email hoặc số điện thoại đã đăng ký.</p>
        </div>

        <!-- MẬT KHẨU (CÓ EYE TOGGLE CHUẨN DESIGNBOOKMARK) -->
        <div style="margin-bottom:18px">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
            <label for="password" style="font-size:13.5px;font-weight:700;color:#1E293B;margin:0">
              Mật khẩu <span style="color:#DC2626">*</span>
            </label>
            <a href="forgot_password.php" style="font-size:12px;color:#880737;text-decoration:none;font-weight:700;min-height:36px;display:inline-flex;align-items:center;padding:0 4px" title="Bấm để nhận mã OTP lấy lại mật khẩu">Quên mật khẩu?</a>
          </div>
          <div style="position:relative;width:100%">
            <input type="password" id="password" name="password" required autocomplete="current-password" spellcheck="false"
                   placeholder="Nhập mật khẩu an toàn của bạn"
                   class="auth-input-clean <?= ($error !== '' && str_contains($error, 'Mật khẩu')) ? 'input-error' : '' ?>"
                   style="padding-right:48px !important">
            <button type="button" id="toggleLoginPassword" aria-label="Hiện mật khẩu" aria-pressed="false"
                    style="position:absolute;right:6px;top:50%;transform:translateY(-50%);width:36px;height:36px;border:none;background:transparent;cursor:pointer;display:grid;place-items:center;color:#64748B;border-radius:10px;transition:color .2s,background .2s">
              <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
                <path class="db-lid" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                <circle class="db-pupil" id="loginPupil" cx="12" cy="12" r="2.8"/>
                <path class="db-slash" id="loginSlash" d="M4.5 4.5l15 15" style="stroke-dasharray:22;stroke-dashoffset:0;transition:stroke-dashoffset 0.24s cubic-bezier(0.2,0.8,0.2,1)"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- MÃ BẢO VỆ CAPTCHA -->
        <div style="margin-bottom:22px">
          <label for="captcha" style="display:block;font-size:13px;font-weight:700;color:#1E293B;margin-bottom:6px">
            Mã bảo vệ: <strong style="color:#880737;font-size:15px"><?= e($_SESSION['login_captcha']['q'] ?? '5 + 3 = ?') ?></strong> <span style="color:#DC2626">*</span>
          </label>
          <input type="text" id="captcha" name="captcha" required inputmode="numeric" pattern="[0-9]+" autocomplete="off"
                 placeholder="Nhập kết quả phép tính"
                 class="auth-input-clean <?= ($error !== '' && str_contains($error, 'Captcha')) ? 'input-error' : '' ?>">
        </div>

        <button type="submit" class="btn btn-primary motion-btn-spring" style="width:100%;min-height:50px;font-size:15px;font-weight:700;border-radius:14px;border:none;cursor:pointer;background:#880737;color:#fff;box-shadow:0 4px 14px rgba(136,7,55,0.28);display:flex;align-items:center;justify-content:center;gap:8px">
          <span>Đăng Nhập Ngay</span> <span>➔</span>
        </button>
      </form>

      <script>
      document.addEventListener('DOMContentLoaded', function () {
        if (window.DesignBookmarkMotion) {
          window.DesignBookmarkMotion.initPasswordEyeToggle('#toggleLoginPassword', 'password', '#loginSlash', '#loginPupil');
        }
      });
      </script>

      <div style="margin-top:20px;padding-top:16px;border-top:1px solid #F1F5F9;text-align:center;font-size:13.5px;color:#64748B;display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap">
        <span>Chưa có tài khoản 9MEAL9LIFE?</span>
        <a href="register.php<?= !empty($redirect) ? '?redirect=' . urlencode($redirect) : '' ?>" style="color:#880737;font-weight:700;text-decoration:none;min-height:44px;display:inline-flex;align-items:center;padding:0 8px">Đăng ký ngay</a>
      </div>

    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
