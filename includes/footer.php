<?php
// =============================================================================
// FILE: includes/footer.php - CHÂN TRANG 4 CỘT LUXURY & FLOATING AI CHEF 2026
// =============================================================================
require_once __DIR__ . '/../config/database.php';

/**
 * Khai báo biến toàn cục & PHPDoc an toàn 100% cho VS Code Intelephense & PHP 8.x
 * @var array|null $currentUser
 * @var int $cartCount
 * @var string $active_page
 */
global $currentUser, $cartCount, $active_page;
if (!isset($currentUser)) {
  $currentUser = function_exists('getCurrentUser') ? getCurrentUser() : null;
}
if (!isset($cartCount)) {
  $cartCount = function_exists('getCartCount') ? getCartCount() : 0;
}
if (!isset($active_page)) {
  $active_page = '';
}

$isStandalone = !defined('SITE_HEADER_LOADED');
?>
<?php if ($isStandalone): ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>9MEAL9LIFE - Chân Trang Chuyên Nghiệp</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='50' fill='%23E30B5C'/%3E%3Ctext y='.72em' x='50%25' text-anchor='middle' font-size='60' fill='white'%3E9M%3C/text%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
  <link rel="stylesheet" href="../css/motion.css?v=<?= filemtime(__DIR__ . '/../css/motion.css') ?>">
  <link rel="stylesheet" href="../css/site-experience.css?v=<?= filemtime(__DIR__ . '/../css/site-experience.css') ?>">
