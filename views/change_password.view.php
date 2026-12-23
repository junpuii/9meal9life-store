<?php
/**
 * @var array|null $currentUser
 * @var string $msg
 * @var string $msgType
 * @var string $page_title
 * @var string $active_page
 */

require_once __DIR__ . '/../includes/header.php';
?>

<main class="section auth-page-main" style="padding-top:40px;padding-bottom:60px">
  <div class="container" style="max-width:520px;margin:0 auto">
    
    <nav aria-label="Breadcrumb" style="font-size:13px;color:var(--text-muted);display:flex;align-items:center;gap:6px;margin-bottom:20px">
      <a href="index.php" class="breadcrumb-link" style="color:#475569;text-decoration:none">Trang Chủ</a> /
      <a href="orders.php" class="breadcrumb-link" style="color:#475569;text-decoration:none">Tài Khoản &amp; Đơn Hàng</a> /
      <strong style="color:var(--primary-dark)">Đổi Mật Khẩu</strong>
    </nav>

    <div class="auth-card" style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:20px;padding:32px 28px;box-shadow:var(--shadow-md)">
      
      <div style="text-align:center;margin-bottom:24px">
        <div class="auth-icon-badge" style="width:56px;height:56px;margin:0 auto 14px;background:rgba(227,11,92,0.08);color:#880737;border-radius:50%;display:flex;align-items:center;justify-content:center">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="7.5" cy="15.5" r="5.5"/>
            <path d="m21 2-9.6 9.6"/>
            <path d="m15.5 7.5 3 3L22 7l-3-3"/>
          </svg>
        </div>
        <h1 class="auth-title" style="font-size:24px;font-weight:900;color:#0F172A;margin:0 0 8px">Đổi Mật Khẩu Tài Khoản</h1>
        <div style="display:inline-flex;align-items:center;gap:8px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:999px;padding:5px 14px;font-size:13px;color:#475569">
          <strong style="color:#2D0212"><?= e($currentUser['name'] ?? 'Khách Hàng') ?></strong>
          <span>(<?= e($currentUser['email'] ?? '') ?>)</span>
          <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
            <span style="font-size:10.5px;font-weight:800;background:#880737;color:#fff;padding:1px 6px;border-radius:999px">Admin</span>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($msg !== ''): ?>
        <div role="alert" style="background:<?= $msgType === 'success' ? '#ECFDF5' : '#FEF2F2' ?>;color:<?= $msgType === 'success' ? '#065F46' : '#991B1B' ?>;border:1px solid <?= $msgType === 'success' ? '#A7F3D0' : '#FECACA' ?>;border-radius:12px;padding:14px 16px;margin-bottom:20px;font-size:13.5px;line-height:1.5;display:flex;align-items:flex-start;gap:10px">
          <?php if ($msgType === 'success'): ?>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;color:#059669;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
          <?php else: ?>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;color:#DC2626;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <?php endif; ?>
          <div>
            <div><?= e($msg) ?></div>
            <?php if ($msgType === 'success'): ?>
              <div style="margin-top:10px">
                <a href="orders.php" style="display:inline-block;padding:6px 14px;background:#059669;color:#fff;border-radius:8px;text-decoration:none;font-weight:700;font-size:12.5px">
                  Về Trang Quản Lý Đơn Hàng
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>

      <form method="POST" action="change_password.php" id="changePasswordForm">
        <?= csrfField() ?>

        <!-- MẬT KHẨU HIỆN TẠI -->
        <div style="margin-bottom:18px">
          <label for="current_password" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
            Mật khẩu hiện tại <span style="color:#DC2626">*</span>
          </label>
          <div style="position:relative;width:100%">
            <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                   placeholder="Nhập mật khẩu đang sử dụng"
                   class="auth-input-clean"
                   style="padding-right:48px !important">
            <button type="button" id="toggleCurrentPassword" aria-label="Hiện mật khẩu" aria-pressed="false"
                    style="position:absolute;right:6px;top:50%;transform:translateY(-50%);width:36px;height:36px;border:none;background:transparent;cursor:pointer;display:grid;place-items:center;color:#64748B;border-radius:10px;transition:color .2s,background .2s">
              <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                <circle cx="12" cy="12" r="2.8"/>
                <path id="currentSlash" d="M4.5 4.5l15 15" style="stroke-dasharray:22;stroke-dashoffset:0;transition:stroke-dashoffset 0.24s cubic-bezier(0.2,0.8,0.2,1)"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- MẬT KHẨU MỚI (CHUẨN 100% DESIGNBOOKMARK PASSWORD STRENGTH) -->
        <div class="db-pw-block" style="margin-bottom:18px">
          <label for="new_password" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
            Mật khẩu mới (tối thiểu 8 ký tự, gồm chữ &amp; số) <span style="color:#DC2626">*</span>
          </label>
          <div class="db-pw-field" style="position:relative;display:flex;align-items:center;height:50px;padding:0 6px 0 16px;border-radius:14px;background:#FFFFFF;border:1.5px solid #CBD5E1;box-shadow:0 1px 3px rgba(0,0,0,0.02);transition:border-color .2s,box-shadow .2s">
            <input id="new_password" type="password" name="new_password" required minlength="8" autocomplete="new-password" spellcheck="false"
                   placeholder="Nhập mật khẩu mới an toàn" aria-label="Mật khẩu mới" aria-describedby="changeWord"
                   style="flex:1;min-width:0;border:none;outline:none;background:transparent;color:#0F172A;font-size:14.5px;font-weight:600;padding:0;margin:0;line-height:normal">
            <button type="button" class="db-pw-eye" id="toggleNewPassword" aria-label="Hiện mật khẩu" aria-pressed="false"
                    style="width:38px;height:38px;border:none;border-radius:10px;background:transparent;color:#64748B;cursor:pointer;display:grid;place-items:center;transition:color .2s,background .2s">
              <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
                <path class="db-lid" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                <circle class="db-pupil" id="changePupil" cx="12" cy="12" r="2.8"/>
                <path class="db-slash" id="changeSlash" d="M4.5 4.5l15 15" style="stroke-dasharray:22;stroke-dashoffset:0;transition:stroke-dashoffset 0.24s cubic-bezier(0.2,0.8,0.2,1)"/>
              </svg>
            </button>
          </div>
          <!-- 4 Vạch nảy lò xo & Text đánh giá chuẩn DesignBookmark -->
          <div class="db-pw-bars" id="changeBars" style="display:flex;gap:6px;margin-top:10px">
            <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
            <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
            <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
            <i style="position:relative;flex:1;height:5px;border-radius:3px;background:rgba(15,23,42,0.08);overflow:hidden"><b style="position:absolute;left:0;top:0;bottom:0;width:0%;border-radius:3px;will-change:width;transition:background-color .25s ease"></b></i>
          </div>
          <div class="db-pw-foot" style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;font-size:12px;min-height:18px">
            <span class="db-pw-word" id="changeWord" style="font-weight:800;color:#94A3B8;will-change:transform,opacity;transition:color .2s">Quá ngắn</span>
            <span class="db-pw-rules" style="color:#64748B;font-size:11.5px">8+ ký tự, gồm số & ký tự đặc biệt</span>
          </div>
        </div>

        <!-- XÁC NHẬN MẬT KHẨU MỚI -->
        <div style="margin-bottom:24px">
          <label for="confirm_password" style="display:block;font-size:13.5px;font-weight:700;color:#1E293B;margin-bottom:6px">
            Xác nhận mật khẩu mới <span style="color:#DC2626">*</span>
          </label>
          <div style="position:relative;width:100%">
            <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password"
                   placeholder="Gõ lại chính xác mật khẩu mới"
                   class="auth-input-clean"
                   style="padding-right:48px !important">
            <button type="button" id="toggleConfirmPassword" aria-label="Hiện mật khẩu" aria-pressed="false"
                    style="position:absolute;right:6px;top:50%;transform:translateY(-50%);width:36px;height:36px;border:none;background:transparent;cursor:pointer;display:grid;place-items:center;color:#64748B;border-radius:10px;transition:color .2s,background .2s">
              <svg viewBox="0 0 24 24" style="width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round">
                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                <circle cx="12" cy="12" r="2.8"/>
                <path id="confirmSlash" d="M4.5 4.5l15 15" style="stroke-dasharray:22;stroke-dashoffset:0;transition:stroke-dashoffset 0.24s cubic-bezier(0.2,0.8,0.2,1)"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary motion-btn-spring" style="width:100%;min-height:50px;font-size:15px;font-weight:700;border-radius:14px;border:none;cursor:pointer;background:#880737;color:#fff;box-shadow:0 4px 14px rgba(136,7,55,0.28);display:flex;align-items:center;justify-content:center;gap:8px">
          <span>Cập Nhật Mật Khẩu Mới</span> <span>➔</span>
        </button>
      </form>

      <div style="margin-top:24px;padding-top:20px;border-top:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;font-size:13px">
        <a href="orders.php" style="color:#475569;text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:4px">
          ← Quay lại Đơn Hàng
        </a>
        <a href="forgot_password.php" style="color:#880737;text-decoration:none;font-weight:600">
          Quên mật khẩu cũ?
        </a>
      </div>

    </div>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.DesignBookmarkMotion) {
    window.DesignBookmarkMotion.initPasswordEyeToggle('#toggleCurrentPassword', 'current_password', '#currentSlash');
    window.DesignBookmarkMotion.initPasswordStrength('new_password', {
      bars: '#changeBars',
      word: '#changeWord',
      eye: '#toggleNewPassword',
      slash: '#changeSlash',
      pupil: '#changePupil'
    });
    window.DesignBookmarkMotion.initPasswordEyeToggle('#toggleConfirmPassword', 'confirm_password', '#confirmSlash');
  }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