</head>
<body style="background:#0F172A;min-height:100vh;display:flex;flex-direction:column;justify-content:flex-end">
<?php endif; ?>
  <!-- CHÂN TRANG 4 CỘT ĐẲNG CẤP (ORGANIC BENTO LUXURY) -->
  <footer>
    <div class="container">
      <div class="footer-4col">
        
        <!-- CỘT 1: THƯƠNG HIỆU & TIÊU CHUẨN AN TOÀN -->
        <div class="footer-col">
          <div style="display:inline-flex;align-items:center;gap:10px;font-size:22px;font-weight:900;margin-bottom:14px">
            <div class="brand-logo-icon" style="width:38px;height:38px;border-radius:10px;background:#3A0217;border:1px solid rgba(227,11,92,0.35);display:flex;align-items:center;justify-content:center">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color:#E30B5C">
                <path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12A10 10 0 0 1 12 2z"/>
                <path d="M12 6v6l4 2"/>
              </svg>
            </div>
            <span style="letter-spacing:-0.5px"><span style="color:#FFFFFF">9MEAL</span><span style="color:#E30B5C">9LIFE</span></span>
          </div>
          <p style="font-size:14.5px;line-height:1.6;color:#94A3B8;max-width:480px;margin-bottom:18px">
            Hệ thống siêu thị bán lẻ thực phẩm tươi sống thái sẵn, ướp kèm sốt độc quyền, đóng gói khay sạch sẽ. 9 phút bật bếp có ngay mâm cơm chuẩn vị gia đình.
          </p>
          
        </div>

        <!-- CỘT 2: DANH MỤC SẢN PHẨM NỔI BẬT -->
        <div class="footer-col">
          <h4>Danh Mục Nổi Bật</h4>
          <ul>
            <li><a href="products.php?cat=1">Mâm Cơm Gia Đình </a></li>
            <li><a href="products.php?cat=2">Thịt Bò &amp; Heo Tươi Sống </a></li>
            <li><a href="products.php?cat=3">Hải Sản Tươi Sống Biển Sạch </a></li>
            <li><a href="products.php?cat=sot">Sốt Ướp &amp; Nước Cốt Độc Quyền </a></li>
            <li><a href="fridge.php">Tủ Lạnh AI</a></li>
          </ul>
        </div>

        <!-- CỘT 3: HỖ TRỢ & THEO DÕI ĐƠN HÀNG -->
        <div class="footer-col">
          <h4>Hỗ Trợ Khách Hàng</h4>
          <ul>
            <li><a href="blog.php">Cẩm Nang 9 Phút Nấu Nhanh</a></li>
            <li><a href="orders.php">Tra Cứu Tiến Độ Đơn Hàng</a></li>
            <li><a href="wishlist.php">Danh Sách Món Yêu Thích</a></li>
            <li><a href="contact.php">Góp Ý &amp; Đánh Giá Dịch Vụ</a></li>
            <li><a href="contact.php#vietqr-guide">Hướng Dẫn Thanh Toán VietQR</a></li>
          </ul>
        </div>

        <!-- CỘT 4: LIÊN HỆ & KẾT NỐI -->
        <div class="footer-col">
          <h4>Liên Hệ &amp; Vận Hành</h4>
          <p style="font-size:13.5px;color:#CBD5E1;line-height:1.65;margin-bottom:14px">
            Hà Nội: 123 Cầu Giấy • TP.HCM: 45 Nguyễn Đình Chiểu, Q.3<br>
            Hotline: <a href="tel:0123456789" class="footer-tel" style="color:#F59E0B;font-weight:800;display:inline-flex;align-items:center;min-height:44px">0123 456 789</a><br>
            Mở cửa: <strong>07:30 – 21:00</strong> (T2 – CN)
          </p>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="https://facebook.com" target="_blank" rel="noopener" class="footer-social-pill">Facebook</a>
            <a href="https://tiktok.com" target="_blank" rel="noopener" class="footer-social-pill">TikTok</a>
            <a href="https://zalo.me" target="_blank" rel="noopener" class="footer-social-pill">Zalo OA</a>
          </div>
        </div>

      </div>

      <!-- DÒNG BẢN QUYỀN VÀ LINK ADMIN (AN TOÀN TUYỆT ĐỐI, KHÔNG ĐÈ NÚT FLOATING) -->
      <div class="footer-bottom-bar">
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px 16px;max-width:calc(100% - 180px)">
          <span>© <?= date('Y') ?> <strong>9MEAL9LIFE STORE</strong> — Nền Tảng Bán Lẻ Thực Phẩm Sơ Chế Sẵn &amp; Trợ Lý Bếp Trưởng AI.</span>
        </div>
      </div>
    </div>
  </footer>

  <!-- MOBILE BOTTOM THUMB NAVIGATION (ANTI-BREAK LAW 4) -->
  <nav class="mobile-bottom-dock" aria-label="Điều hướng nhanh di động">
    <a href="index.php" class="dock-btn <?= ($active_page === 'home') ? 'active' : '' ?>" onclick="playAudioClick()">
      <span class="dock-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
      <span class="dock-label">Trang Chủ</span>
    </a>
    <a href="products.php" class="dock-btn <?= ($active_page === 'products') ? 'active' : '' ?>" onclick="playAudioClick()">
      <span class="dock-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg></span>
      <span class="dock-label">Cửa Hàng</span>
    </a>
    <a href="fridge.php" class="dock-btn <?= ($active_page === 'fridge') ? 'active' : '' ?>" onclick="playAudioPop()">
      <span class="dock-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="4" y1="10" x2="20" y2="10"/><line x1="9" y1="6" x2="9" y2="7"/><line x1="9" y1="14" x2="9" y2="16"/></svg></span>
      <span class="dock-label">Tủ Lạnh AI</span>
    </a>
    <a href="cart.php" class="dock-btn <?= ($active_page === 'cart') ? 'active' : '' ?>" id="mobileDockCartBtn" onclick="playAudioPop()">
      <span class="dock-icon" style="position:relative">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <span class="dock-badge cart-badge-num<?= ($cartCount > 0) ? '' : ' is-empty' ?>" id="dockCartCount" style="<?= ($cartCount > 0) ? '' : 'display:none' ?>"><?= $cartCount ?></span>
      </span>
      <span class="dock-label">Giỏ Hàng</span>
    </a>
    <a href="<?= $currentUser ? ($currentUser['role'] === 'admin' ? 'admin.php' : 'orders.php') : 'login.php' ?>" class="dock-btn <?= in_array($active_page, ['login', 'account', 'orders', 'admin']) ? 'active' : '' ?>" onclick="playAudioClick()">
      <span class="dock-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
      <span class="dock-label"><?= $currentUser ? 'Tài Khoản' : 'Đăng Nhập' ?></span>
    </a>
  </nav>

  <?php if (!in_array($active_page ?? '', ['login', 'register', 'forgot_password'], true)): ?>
  <!-- FLOATING CONCIERGE PILL BẾP TRƯỞNG 9MEAL -->
  <div class="ai-chef-floating" id="aiChefFloating">
    <button type="button" class="btn-chef-trigger" id="btnOpenAIChef" aria-label="Hỏi Bếp Trưởng 9MEAL" title="Hỏi Bếp Trưởng 9MEAL">
      <span class="chef-icon" aria-hidden="true">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/><line x1="6" y1="17" x2="18" y2="17"/></svg>
      </span>
      <span class="chef-label">Hỏi Bếp Trưởng</span>
    </button>
  </div>

  <!-- MODAL YÊU CẦU ĐĂNG NHẬP / ĐĂNG KÝ (9MEAL9LIFE LUXURY GUEST LOCK) -->
  <div class="auth-prompt-overlay" id="authPromptModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="authPromptTitle">
    <div class="auth-prompt-card">
      <button type="button" class="auth-prompt-close" onclick="closeAuthPromptModal()" aria-label="Đóng cửa sổ">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>

      <div class="auth-prompt-badge">
        <span class="auth-prompt-icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
        </span>
        <span class="auth-prompt-tag">ĐẶC QUYỀN THÀNH VIÊN 9MEAL9LIFE</span>
      </div>

      <h3 class="auth-prompt-title" id="authPromptTitle">Đăng Nhập Để Tiếp Tục</h3>

      <p class="auth-prompt-desc">
        Bạn đang ở chế độ xem thử. Vui lòng đăng nhập hoặc tạo tài khoản mới để 
        <strong id="authPromptActionName" style="color:var(--c-raspberry-cta, #E30B5C)">thực hiện thao tác này</strong>, 
        lưu món tươi và tận hưởng trọn vẹn dịch vụ bữa cơm 9 phút chuẩn vị Bếp Trưởng.
      </p>

      <div class="auth-prompt-actions">
        <a href="login.php" id="authPromptLoginBtn" class="auth-prompt-btn-primary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
          <span>Đăng Nhập Ngay</span>
        </a>

        <a href="register.php" id="authPromptRegisterBtn" class="auth-prompt-btn-secondary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="8.5" cy="7" r="4"/>
            <line x1="20" y1="8" x2="20" y2="14"/>
            <line x1="23" y1="11" x2="17" y2="11"/>
          </svg>
          <span>Đăng Ký Tài Khoản</span>
        </a>
      </div>

      <div class="auth-prompt-footer">
        <button type="button" class="auth-prompt-dismiss" onclick="closeAuthPromptModal()">
          <span>Tiếp tục lướt xem món ăn</span>
        </button>
      </div>
    </div>
  </div>

  <style>
  .auth-prompt-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(15, 23, 42, 0.68);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.28s;
  }
  .auth-prompt-overlay.is-active {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
  }
  .auth-prompt-card {
    position: relative;
    width: 100%;
    max-width: 450px;
    background: #FFFFFF;
    border-radius: 28px;
    padding: 36px 30px 28px;
    box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.28), 0 0 0 1px rgba(226, 232, 240, 0.9);
    text-align: center;
    transform: scale(0.92) translateY(12px);
    transition: transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  .auth-prompt-overlay.is-active .auth-prompt-card {
    transform: scale(1) translateY(0);
  }
  .auth-prompt-close {
    position: absolute;
    top: 18px;
    right: 18px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid #E2E8F0;
    background: #F8FAFC;
    color: #64748B;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .auth-prompt-close:hover {
    background: #F1F5F9;
    color: #0F172A;
    transform: rotate(90deg);
  }
  .auth-prompt-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #FAF0F4;
    border: 1px solid rgba(136, 7, 55, 0.15);
    padding: 6px 14px;
    border-radius: 9999px;
    margin-bottom: 18px;
  }
  .auth-prompt-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #880737;
  }
  .auth-prompt-tag {
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.6px;
    color: #880737;
    text-transform: uppercase;
  }
  .auth-prompt-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 23px;
    font-weight: 900;
    color: #0F172A;
    margin: 0 0 10px;
    line-height: 1.3;
  }
  .auth-prompt-desc {
    font-size: 14px;
    color: #64748B;
    line-height: 1.6;
    margin: 0 0 24px;
  }
  .auth-prompt-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .auth-prompt-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 50px;
    background: linear-gradient(135deg, #880737 0%, #A20D45 100%);
    color: #FFFFFF !important;
    font-weight: 800;
    font-size: 15px;
    border-radius: 14px;
    text-decoration: none;
    box-shadow: 0 8px 20px rgba(136, 7, 55, 0.25);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .auth-prompt-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 26px rgba(136, 7, 55, 0.35);
  }
  .auth-prompt-btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 48px;
    background: #FFFFFF;
    color: #0F172A !important;
    border: 1.5px solid #CBD5E1;
    font-weight: 700;
    font-size: 14.5px;
    border-radius: 14px;
    text-decoration: none;
    transition: all 0.2s ease;
  }
  .auth-prompt-btn-secondary:hover {
    border-color: #880737;
    color: #880737 !important;
    background: #FAF0F4;
  }
  .auth-prompt-footer {
    margin-top: 16px;
  }
  .auth-prompt-dismiss {
    background: transparent;
    border: none;
    color: #94A3B8;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    padding: 6px 12px;
    transition: color 0.2s ease;
  }
  .auth-prompt-dismiss:hover {
    color: #475569;
    text-decoration: underline;
  }
  </style>

  <!-- MODAL BẾP TRƯỞNG 9MEAL (EDITORIAL CONCIERGE) -->
  <div class="ai-chatbox-modal" id="aiChefChatModal" aria-hidden="true">
    <div class="chef-ed-head">
      <div class="chef-ed-id">
        <div class="chef-ed-avatar" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M6 13.87A4 4 0 0 1 7.41 6a5.11 5.11 0 0 1 1.05-1.54 5 5 0 0 1 7.08 0A5.11 5.11 0 0 1 16.59 6 4 4 0 0 1 18 13.87V21H6Z"/><line x1="6" y1="17" x2="18" y2="17"/></svg>
        </div>
        <div>
          <div class="chef-ed-name">Bếp Trưởng 9MEAL</div>
          <div class="chef-ed-sub">Tư vấn mâm cơm &amp; định lượng 9 phút</div>
        </div>
      </div>
      <div class="chef-ed-head-actions">
        <button type="button" id="btnResetAIChef" class="chef-ed-close" onclick="resetAIChefConversation()" aria-label="Bắt đầu cuộc trò chuyện mới" title="Cuộc trò chuyện mới">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
        </button>
        <button type="button" id="btnCloseAIChef" class="chef-ed-close" aria-label="Đóng hộp trò chuyện" title="Đóng (ESC)">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
    </div>

    <!-- KHUNG CHAT LỊCH SỬ + GỢI Ý NHANH XẾP DỌC MỀM -->
    <div id="aiChefMessages" class="chef-ed-body" aria-live="polite">
      <div class="msg ai ai-stream-bubble is-settled" style="max-width:90%">
        <p class="stream-text">Chào bạn! Hôm nay bạn muốn nấu nhanh <strong>mâm cơm gia đình 9 phút</strong>, chọn set <strong>Eat Clean</strong> nhẹ bụng hay cần phối sốt ướp cho món sẵn có?</p>
      </div>

      <div class="quick-pills-bar chef-ed-prompts">
        <div class="chef-ed-prompts-label">Gợi ý nhanh</div>
        <button type="button" class="chef-ed-prompt-row" onclick="askAIChef('Gợi ý mâm cơm gia đình 3 món nấu trong 9 phút')">
          <span>Gợi ý mâm cơm gia đình nấu trong 9 phút</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </button>
        <button type="button" class="chef-ed-prompt-row" onclick="askAIChef('Tư vấn thực đơn Eat Clean giảm mỡ dưới 500 Kcal')">
          <span>Thực đơn Eat Clean khoảng 500 kcal</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </button>
        <button type="button" class="chef-ed-prompt-row" onclick="askAIChef('Cách bảo quản túi đá gel & sốt ướp 9MEAL trong ngăn mát?')">
          <span>Cách bảo quản túi đá gel &amp; sốt ướp</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </button>
      </div>
    </div>

    <!-- Ô NHẬP TIN NHẮN LIỀN KHỐI (UNIFIED PILL COMPOSER) -->
    <div id="aiChefVoiceStatus" class="ai-voice-status" role="status" aria-live="polite"></div>
    <form id="aiChefForm" class="chef-ed-foot" onsubmit="handleAIChefSubmit(event)">
      <div class="chef-ed-composer">
        <input type="text" id="aiChefInput" class="chef-ed-input" placeholder="Nhắn cho Bếp Trưởng..." autocomplete="off">
        <button type="button" id="btnAIChefVoice" class="ai-voice-button chef-ed-mic" aria-label="Nhập câu hỏi bằng giọng nói" aria-pressed="false" title="Nhập bằng giọng nói">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="22"/></svg>
        </button>
        <button type="submit" id="btnSendAIChef" class="chef-ed-send" aria-label="Gửi tin nhắn">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
        </button>
      </div>
    </form>
  </div>
  <?php endif; ?>

  <!-- CONTAINER THÔNG BÁO TOAST THÊM GIỎ HÀNG -->
  <div id="cartToastContainer"></div>

  <!-- SCRIPTS HỆ THỐNG TOÀN TRÌNH: SOUND, COMMAND PALETTE, AI CHAT, AJAX CART -->
  <script>
  // ---------- 0. MODAL AUTH PROMPT CONTROLLER (GUEST RESTRICTION) ----------
  window.openAuthPromptModal = function(actionDesc, targetRedirect) {
    const modal = document.getElementById('authPromptModal');
    if (!modal) return;
    const actionEl = document.getElementById('authPromptActionName');
    if (actionEl && actionDesc) {
      actionEl.textContent = actionDesc;
    }
    const currentUrl = targetRedirect || (window.location.pathname + window.location.search);
    const loginBtn = document.getElementById('authPromptLoginBtn');
    const registerBtn = document.getElementById('authPromptRegisterBtn');
    if (loginBtn) {
      loginBtn.href = 'login.php?redirect=' + encodeURIComponent(currentUrl);
    }
    if (registerBtn) {
      registerBtn.href = 'register.php?redirect=' + encodeURIComponent(currentUrl);
    }
    modal.classList.add('is-active');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (typeof playAudioPop === 'function') {
      playAudioPop();
    }
  };

  window.closeAuthPromptModal = function() {
    const modal = document.getElementById('authPromptModal');
    if (!modal) return;
    modal.classList.remove('is-active');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  };

  // Đóng modal bằng phím ESC hoặc click ra ngoài nền mờ
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      const modal = document.getElementById('authPromptModal');
      if (modal && modal.classList.contains('is-active')) {
        closeAuthPromptModal();
      }
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
    const authModalEl = document.getElementById('authPromptModal');
    if (authModalEl) {
      authModalEl.addEventListener('click', function(e) {
        if (e.target === authModalEl) {
          closeAuthPromptModal();
        }
      });
    }
  });

  // GLOBAL GUEST ACTION INTERCEPTOR (Chưa đăng nhập chỉ lướt xem được, bấm thao tác yêu cầu đăng nhập)
  if (!window.IS_LOGGED_IN) {
    document.addEventListener('click', function(e) {
      // Bỏ qua nếu đang thao tác trong chính modal auth prompt hoặc liên kết điều hướng login/register/logout/quên pass
      if (e.target.closest('#authPromptModal, a[href*="login.php"], a[href*="register.php"], a[href*="forgot_password.php"], a[href*="logout.php"]')) {
        return;
      }

      // 1. Thêm giỏ hàng / Mua món / Combo
      const cartBtn = e.target.closest(
        '.btn-quick-add, .btn-add-cart, button[onclick*="quickAddToCart"], ' +
        '#btnAddToCart, #btnBatchAddCockpit, .btn-cockpit-submit, ' +
        'button[onclick*="addCurrentTrayToCart"], button[onclick*="addToCart"], ' +
        'button[onclick*="addToCartBatch"], button[onclick*="addRecipeToCart"], ' +
        '.btn-addon-add, #btnDetailSubmit, #stickyDetailSubmit, ' +
        'button[onclick*="triggerStickyAddToCart"], button[onclick*="submitBundleToCart"], ' +
        'button[onclick*="addPairToCart"], .pc-btn-add'
      );
      if (cartBtn) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        window.openAuthPromptModal('thêm món ăn vào giỏ hàng');
        return false;
      }

      // 2. Yêu thích / Thả tim (Wishlist)
      const wishlistBtn = e.target.closest(
        '.btn-wishlist, .btn-wishlist-toggle, button[onclick*="toggleWishlist"], [data-wishlist], .heart-btn'
      );
      if (wishlistBtn) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        window.openAuthPromptModal('lưu món vào danh sách yêu thích');
        return false;
      }

      // 3. Đặt hàng / Thanh toán (Checkout)
      const checkoutBtn = e.target.closest(
        '#kokoCartCheckoutBtn, .koko-pay-btn, a[href*="checkout.php"], button[onclick*="checkout"]'
      );
      if (checkoutBtn) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        window.openAuthPromptModal('tiến hành thanh toán và đặt hàng', 'checkout.php');
        return false;
      }

      // 4. Các nút thay đổi giỏ hàng hoặc áp dụng voucher
      const cartModBtn = e.target.closest(
        'form[action*="apply_voucher"] button, form[action*="remove_voucher"] button, ' +
        'a[href*="cart.php?action=delete"], .cart-delete-btn'
      );
      if (cartModBtn) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        window.openAuthPromptModal('thao tác trên giỏ hàng');
        return false;
      }

      // 5. Đánh giá sản phẩm
      const reviewSubmitBtn = e.target.closest('#reviewForm button[type="submit"], .ll-post');
      if (reviewSubmitBtn) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        window.openAuthPromptModal('gửi đánh giá trải nghiệm món ăn');
        return false;
      }

      // 6. Liên hệ
      const contactSubmitBtn = e.target.closest('form[action*="contact.php"] button[type="submit"]');
      if (contactSubmitBtn) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        window.openAuthPromptModal('gửi thông tin liên hệ và tư vấn');
        return false;
      }
    }, true);

    document.addEventListener('submit', function(e) {
      const form = e.target;
      if (form.closest('#authPromptModal')) return;
      if (form.matches('#detailAddToCartForm, #reviewForm, form[action*="cart.php"], form[action*="contact.php"], form[action*="checkout.php"]')) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        let actionDesc = 'thực hiện thao tác này';
        if (form.id === 'detailAddToCartForm' || (form.action && form.action.includes('cart.php'))) {
          actionDesc = 'thêm món ăn vào giỏ hàng';
        } else if (form.id === 'reviewForm') {
          actionDesc = 'gửi đánh giá trải nghiệm món ăn';
        } else if (form.action && form.action.includes('contact.php')) {
          actionDesc = 'gửi thông tin liên hệ và tư vấn';
        } else if (form.action && form.action.includes('checkout.php')) {
          actionDesc = 'tiến hành thanh toán và đặt hàng';
        }
        window.openAuthPromptModal(actionDesc);
        return false;
      }
    }, true);
  }

  // ---------- 1. SOUND SYNTHESIZER (WEB AUDIO API - ZERO LATENCY) ----------
  let audioCtx = null;
  function getAudioContext() {
    if (!audioCtx) {
      const AudioContext = window.AudioContext || window.webkitAudioContext;
      if (AudioContext) audioCtx = new AudioContext();
    }
    return audioCtx;
  }

  function playAudioPop() {
    try {
      const ctx = getAudioContext();
      if (!ctx) return;
      if (ctx.state === 'suspended') ctx.resume();
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = 'sine';
      osc.frequency.setValueAtTime(440, ctx.currentTime);
      osc.frequency.exponentialRampToValueAtTime(880, ctx.currentTime + 0.08);
      gain.gain.setValueAtTime(0.12, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.08);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start();
      osc.stop(ctx.currentTime + 0.08);
    } catch (e) {}
  }

  function playAudioClick() {
    try {
      const ctx = getAudioContext();
      if (!ctx) return;
      if (ctx.state === 'suspended') ctx.resume();
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.type = 'triangle';
      osc.frequency.setValueAtTime(600, ctx.currentTime);
      osc.frequency.exponentialRampToValueAtTime(200, ctx.currentTime + 0.04);
      gain.gain.setValueAtTime(0.08, ctx.currentTime);
      gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.04);
      osc.connect(gain);
      gain.connect(ctx.destination);
      osc.start();
      osc.stop(ctx.currentTime + 0.04);
    } catch (e) {}
  }

  // ---------- 1.5. PARABOLIC FLY-TO-CART PARTICLE (AWWWARDS 60FPS) ----------
  function flyParticleToCart(sourceEl, imgSrc) {
    if (!sourceEl) return;
    if (typeof window.flyToCart === 'function') {
      window.flyToCart(sourceEl, imgSrc);
      return;
    }
    const startRect = sourceEl.getBoundingClientRect();
    
    let targetEl = document.getElementById('headerCartBtn') || document.getElementById('headerCartCount');
    const dockCart = document.getElementById('mobileDockCartBtn');
    if (window.innerWidth < 768 && dockCart && dockCart.offsetParent !== null) {
      targetEl = dockCart;
    }
    if (!targetEl) targetEl = document.getElementById('headerCartBtn') || document.getElementById('headerCartCount');
    if (!targetEl) return;

    let targetRect = targetEl.getBoundingClientRect();
    if ((targetRect.left <= 0 && targetRect.top <= 0) || (targetRect.width === 0 && targetRect.height === 0)) {
      const fallbackHeader = document.getElementById('headerCartBtn') || document.getElementById('headerCartCount');
      if (fallbackHeader) {
        targetEl = fallbackHeader;
        targetRect = targetEl.getBoundingClientRect();
      }
    }

    const particle = document.createElement('div');
    particle.className = 'fly-to-cart-particle';
    if (imgSrc) {
      particle.style.backgroundImage = `url('${imgSrc}')`;
    } else {
      particle.style.background = '#E30B5C';
      particle.style.boxShadow = '0 0 12px rgba(227, 11, 92, 0.6)';
    }

    const startX = startRect.left + startRect.width / 2 - 22;
    const startY = startRect.top + startRect.height / 2 - 22;
    const endX = targetRect.left + targetRect.width / 2 - 22;
    const endY = targetRect.top + targetRect.height / 2 - 22;

    particle.style.left = `${startX}px`;
    particle.style.top = `${startY}px`;
    document.body.appendChild(particle);

    const duration = 600;
    const startTime = performance.now();

    function animate(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);

      // Parabolic trajectory (curved path with upward apex)
      const currentX = startX + (endX - startX) * progress;
      const archPeak = Math.min(160, Math.max(60, Math.abs(endX - startX) * 0.35));
      const arch = Math.sin(progress * Math.PI) * archPeak;
      const currentY = (startY + (endY - startY) * progress) - arch;

      const scale = 1 - 0.45 * progress;
      const rotate = progress * 360;

      particle.style.transform = `translate3d(${currentX - startX}px, ${currentY - startY}px, 0) scale(${scale}) rotate(${rotate}deg)`;
      particle.style.opacity = progress > 0.85 ? `${(1 - progress) / 0.15}` : '1';

      if (progress < 1) {
        requestAnimationFrame(animate);
      } else {
        particle.remove();
        playAudioPop();
        targetEl.classList.add('cart-bounce-pulse');
        setTimeout(() => targetEl.classList.remove('cart-bounce-pulse'), 420);
      }
    }

    requestAnimationFrame(animate);
  }

  // ---------- 2. ĐỒNG BỘ BADGE GIỎ HÀNG & OPTIMISTIC TOAST ----------
  window.syncCartBadges = function(count) {
    const safeCount = Math.max(0, parseInt(count, 10) || 0);
    const badge = document.getElementById('headerCartCount');
    if (badge) {
      badge.textContent = safeCount;
      if (typeof triggerBadgePop === 'function') triggerBadgePop('headerCartCount');
    }
    const dockBadge = document.getElementById('dockCartCount');
    if (dockBadge) {
      dockBadge.textContent = safeCount;
      dockBadge.classList.toggle('is-empty', safeCount <= 0);
      dockBadge.style.display = safeCount > 0 ? 'inline-flex' : 'none';
      if (safeCount > 0 && typeof triggerBadgePop === 'function') triggerBadgePop('dockCartCount');
    }
  };

  function showAddToCartToast(name, count, type) {
    playAudioPop();
    const container = document.getElementById('cartToastContainer');
    if (!container) return;
    const isWarn = (type === 'warning' || type === 'error');
    const toast = document.createElement('div');
    toast.className = 'cart-toast';
    const iconBg = isWarn ? 'rgba(245,158,11,0.16)' : 'rgba(11,227,146,0.16)';
    const iconBorder = isWarn ? 'rgba(245,158,11,0.35)' : 'rgba(11,227,146,0.35)';
    const iconColor = isWarn ? '#B45309' : '#067A4E';
    const iconSvg = isWarn
      ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'
      : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
    const heading = isWarn ? 'Thông báo' : 'Đã thêm vào giỏ hàng!';
    const headingColor = isWarn ? '#92400E' : '#0E3D30';
    const actionLink = isWarn ? '' : '<a href="cart.php" class="cart-toast-btn">Xem Giỏ ➔</a>';

    toast.innerHTML = `
      <div style="width:34px;height:34px;border-radius:10px;background:${iconBg};border:1px solid ${iconBorder};display:flex;align-items:center;justify-content:center;color:${iconColor};flex-shrink:0">
        ${iconSvg}
      </div>
      <div>
        <div style="font-weight:800;color:${headingColor};font-size:13.5px">${heading}</div>
        <div style="font-size:12.5px;color:#475569">${escapeChefHtml(name || 'Món ăn')}</div>
      </div>
      ${actionLink}
    `;
    container.appendChild(toast);
    setTimeout(() => {
      toast.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(10px)';
      setTimeout(() => toast.remove(), 260);
    }, 2800);
  }

  // Quick Add To Cart AJAX (CHUẨN CHUYÊN NGHIỆP: LOẠI BỎ TRIỆT ĐỂ EMOJI RÁC)
  function quickAddToCart(id, name, btn) {
    if (!window.IS_LOGGED_IN) {
      if (typeof window.openAuthPromptModal === 'function') {
        window.openAuthPromptModal('thêm món ăn vào giỏ hàng');
      } else {
        window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
      }
      return false;
    }
    playAudioClick();
    if (btn) {
      const card = btn.closest('.chef-ed-prod-card, .product-bento-card, .product-card, .fridge-result-card, .bento-modal-item, .cockpit-tray-card, .dish-slot-card, .bento-card, tr, .product-detail-layout');
      const imgEl = card ? card.querySelector('img') : null;
      const imgSrc = imgEl ? imgEl.src : null;
      flyParticleToCart(btn, imgSrc);

      btn.disabled = true;
      btn.dataset.oldHtml = btn.innerHTML;
      btn.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
      btn.style.opacity = '0.7';
      btn.innerHTML = '<span style="font-size:12px;font-weight:700">Đang thêm...</span>';
    }
    const params = new URLSearchParams();
    params.set('action', 'add');
    params.set('id', id);
    params.set('qty', 1);

    fetch('cart.php', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: params
    })
    .then(r => r.json())
    .then(data => {
      if (btn) {
        btn.style.opacity = '1';
        btn.style.background = 'rgba(227, 11, 92, 0.12)';
        btn.style.color = '#880737';
        btn.style.borderColor = '#880737';
        btn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-1px;margin-right:3px"><polyline points="20 6 9 17 4 12"/></svg><span style="font-size:12px;font-weight:700">Đã thêm</span>';
        setTimeout(() => {
          btn.innerHTML = btn.dataset.oldHtml;
          btn.style.background = '';
          btn.style.color = '';
          btn.style.borderColor = '';
          btn.disabled = false;
        }, 1200);
      }
      if (data.require_login) {
        showAddToCartToast(data.message || 'Vui lòng đăng nhập!', 0, 'warning');
        setTimeout(() => {
          window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
        }, 1200);
        return;
      }
      if (data.cartCount !== undefined) {
        window.syncCartBadges(data.cartCount);
      }
      showAddToCartToast(name, data.cartCount);
    })
    .catch(() => {
      if (btn) {
        btn.innerHTML = btn.dataset.oldHtml;
        btn.style.opacity = '1';
        btn.disabled = false;
      }
      alert('Không thể kết nối máy chủ');
    });
  }

  // Wishlist Toggle (Đồng bộ header badge + xóa thẻ mượt ngay trên trang wishlist.php)
  function toggleWishlist(id, btn) {
    if (!window.IS_LOGGED_IN) {
      if (typeof window.openAuthPromptModal === 'function') {
        window.openAuthPromptModal('lưu món ăn vào danh sách yêu thích');
      } else {
        window.location.href = 'login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
      }
      return false;
    }
    playAudioClick();
    fetch('api/wishlist.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: id })
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        const isAdded = (data.action === 'added' || data.wishlisted === true);
        if (btn) {
          btn.innerHTML = `<svg width="18" height="18" viewBox="0 0 24 24" fill="${isAdded ? '#E30B5C' : 'none'}" stroke="${isAdded ? '#E30B5C' : '#64748B'}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`;
          btn.classList.toggle('active', isAdded);
          btn.classList.remove('heart-bounce-pop');
          requestAnimationFrame(() => {
            btn.classList.add('heart-bounce-pop');
            setTimeout(() => btn.classList.remove('heart-bounce-pop'), 450);
          });
        }
        const badge = document.getElementById('headerWishlistCount');
        const count = data.wishlistCount !== undefined ? data.wishlistCount : (data.count ?? 0);
        if (badge) {
          badge.textContent = count;
          badge.classList.toggle('is-empty', count <= 0);
          badge.style.display = count > 0 ? 'flex' : 'none';
        }
        if (!isAdded) {
          const wishlistCard = document.getElementById('wishlist-item-' + id);
          if (wishlistCard) {
            wishlistCard.style.transition = 'opacity 0.24s ease, transform 0.24s ease';
            wishlistCard.style.opacity = '0';
            wishlistCard.style.transform = 'scale(0.92)';
            setTimeout(() => {
              wishlistCard.remove();
              const grid = document.getElementById('wishlistItemsGrid');
              if (grid && grid.children.length === 0) {
                grid.outerHTML =
                  '<div style="background:#fff;border-radius:24px;border:1px solid #E2E8F0;padding:60px 20px;text-align:center;max-width:600px;margin:0 auto;box-shadow:0 4px 16px rgba(0,0,0,0.03)">' +
                    '<div style="width:72px;height:72px;margin:0 auto 18px;background:rgba(227,11,92,0.08);color:#E30B5C;border-radius:50%;display:flex;align-items:center;justify-content:center">' +
                      '<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><line x1="2" y1="2" x2="22" y2="22"/></svg>' +
                    '</div>' +
                    '<h2 style="font-size:20px;color:#1E293B;margin:0 0 10px;font-weight:800">Danh sách yêu thích đang trống</h2>' +
                    '<p style="color:#64748B;font-size:14.5px;margin:0 0 24px;line-height:1.6">Bạn chưa lưu món ăn hay nguyên liệu nào. Hãy bấm vào biểu tượng Trái tim trên các thẻ món ăn để lưu lại nhé!</p>' +
                    '<a href="products.php" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px;padding:12px 28px;background:var(--c-raspberry-cta, #E30B5C);color:#fff;border-radius:9999px;text-decoration:none;font-weight:700"><span>Khám Phá Cửa Hàng Ngay</span> <span>➔</span></a>' +
                  '</div>';
              }
            }, 240);
          }
        }
      }
    })
    .catch(() => {});
  }

  // ---------- 3. COMMAND PALETTE (CTRL+K) ----------
  let paletteIndexCache = null;
  let paletteIndexPromise = null;

  function foldPaletteVN(str) {
    return String(str || '')
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .replace(/đ/g, 'd')
      .replace(/Đ/g, 'D')
      .toLowerCase()
      .trim();
  }

  function scoreVietnameseSearchMatch(nameRaw, catRaw, queryRaw) {
    const qLower = String(queryRaw || '').toLowerCase().trim();
    const qFold = foldPaletteVN(queryRaw);
    if (!qFold) return 1;
    const nameLower = String(nameRaw || '').toLowerCase();
    const nameFold = foldPaletteVN(nameRaw);
    const catFold = foldPaletteVN(catRaw);

    const hasExactDiacritic = nameLower.includes(qLower);
    const exactWords = nameLower.split(/[\s,.\-()/&+]+/).filter(Boolean);
    const foldWords = nameFold.split(/[\s,.\-()/&+]+/).filter(Boolean);

    if (exactWords.includes(qLower)) return 100;
    if (nameLower.startsWith(qLower)) return 90;
    if (exactWords.some(w => w.startsWith(qLower))) return 80;
    if (hasExactDiacritic) return 70;
    if (foldWords.includes(qFold)) return 60;
    if (foldWords.some(w => w.startsWith(qFold))) return 45;
    if (nameFold.includes(qFold)) return 30;
    if (catFold.includes(qFold)) return 15;
    return 0;
  }

  function loadPaletteIndex() {
    if (paletteIndexCache) return Promise.resolve(paletteIndexCache);
    if (!paletteIndexPromise) {
      paletteIndexPromise = fetch('api/search_products.php')
        .then(r => r.json())
        .then(data => {
          paletteIndexCache = (data && data.ok && Array.isArray(data.items)) ? data.items : [];
          return paletteIndexCache;
        })
        .catch(() => {
          paletteIndexPromise = null;
          return [];
        });
    }
    return paletteIndexPromise;
  }

  function openCmdPalette() {
    playAudioClick();
    const modal = document.getElementById('cmdPaletteModal');
    const input = document.getElementById('cmdSearchInput');
    if (modal) {
      modal.classList.add('active');
      if (input) {
        input.value = '';
        input.focus();
        searchProductsInPalette('');
      }
    }
  }

  function closeCmdPalette() {
    const modal = document.getElementById('cmdPaletteModal');
    if (modal) modal.classList.remove('active');
  }

  document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (window.innerWidth >= 992 && window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.toggleHeaderCommandPalette === 'function') {
        window.DesignBookmarkMotion.toggleHeaderCommandPalette();
        return;
      }
      const modal = document.getElementById('cmdPaletteModal');
      if (modal && modal.classList.contains('active')) closeCmdPalette();
      else openCmdPalette();
    }
    if (e.key === 'Escape') closeCmdPalette();
  });

  const cmdInput = document.getElementById('cmdSearchInput');
  if (cmdInput) {
    let debounceTimer;
    cmdInput.addEventListener('input', function() {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => searchProductsInPalette(cmdInput.value.trim()), 120);
    });
  }

  function searchProductsInPalette(q) {
    const resultsContainer = document.getElementById('cmdResultsList');
    if (!resultsContainer) return;
    if (!paletteIndexCache) {
      resultsContainer.innerHTML = '<div style="padding:14px;text-align:center;color:#64748B">Đang tải danh mục món ăn...</div>';
    }

    loadPaletteIndex().then(items => {
      const query = String(q || '').trim();
      let matched = [];
      if (!query) {
        matched = items.slice(0, 6);
      } else {
        matched = items
          .map(item => ({ item, score: scoreVietnameseSearchMatch(item.name, item.cat, query) }))
          .filter(x => x.score > 0)
          .sort((a, b) => b.score - a.score)
          .slice(0, 6)
          .map(x => x.item);
      }

      if (matched.length === 0) {
        resultsContainer.innerHTML =
          '<div style="padding:20px;text-align:center;color:#64748B">' +
            'Không tìm thấy món ăn nào khớp với từ khóa “' + escapeChefHtml(query) + '”.' +
          '</div>';
        return;
      }

      let listHtml = '';
      matched.forEach(item => {
        const priceStr = new Intl.NumberFormat('vi-VN').format(item.price || 0) + 'đ';
        listHtml += `
          <a href="${escapeChefHtml(item.url)}" class="cmd-result-item" onclick="closeCmdPalette()">
            <div style="width:36px;height:36px;border-radius:8px;background:#FAF0F4;color:#880737;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;flex-shrink:0">9M</div>
            <div style="flex:1;min-width:0">
              <div style="font-weight:700;font-size:13.5px;color:#0F172A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escapeChefHtml(item.name)}</div>
              <small style="color:var(--c-raspberry-cta, #E30B5C);font-weight:700">${priceStr}${item.cat ? ' · <span style="color:#64748B;font-weight:500">' + escapeChefHtml(item.cat) + '</span>' : ''}</small>
            </div>
            <span style="font-size:12px;color:#64748B;flex-shrink:0">Xem ➔</span>
          </a>
        `;
      });
      if (query) {
        listHtml += `
          <a href="products.php?q=${encodeURIComponent(query)}" class="cmd-result-item" onclick="closeCmdPalette()" style="justify-content:center;font-weight:700;color:#880737;background:#FAF0F4">
            Xem tất cả kết quả cho “${escapeChefHtml(query)}” ➔
          </a>
        `;
      }
      resultsContainer.innerHTML = listHtml;
    });
  }

  // ---------- 4. MOBILE DRAWER NAVIGATION ----------
  const btnOpenDrawer = document.getElementById('btnOpenMobileDrawer');
  const btnCloseDrawer = document.getElementById('btnCloseMobileDrawer');
  const drawerOverlay = document.getElementById('mobileDrawerOverlay');

  if (btnOpenDrawer && drawerOverlay) {
    btnOpenDrawer.addEventListener('click', () => {
      playAudioClick();
      const isOpen = drawerOverlay.classList.toggle('active');
      btnOpenDrawer.classList.toggle('is-open', isOpen);
      btnOpenDrawer.setAttribute('aria-expanded', String(isOpen));
      btnOpenDrawer.setAttribute('aria-label', isOpen ? 'Đóng menu di động' : 'Mở menu di động');
    });
  }
  if (btnCloseDrawer && drawerOverlay) {
    btnCloseDrawer.addEventListener('click', () => {
      drawerOverlay.classList.remove('active');
      btnOpenDrawer?.classList.remove('is-open');
      btnOpenDrawer?.setAttribute('aria-expanded', 'false');
      btnOpenDrawer?.setAttribute('aria-label', 'Mở menu di động');
    });
  }
  if (drawerOverlay) {
    drawerOverlay.addEventListener('click', (e) => {
      if (e.target === drawerOverlay) {
        drawerOverlay.classList.remove('active');
        btnOpenDrawer?.classList.remove('is-open');
        btnOpenDrawer?.setAttribute('aria-expanded', 'false');
        btnOpenDrawer?.setAttribute('aria-label', 'Mở menu di động');
      }
    });
    drawerOverlay.querySelectorAll('.mobile-nav-link, .mobile-accordion-item').forEach((link) => {
      link.addEventListener('click', () => {
        drawerOverlay.classList.remove('active');
        btnOpenDrawer?.classList.remove('is-open');
        btnOpenDrawer?.setAttribute('aria-expanded', 'false');
      });
    });

    // Accordion Cửa Hàng tương tác mượt mà
    const btnShopAccordion = document.getElementById('btnMobileShopAccordion');
    const shopAccordion = document.getElementById('mobileShopAccordion');
    if (btnShopAccordion && shopAccordion) {
      btnShopAccordion.addEventListener('click', (e) => {
        e.stopPropagation();
        if (typeof playAudioClick === 'function') {
          playAudioClick();
        }
        const isOpen = shopAccordion.classList.toggle('is-open');
        btnShopAccordion.classList.toggle('is-open', isOpen);
        btnShopAccordion.setAttribute('aria-expanded', String(isOpen));
      });
    }
    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape' || !drawerOverlay.classList.contains('active')) return;
      drawerOverlay.classList.remove('active');
      btnOpenDrawer?.classList.remove('is-open');
      btnOpenDrawer?.setAttribute('aria-expanded', 'false');
      btnOpenDrawer?.setAttribute('aria-label', 'Mở menu di động');
      btnOpenDrawer?.focus();
    });
  }

  // ---------- 5. AI CHEF MODAL & INTERACTION ----------
  const btnOpenChef = document.getElementById('btnOpenAIChef');
  const btnCloseChef = document.getElementById('btnCloseAIChef');
  const chefModal = document.getElementById('aiChefChatModal');
  const chefVoiceButton = document.getElementById('btnAIChefVoice');
  const chefVoiceStatus = document.getElementById('aiChefVoiceStatus');
  let chefRecognition = null;

  if (chefVoiceButton) {
    chefVoiceButton.addEventListener('click', () => {
      const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
      if (!SpeechRecognition) {
        if (chefVoiceStatus) chefVoiceStatus.textContent = 'Trình duyệt này chưa hỗ trợ nhập giọng nói.';
        return;
      }
      if (chefRecognition) {
        chefRecognition.stop();
        return;
      }
      const recognition = new SpeechRecognition();
      chefRecognition = recognition;
      recognition.lang = 'vi-VN';
      recognition.interimResults = false;
      recognition.maxAlternatives = 1;
      recognition.onstart = () => {
        chefVoiceButton.classList.add('is-listening');
        chefVoiceButton.setAttribute('aria-pressed', 'true');
        if (chefVoiceStatus) chefVoiceStatus.textContent = 'Đang nghe…';
      };
      recognition.onresult = (event) => {
        const transcript = event.results?.[0]?.[0]?.transcript?.trim();
        const input = document.getElementById('aiChefInput');
        if (transcript && input) {
          input.value = [input.value.trim(), transcript].filter(Boolean).join(' ');
          input.dispatchEvent(new Event('input', { bubbles: true }));
          input.focus();
          if (chefVoiceStatus) chefVoiceStatus.textContent = 'Đã nhận giọng nói. Bạn kiểm tra câu hỏi rồi bấm Gửi nhé.';
        }
      };
      recognition.onerror = (event) => {
        if (chefVoiceStatus) chefVoiceStatus.textContent =
          event.error === 'not-allowed' ? 'Chưa được cấp quyền dùng micro.' : 'Chưa nhận được giọng nói, bạn thử lại nhé.';
      };
      recognition.onend = () => {
        chefRecognition = null;
        chefVoiceButton.classList.remove('is-listening');
        chefVoiceButton.setAttribute('aria-pressed', 'false');
      };
      try {
        recognition.start();
      } catch (_) {
        chefRecognition = null;
        if (chefVoiceStatus) chefVoiceStatus.textContent = 'Micro đang bận. Bạn thử lại sau nhé.';
      }
    });
  }

  function openAIChefModal(promptText) {
    if (!chefModal) return;
    playAudioPop();
    chefModal.classList.add('active');
    chefModal.classList.add('show');
    chefModal.setAttribute('aria-hidden', 'false');
    const input = document.getElementById('aiChefInput') || document.getElementById('aiChatInput');
    if (input) {
      if (promptText) input.value = promptText;
      setTimeout(() => input.focus(), 100);
    }
  }

  function closeAIChefModal() {
    if (!chefModal) return;
    chefModal.classList.remove('active');
    chefModal.classList.remove('show');
    chefModal.setAttribute('aria-hidden', 'true');
  }

  if (btnOpenChef && chefModal) {
    btnOpenChef.addEventListener('click', (e) => {
      e.stopPropagation();
      if (chefModal.classList.contains('active') || chefModal.classList.contains('show')) {
        closeAIChefModal();
      } else {
        openAIChefModal();
      }
    });
  }
  if (btnCloseChef && chefModal) {
    btnCloseChef.addEventListener('click', (e) => {
      e.stopPropagation();
      closeAIChefModal();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && chefModal && (chefModal.classList.contains('active') || chefModal.classList.contains('show'))) {
      closeAIChefModal();
    }
  });
  document.addEventListener('click', (e) => {
    if (chefModal && (chefModal.classList.contains('active') || chefModal.classList.contains('show'))) {
      if (!chefModal.contains(e.target) && !btnOpenChef?.contains(e.target)) {
        closeAIChefModal();
      }
    }
  });

  function hideAIChefQuickPills() {
    const quickPills = document.querySelector('#aiChefChatModal .quick-pills-bar');
    if (quickPills) {
      quickPills.classList.add('is-hidden');
      quickPills.style.setProperty('display', 'none', 'important');
    }
  }

  function askAIChef(question) {
    hideAIChefQuickPills();
    const input = document.getElementById('aiChefInput');
    if (input) {
      input.value = question;
      handleAIChefSubmit(new Event('submit'));
    }
  }

  // Tự động ẩn thanh gợi ý ngay khi khách hàng bắt đầu tự gõ tin nhắn
  const aiChefInputWatcher = document.getElementById('aiChefInput');
  const aiChefFormEl = document.getElementById('aiChefForm');
  if (aiChefInputWatcher) {
    aiChefInputWatcher.addEventListener('input', function() {
      const hasVal = this.value.trim().length > 0;
      if (aiChefFormEl) aiChefFormEl.classList.toggle('has-text', hasVal);
      if (hasVal) {
        hideAIChefQuickPills();
      }
    });
  }

  function escapeChefHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function formatChefReplyHtml(text) {
    return escapeChefHtml(text)
      .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
      .replace(/\n/g, '<br>');
  }

  function appendChefProductCards(bubble, products) {
    if (!bubble || !Array.isArray(products) || !products.length) return;
    const oldWrap = bubble.querySelector('.chef-ed-products');
    if (oldWrap) oldWrap.remove();
    const wrap = document.createElement('div');
    wrap.className = 'chef-ed-products';
    products.slice(0, 3).forEach(function (p) {
      const card = document.createElement('div');
      card.className = 'chef-ed-prod-card';
      const img = document.createElement('img');
      img.className = 'chef-ed-prod-thumb';
      img.src = p.image || 'images/baroi_khotieu.jpg';
      img.alt = p.name || '';
      img.onerror = function () { this.onerror = null; this.src = 'images/baroi_khotieu.jpg'; };

      const info = document.createElement('a');
      info.className = 'chef-ed-prod-info';
      info.href = p.url || ('details.php?id=' + encodeURIComponent(p.id || ''));

      const nameEl = document.createElement('div');
      nameEl.className = 'chef-ed-prod-name';
      nameEl.textContent = p.name || 'Món ngon 9MEAL';

      const metaEl = document.createElement('div');
      metaEl.className = 'chef-ed-prod-meta';
      const priceSpan = document.createElement('span');
      priceSpan.className = 'chef-ed-prod-price';
      priceSpan.textContent = p.priceFormatted || '';
      metaEl.appendChild(priceSpan);
      const extraParts = [];
      if (p.calo > 0) extraParts.push(p.calo + ' kcal');
      if (p.cookTime > 0) extraParts.push(p.cookTime + 'p');
      if (extraParts.length) {
        const detailSpan = document.createElement('span');
        detailSpan.textContent = '· ' + extraParts.join(' · ');
        metaEl.appendChild(detailSpan);
      }

      info.appendChild(nameEl);
      info.appendChild(metaEl);

      const addBtn = document.createElement('button');
      addBtn.type = 'button';
      addBtn.className = 'chef-ed-prod-add';
      addBtn.textContent = '+ Giỏ';
      addBtn.addEventListener('click', function () {
        if (typeof quickAddToCart === 'function') {
          quickAddToCart(p.id, p.name, addBtn);
        } else {
          const fd = new FormData();
          fd.append('action', 'add');
          fd.append('id', p.id);
          fd.append('qty', '1');
          fetch('cart.php', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd })
            .then(() => { window.location.href = 'cart.php'; })
            .catch(() => { window.location.href = 'cart.php'; });
        }
      });

      card.appendChild(img);
      card.appendChild(info);
      card.appendChild(addBtn);
      wrap.appendChild(card);
    });
    bubble.appendChild(wrap);
  }

  function resetAIChefConversation() {
    playAudioClick();
    fetch('api/chat_ai.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'reset' })
    }).catch(() => {});

    const msgBox = document.getElementById('aiChefMessages');
    if (msgBox) {
      msgBox.innerHTML =
        '<div class="msg ai ai-stream-bubble is-settled" style="max-width:90%">' +
          '<p class="stream-text">Chào bạn! Hôm nay bạn muốn nấu nhanh <strong>mâm cơm gia đình 9 phút</strong>, chọn set <strong>Eat Clean</strong> nhẹ bụng hay cần phối sốt ướp cho món sẵn có?</p>' +
        '</div>' +
        '<div class="quick-pills-bar chef-ed-prompts">' +
          '<div class="chef-ed-prompts-label">Gợi ý nhanh</div>' +
          '<button type="button" class="chef-ed-prompt-row" onclick="askAIChef(\'Gợi ý mâm cơm gia đình 3 món nấu trong 9 phút\')">' +
            '<span>Gợi ý mâm cơm gia đình nấu trong 9 phút</span>' +
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>' +
          '</button>' +
          '<button type="button" class="chef-ed-prompt-row" onclick="askAIChef(\'Tư vấn thực đơn Eat Clean giảm mỡ dưới 500 Kcal\')">' +
            '<span>Thực đơn Eat Clean khoảng 500 kcal</span>' +
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>' +
          '</button>' +
          '<button type="button" class="chef-ed-prompt-row" onclick="askAIChef(\'Cách bảo quản túi đá gel & sốt ướp 9MEAL trong ngăn mát?\')">' +
            '<span>Cách bảo quản túi đá gel &amp; sốt ướp</span>' +
            '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>' +
          '</button>' +
        '</div>';
    }
    const input = document.getElementById('aiChefInput');
    const form = document.getElementById('aiChefForm');
    if (input) { input.value = ''; input.focus(); }
    if (form) form.classList.remove('has-text');
  }

  function handleAIChefSubmit(e) {
    if (e && e.preventDefault) e.preventDefault();
    const input = document.getElementById('aiChefInput');
    const msgBox = document.getElementById('aiChefMessages');
    const form = document.getElementById('aiChefForm');
    const submitButton = form?.querySelector('button[type=submit]');
    if (!input || !msgBox || submitButton?.disabled) return;
    const q = input.value.trim();
    if (!q) return;

    // Ẩn ngay thanh gợi ý tin nhắn nhanh khi khách tự chat hoặc đã bấm câu hỏi gợi ý
    hideAIChefQuickPills();

    if (form) form.classList.add('is-busy');
    if (submitButton) { submitButton.disabled = true; submitButton.setAttribute('aria-busy', 'true'); }
    if (chefVoiceStatus) chefVoiceStatus.textContent = '';
    playAudioClick();
    // Thêm câu hỏi người dùng vào khung chat với lò xo DesignBookmark (stiffness 300, damping 22)
    const userMsg = document.createElement('div');
    userMsg.className = 'msg me ai-stream-user';
    userMsg.textContent = q;
    msgBox.appendChild(userMsg);
    if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.animateUserMessage === 'function') {
      window.DesignBookmarkMotion.animateUserMessage(userMsg);
    }
    input.value = '';
    if (form) form.classList.remove('has-text');
    msgBox.scrollTop = msgBox.scrollHeight;

    // Kích hoạt Streaming Reply Placeholder (DesignBookmark Physics Spring Engine)
    let streamPlaceholder = null;
    if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.createStreamingPlaceholder === 'function') {
      streamPlaceholder = window.DesignBookmarkMotion.createStreamingPlaceholder({
        container: msgBox,
        scrollEl: msgBox,
        thinkingLabel: 'Đang lên thực đơn...'
      });
    } else {
      // Fallback nếu script motion chưa sẵn sàng
      const loadMsg = document.createElement('div');
      loadMsg.className = 'ai-chef-loading-fallback';
      loadMsg.style.cssText = 'background:#fff;border:1px solid #E2E8F0;border-radius:12px;padding:10px 14px;color:#64748B;align-self:flex-start';
      loadMsg.innerHTML = '<span style="display:inline-flex;align-items:center;gap:8px"><span class="pulse-radar-dot emerald" style="width:7px;height:7px;background:#E30B5C"></span> <span style="font-weight:600;color:#2D0212">Bếp Trưởng AI đang suy nghĩ thực đơn...</span></span>';
      msgBox.appendChild(loadMsg);
      msgBox.scrollTop = msgBox.scrollHeight;
      streamPlaceholder = {
        bubble: loadMsg,
        start: function(reply) {
          loadMsg.remove();
          const botMsg = document.createElement('div');
          botMsg.style.cssText = 'background:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;color:#1E293B;box-shadow:0 1px 3px rgba(0,0,0,0.04);align-self:flex-start;max-width:90%';
          botMsg.innerHTML = reply;
          msgBox.appendChild(botMsg);
          msgBox.scrollTop = msgBox.scrollHeight;
        },
        fail: function(err) {
          loadMsg.innerHTML = '<span style="color:#EF4444;font-size:13px">' + (err || 'Không thể kết nối với Bếp Trưởng.') + '</span>';
        }
      };
    }

    fetch('api/chat_ai.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ question: q })
    })
    .then(r => r.json())
    .then(data => {
      playAudioPop();
      const reply = data.reply || 'Mình đã nhận được câu hỏi của bạn!';
      const products = Array.isArray(data.products) ? data.products : [];
      if (streamPlaceholder) {
        streamPlaceholder.start(reply, function() {
          const bubble = streamPlaceholder.bubble;
          if (!bubble) return;
          const textNode = bubble.querySelector('.stream-text');
          if (textNode && typeof formatChefReplyHtml === 'function') {
            textNode.innerHTML = formatChefReplyHtml(reply);
          }
          if (products.length > 0 && typeof appendChefProductCards === 'function') {
            appendChefProductCards(bubble, products);
          }
          bubble.style.height = 'auto';
          bubble.style.maxHeight = 'none';
          bubble.style.width = '';
          msgBox.scrollTop = msgBox.scrollHeight;
        });
      }
    })
    .catch(() => {
      if (streamPlaceholder) {
        streamPlaceholder.fail('Không thể kết nối với Bếp Trưởng. Bạn thử lại nhé!');
        const bubble = streamPlaceholder.bubble;
        if (bubble) {
          const retryButton = document.createElement('button');
          retryButton.type = 'button';
          retryButton.className = 'ai-retry-button';
          retryButton.textContent = 'Thử gửi lại';
          retryButton.addEventListener('click', () => {
            retryButton.remove();
            input.value = q;
            handleAIChefSubmit(new Event('submit'));
          }, { once: true });
          bubble.appendChild(retryButton);
        }
      }
      if (chefVoiceStatus) chefVoiceStatus.textContent = 'Lỗi kết nối với Bếp Trưởng. Bạn có thể gửi lại câu hỏi.';
    })
    .finally(() => {
      if (form) form.classList.remove('is-busy');
      if (submitButton) { submitButton.disabled = false; submitButton.removeAttribute('aria-busy'); }
    });
  }

      // SUBTLE MINIMALIST SCROLL REVEAL OBSERVER (CHỈ REVEAL CÁC KHỐI NỘI DUNG CHÍNH, TRÁNH 157 CARD SẢN PHẨM)
    document.addEventListener('DOMContentLoaded', function() {
      const targets = document.querySelectorAll('.reveal-on-scroll, .content-section, .feature-section, .intro-section, .brand-statement-section');
      if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-revealed');
              obs.unobserve(entry.target);
            }
          });
        }, { threshold: 0.05, rootMargin: '0px 0px -20px 0px' });

        targets.forEach(el => observer.observe(el));
      } else {
        targets.forEach(el => el.classList.add('is-revealed'));
      }
    });

  // DYNAMIC ELASTIC ISLAND & META AI FAB MORPHING (SCROLL-BASED WITH 120FPS+ VSYNC)
  const navbarEl = document.querySelector('.floating-navbar');
  const chefBtnEl = document.getElementById('btnOpenAIChef');
  let isNavScrolled = false;
  let isCompactState = false;
  let scrollTicking = false;
  let lastScrollY = window.scrollY || 0;

  window.addEventListener('scroll', function() {
    if (!scrollTicking) {
      window.requestAnimationFrame(function() {
        const sy = window.scrollY;
        const scrollDelta = sy - lastScrollY;
        
        if (navbarEl) {
          const shouldScroll = sy > 50;
          if (isNavScrolled !== shouldScroll) {
            isNavScrolled = shouldScroll;
            navbarEl.classList.toggle('is-scrolled', shouldScroll);
          }
        }

        if (chefBtnEl) {
          // Thu gọn nhẹ nhàng khi cuộn xuống qua 80px
          // Mở rộng êm ái khi cuộn ngược lên hoặc quay về gần đầu trang (sy <= 60)
          let shouldBeCompact = isCompactState;
          if (sy <= 60) {
            shouldBeCompact = false;
          } else if (scrollDelta > 4 && sy > 80) {
            shouldBeCompact = true;
          } else if (scrollDelta < -6) {
            shouldBeCompact = false;
          }

          if (isCompactState !== shouldBeCompact) {
            isCompactState = shouldBeCompact;
            chefBtnEl.classList.toggle('is-compact', shouldBeCompact);
          }
        }

        lastScrollY = sy;
        scrollTicking = false;
      });
      scrollTicking = true;
    }
  }, { passive: true });

  requestAnimationFrame(function() {
    const sy = window.scrollY;
    lastScrollY = sy;
    if (navbarEl) {
      isNavScrolled = sy > 50;
      navbarEl.classList.toggle('is-scrolled', isNavScrolled);
    }
    if (chefBtnEl) {
      isCompactState = sy > 120;
      chefBtnEl.classList.toggle('is-compact', isCompactState);
    }
  });

  // TỰ ĐỘNG NÉ NỘI DUNG FOOTER: KHÔNG BAO GIỜ ĐÈ LÊN CHỮ/LINK CHÂN TRANG
  const footerEl = document.querySelector('footer');
  const floatingIslandEl = document.getElementById('aiChefFloating');
  if (footerEl && floatingIslandEl && 'IntersectionObserver' in window) {
    const footerObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          floatingIslandEl.classList.add('dock-near-footer');
        } else {
          floatingIslandEl.classList.remove('dock-near-footer');
        }
      });
    }, { rootMargin: '0px 0px -30px 0px', threshold: 0.05 });
    footerObserver.observe(footerEl);
  }

  // HỖ TRỢ CUỘN MƯỢT KHI CLICK LIÊN KẾT NEO (#), TRẢ LẠI 100% NATIVE HARDWARE WHEEL SCROLL
  document.addEventListener('click', function(e) {
    const link = e.target.closest('a[href^="#"]');
    if (!link) return;
    const href = link.getAttribute('href');
    if (href && href.length > 1 && !href.startsWith('#!')) {
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
      }
    }
  });

    // HELPER: BADGE POP REACTION KHI SỐ LƯỢNG GIỎ THAY ĐỔI (GPU COMPOSITED)
    function triggerBadgePop(elementId) {
      const el = document.getElementById(elementId);
      if (el) {
        el.classList.remove('popping');
        requestAnimationFrame(() => {
          el.classList.add('popping');
          setTimeout(() => el.classList.remove('popping'), 220);
        });
      }
    }
  </script>
</body>
</html>
