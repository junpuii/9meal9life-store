<?php
// =============================================================================
// FILE: includes/header.php - FLOATING ISLAND NAVBAR 2026 (ORGANIC BENTO LUXURY)
// =============================================================================
require_once __DIR__ . '/../config/database.php';

if (!defined('SITE_HEADER_LOADED')) {
    define('SITE_HEADER_LOADED', true);
}

$currentUser = getCurrentUser();
if ($currentUser && !empty($currentUser['id']) && (int)($_SESSION['wishlist_synced_uid'] ?? 0) !== (int)$currentUser['id']) {
    syncUserWishlistFromDb($pdo, (int)$currentUser['id']);
}
$cartCount = getCartCount();
$cartTotal = getCartTotal();
$wishlistCount = getWishlistCount();
$catalogTotalCount = getCatalogTotalCount($pdo);
$page_title = $page_title ?? '9MEAL9LIFE - Bữa Cơm Tươi Sạch Chuẩn Vị Bếp Trưởng';
$active_page = $active_page ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <?php if (($active_page ?? '') === 'home'): ?>
  <script>document.documentElement.classList.add('js','is-loading')</script>
  <?php endif; ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover, interactive-widget=resizes-content">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
  <title><?= e($page_title) ?></title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='50' fill='%23E30B5C'/%3E%3Ctext y='.72em' x='50%25' text-anchor='middle' font-size='60' fill='white'%3E9M%3C/text%3E%3C/svg%3E">
  
  <!-- GOOGLE FONTS: PLAYFAIR DISPLAY + PLUS JAKARTA SANS -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- MASTER CULINARY DESIGN SYSTEM 2026 -->
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>">
  <link rel="stylesheet" href="css/motion.css?v=<?= filemtime(__DIR__ . '/../css/motion.css') ?>">
  <link rel="stylesheet" href="css/site-experience.css?v=<?= filemtime(__DIR__ . '/../css/site-experience.css') . '-' . filesize(__DIR__ . '/../css/site-experience.css') ?>">
  <link rel="stylesheet" href="css/designbookmark-motion.css?v=<?= filemtime(__DIR__ . '/../css/designbookmark-motion.css') ?>">
  <script src="js/motion.js?v=<?= filemtime(__DIR__ . '/../js/motion.js') ?>" defer></script>
  <script src="js/site-experience.js?v=<?= filemtime(__DIR__ . '/../js/site-experience.js') . '-' . filesize(__DIR__ . '/../js/site-experience.js') ?>" defer></script>
  <script src="js/designbookmark-motion.js?v=<?= filemtime(__DIR__ . '/../js/designbookmark-motion.js') ?>" defer></script>
  <script>
    const IS_LOGGED_IN = <?= isLoggedIn() ? 'true' : 'false' ?>;
    window.IS_LOGGED_IN = IS_LOGGED_IN;
    (function () {
      var meta = document.querySelector('meta[name="csrf-token"]');
      var token = meta ? meta.getAttribute('content') : '';
      if (!token || typeof window.fetch !== 'function') return;
      var origFetch = window.fetch.bind(window);
      window.fetch = function (input, init) {
        var opts = init ? Object.assign({}, init) : {};
        var method = String(opts.method || (input && typeof input === 'object' && input.method) || 'GET').toUpperCase();
        var urlStr = typeof input === 'string' ? input : (input && input.url ? input.url : '');
        var isSameOrigin = true;
        try {
          isSameOrigin = new URL(urlStr, window.location.href).origin === window.location.origin;
        } catch (e) {}
        if (isSameOrigin && ['POST', 'PUT', 'PATCH', 'DELETE'].indexOf(method) !== -1) {
          var headers = new Headers(opts.headers || (input && typeof input === 'object' && input.headers) || {});
          if (!headers.has('X-CSRF-Token')) {
            headers.set('X-CSRF-Token', token);
          }
          opts.headers = headers;
        }
        return origFetch(input, opts);
      };
    })();
  </script>
  <noscript>
    <style>
      .site-reveal, 
      .site-reveal:not(.is-visible),
      body:not(.admin-body) .site-reveal:not(.is-visible) {
        opacity: 1 !important;
        transform: none !important;
        visibility: visible !important;
      }
    </style>
  </noscript>
</head>
<body>
  <!-- THANH TIẾN TRÌNH CUỘN MẢNH 2PX (MINIMALIST LUXURY) -->
  <div id="pcProgress"></div>
<?php if (($active_page ?? '') === 'home'): ?>
  <!-- CINEMATIC CURTAIN INTRO (9MEAL9LIFE) -->
  <div id="intro">
    <div class="panel top"></div>
    <div class="panel bot"></div>
    <div class="intro-center">
      <div class="logo" aria-label="9MEAL9LIFE"></div>
      <div class="bar"><i></i></div>
      <div class="count">0%</div>
    </div>
  </div>
  <script>
    (function () {
      var intro = document.getElementById('intro');
      if (!intro) return;
      var bar = intro.querySelector('.bar i');
      var count = intro.querySelector('.count');
      var p = 0;
      var timer = setInterval(function () {
        p += Math.floor(Math.random() * 16) + 10;
        if (p >= 100) {
          p = 100;
          clearInterval(timer);
          if (bar) bar.style.width = '100%';
          if (count) count.textContent = '100%';
          setTimeout(function () {
            intro.classList.add('open');
            document.documentElement.classList.remove('is-loading');
            setTimeout(function () {
              intro.classList.add('is-done');
            }, 1200);
          }, 180);
        } else {
          if (bar) bar.style.width = p + '%';
          if (count) count.textContent = p + '%';
        }
      }, 30);
      setTimeout(function () {
        if (!intro.classList.contains('open')) {
          intro.classList.add('open');
          document.documentElement.classList.remove('is-loading');
        }
      }, 1600);
    })();
  </script>
<?php endif; ?>

  <!-- FLOATING ISLAND NAVBAR (APPLE / LINEAR STYLE) -->
  <header class="site-header">
    <div class="container header-layout-wrapper">
      <nav class="floating-navbar" aria-label="Thanh điều hướng chính">
        
        <!-- 1. BRAND LOGO CAPSULE -->
        <a href="index.php" class="brand-logo-capsule" title="9MEAL9LIFE - Trang Chủ">
          <div class="brand-logo-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color:#E30B5C">
              <path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12A10 10 0 0 1 12 2z"/>
              <path d="M12 6v6l4 2"/>
            </svg>
          </div>
          <span style="font-weight:900;font-size:1.35rem;letter-spacing:-0.5px;display:inline-flex;align-items:center;line-height:1">
            <span style="color:#FFFFFF">9MEAL</span><span style="color:#E30B5C">9LIFE</span>
          </span>
        </a>

        <!-- 2. NAVIGATION PILLS (HIỂN THỊ TRÊN DESKTOP >= 1200PX) -->
        <div class="nav-links-cluster">
          <a href="index.php" class="nav-item-link <?= ($active_page === 'home') ? 'active' : '' ?>">Trang Chủ</a>
          
          <!-- MEGA DROPDOWN CỬA HÀNG (DESIGNBOOKMARK SPRING DROPDOWN · 9MEAL9LIFE 2026) -->
          <div class="nav-dropdown-wrapper" id="navShopDropdown">
            <a href="products.php" id="navShopTrigger" class="nav-item-link nav-dropdown-trigger <?= ($active_page === 'products' || $active_page === 'sauce') ? 'active' : '' ?>" aria-haspopup="menu" aria-expanded="false" aria-controls="navShopMenu">
              <span>Cửa Hàng</span>
              <svg class="nav-dropdown-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </a>
            <div class="desktop-mega-dropdown" id="navShopMenu" role="menu" aria-label="Danh mục Cửa Hàng">
              <div class="mega-dropdown-header">
                <span class="mega-badge">DANH MỤC ĐẶC BIỆT</span>
                <span class="mega-count"><?= $catalogTotalCount ?> MÓN TƯƠI SẠCH</span>
              </div>
              <div class="mega-dropdown-grid">
                <i class="spring-dd-hl" aria-hidden="true"></i>
                <a href="products.php?cat=1" role="menuitem" class="mega-item <?= (($_GET['cat'] ?? '') === '1') ? 'is-active' : '' ?>">
                  <div class="mega-item-icon" style="background:#FFF1F2;color:#E11D48">🍲</div>
                  <div class="mega-item-text">
                    <div class="mega-item-title">Combo Mâm Cơm &amp; Lẩu</div>
                    <div class="mega-item-desc">Sơ chế sạch sẽ, nấu 9-12 phút</div>
                  </div>
                  <svg class="spring-dd-tick" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                </a>
                <a href="products.php?cat=sot" role="menuitem" class="mega-item <?= ($active_page === 'sauce' || ($_GET['cat'] ?? '') === 'sot') ? 'is-active' : '' ?>">
                  <div class="mega-item-icon" style="background:#FFF7ED;color:#EA580C">🥫</div>
                  <div class="mega-item-text">
                    <div class="mega-item-title" style="display:flex;align-items:center;gap:6px">
                      <span>Sốt &amp; Nước Cốt Độc Quyền</span>
                      <span class="mega-tag-hot">HOT</span>
                    </div>
                    <div class="mega-item-desc">Bí quyết đậm đà chuẩn vị Bếp Trưởng</div>
                  </div>
                  <svg class="spring-dd-tick" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                </a>
                <a href="products.php?cat=thithaisan" role="menuitem" class="mega-item <?= (in_array(($_GET['cat'] ?? ''), ['thithaisan', '2', '3'], true)) ? 'is-active' : '' ?>">
                  <div class="mega-item-icon" style="background:#FEF2F2;color:#DC2626">🥩</div>
                  <div class="mega-item-text">
                    <div class="mega-item-title">Thịt &amp; Thủy Hải Sản</div>
                    <div class="mega-item-desc">Bò Mỹ, heo, hải sản tươi hút chân không</div>
                  </div>
                  <svg class="spring-dd-tick" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                </a>
                <a href="products.php?cat=raunam" role="menuitem" class="mega-item <?= (in_array(($_GET['cat'] ?? ''), ['raunam', '4', '5'], true)) ? 'is-active' : '' ?>">
                  <div class="mega-item-icon" style="background:#ECFDF5;color:#059669">🥬</div>
                  <div class="mega-item-text">
                    <div class="mega-item-title">Rau Củ &amp; Nấm</div>
                    <div class="mega-item-desc">Nông trại Đà Lạt, sục rửa ozone</div>
                  </div>
                  <svg class="spring-dd-tick" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                </a>
              </div>
              <div class="mega-dropdown-footer">
                <a href="products.php" class="mega-footer-link <?= ($active_page === 'products' && empty($_GET['cat'])) ? 'is-active' : '' ?>">
                  <span>Xem toàn bộ <?= $catalogTotalCount ?> món</span>
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
              </div>
            </div>
          </div>

          <a href="fridge.php" class="nav-item-link <?= ($active_page === 'fridge') ? 'active' : '' ?>">Tủ Lạnh AI</a>
          <a href="blog.php" class="nav-item-link <?= ($active_page === 'blog') ? 'active' : '' ?>">Cẩm Nang</a>
          <a href="orders.php" class="nav-item-link <?= ($active_page === 'orders') ? 'active' : '' ?>">Đơn Hàng</a>
        </div>

        <!-- 3. ACTION HUB -->
        <div class="nav-actions-hub">
          
          <!-- DESIGNBOOKMARK COMMAND PALETTE SEARCH (CTRL+K · 9MEAL9LIFE 2026) -->
          <div class="nav-cmd-anchor" id="navCmdAnchor">
            <div class="nav-cmd-pal" id="navCmdPal">
              <?php $isAppleOS = (bool)preg_match('/Macintosh|Mac OS X|iPhone|iPad|iPod/i', $_SERVER['HTTP_USER_AGENT'] ?? ''); $cmdShortcutLabel = $isAppleOS ? '⌘K' : 'Ctrl K'; ?>
              <button type="button" class="nav-cmd-trig" id="navCmdTrig" aria-expanded="false" aria-controls="navCmdBox" aria-label="Tìm món, sốt (<?= $cmdShortcutLabel ?>)">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                <span class="nav-cmd-ph">Tìm món, sốt...</span>
                <kbd id="navCmdKbd"><?= $cmdShortcutLabel ?></kbd>
              </button>
              <div class="nav-cmd-box" id="navCmdBox">
                <form class="nav-cmd-q" id="navCmdForm" action="products.php" method="GET" role="search">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                  <input id="navCmdInput" name="q" type="text" value="<?= e($_GET['q'] ?? $_GET['search'] ?? '') ?>" placeholder="Tìm món ăn, sốt ướp, lẩu..." autocomplete="off" spellcheck="false" aria-label="Tìm kiếm món ăn, nước sốt">
                  <kbd id="navCmdEsc" title="Đóng (Esc)">ESC</kbd>
                </form>
                <ul class="nav-cmd-res" id="navCmdRes" role="listbox" aria-label="Kết quả tìm kiếm">
                  <span class="nav-cmd-hl" id="navCmdHl" aria-hidden="true"></span>
                </ul>
              </div>
            </div>
          </div>

          <!-- Nút Yêu Thích ❤️ -->
          <a href="wishlist.php" class="nav-action-btn" title="Món ăn yêu thích" aria-label="Món yêu thích">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            <span class="cart-badge-count<?= ($wishlistCount > 0) ? '' : ' is-empty' ?>" id="headerWishlistCount" style="background:#EF4444;<?= ($wishlistCount > 0) ? '' : 'display:none' ?>"><?= $wishlistCount ?></span>
          </a>

          <!-- Dynamic Cart Capsule -->
          <a href="cart.php" class="nav-action-btn" id="headerCartBtn" title="Xem giỏ hàng" aria-label="Giỏ hàng">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            <span class="cart-badge-count" id="headerCartCount"><?= $cartCount ?></span>
          </a>

          <!-- Nút Âm Thanh Micro-Sound Toggle 🔊 -->
          <button type="button" class="nav-action-btn motion-sound-toggle" title="Bật/Tắt âm thanh hiệu ứng" aria-label="Bật tắt âm thanh">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
          </button>



          <!-- Hamburger Button (Hiện khi < 1200px) -->
          <button type="button" class="nav-hamburger" id="btnOpenMobileDrawer" aria-label="Mở menu di động" aria-controls="mobileDrawerOverlay" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
          </button>

        </div>

      </nav>

      <!-- SATELLITE ACTION CAPSULE -->
      <div class="header-outer-account">
        <?php if ($currentUser): ?>
          <div class="dynamic-account-capsule <?= ($currentUser['role'] === 'admin') ? 'is-admin' : '' ?>">
            <div class="account-avatar-dot">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <a href="<?= ($currentUser['role'] === 'admin') ? 'admin.php' : 'orders.php' ?>" class="account-fluid-name" style="text-decoration:none" title="<?= ($currentUser['role'] === 'admin') ? 'Mở trang quản trị' : 'Xem đơn hàng: ' . e($currentUser['name'] ?? 'Khách') ?>">
              <?= ($currentUser['role'] === 'admin') ? 'Admin' : e($currentUser['name'] ?? 'Khách') ?>
            </a>
            <?php if ($currentUser['role'] === 'admin'): ?>
              <a href="admin.php" class="account-sub-pill" title="Mở trang Quản Trị Hệ Thống">
                <span>Quản Trị</span>
              </a>
            <?php endif; ?>
            <a href="logout.php" class="account-logout-btn" title="Đăng xuất tài khoản" aria-label="Đăng xuất">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </a>
          </div>
        <?php else: ?>
          <a href="login.php" class="btn-login-fluid" title="Đăng nhập tài khoản">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            <span>Đăng Nhập</span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- MOBILE SLIDE-OVER DRAWER (< 1200PX) -->
  <div class="mobile-drawer-overlay" id="mobileDrawerOverlay">
    <div class="mobile-drawer-content">
      <div class="mobile-drawer-header">
        <div class="brand-logo-capsule" style="box-shadow:none">
          <div class="brand-logo-icon" style="width:30px;height:30px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color:#E30B5C">
              <path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12A10 10 0 0 1 12 2z"/>
              <path d="M12 6v6l4 2"/>
            </svg>
          </div>
          <span style="font-weight:900;font-size:1.15rem;display:inline-flex;align-items:center;line-height:1">
            <span style="color:#FFFFFF">9MEAL</span><span style="color:#E30B5C">9LIFE</span>
          </span>
        </div>
        <button type="button" class="nav-action-btn" id="btnCloseMobileDrawer" aria-label="Đóng menu">
          ✕
        </button>
      </div>

      <!-- SEARCH TRÊN MOBILE DRAWER (CHUẨN UX & ĐỘ TƯƠNG PHẢN CAO) -->
      <div class="mobile-drawer-search-wrap">
        <form action="products.php" method="GET" class="mobile-drawer-search-form">
          <input type="search" name="q" value="<?= e($_GET['q'] ?? $_GET['search'] ?? '') ?>" 
                 placeholder="Tìm món ăn, sốt, thực phẩm..." 
                 autocomplete="off" aria-label="Tìm kiếm món ăn trên di động"
                 class="mobile-drawer-search-input">
          <button type="submit" aria-label="Tìm kiếm" class="mobile-drawer-search-btn">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </button>
        </form>
      </div>

      <div class="mobile-drawer-nav">
        <a href="index.php" class="mobile-nav-link <?= ($active_page === 'home') ? 'active' : '' ?>">Trang Chủ</a>
        <!-- ACCORDION CỬA HÀNG THỰC PHẨM TRÊN MOBILE (< 1200PX) -->
        <div class="mobile-accordion-wrapper <?= ($active_page === 'products' || $active_page === 'sauce') ? 'has-active' : '' ?>" id="mobileShopAccordion">
          <button type="button" class="mobile-accordion-header <?= ($active_page === 'products' || $active_page === 'sauce') ? 'active' : '' ?>" id="btnMobileShopAccordion" aria-expanded="false" aria-controls="mobileShopCollapse">
            <span class="mobile-accordion-label">
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="accordion-icon"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
              <span>Cửa Hàng Thực Phẩm</span>
            </span>
            <span class="mobile-accordion-badge"><?= $catalogTotalCount ?> món</span>
            <span class="mobile-accordion-caret">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </span>
          </button>
          
          <div class="mobile-accordion-collapse grid-spring-accordion" id="mobileShopCollapse" role="region" aria-labelledby="btnMobileShopAccordion">
            <div class="mobile-accordion-menu grid-spring-content">
              
              <a href="products.php?cat=1" class="mobile-accordion-item <?= (($_GET['cat'] ?? '') === '1') ? 'active' : '' ?>">
                <div class="accordion-item-icon" style="background:#FFF1F2;color:#E11D48">🍲</div>
                <div class="accordion-item-content">
                  <div class="accordion-item-name">
                    <span>Combo Mâm Cơm &amp; Lẩu</span>
                  </div>
                  <div class="accordion-item-desc">Sơ chế sạch sẽ, nấu 9-12 phút</div>
                </div>
                <span class="accordion-item-arrow">›</span>
              </a>

              <a href="products.php?cat=sot" class="mobile-accordion-item <?= ($active_page === 'sauce' || ($_GET['cat'] ?? '') === 'sot') ? 'active' : '' ?>">
                <div class="accordion-item-icon" style="background:#FFF7ED;color:#EA580C">🥫</div>
                <div class="accordion-item-content">
                  <div class="accordion-item-name">
                    <span>Sốt &amp; Nước Cốt Độc Quyền</span>
                    <span class="accordion-pill-tag">HOT</span>
                  </div>
                  <div class="accordion-item-desc">Bí quyết 9 phút nấu chuẩn vị</div>
                </div>
                <span class="accordion-item-arrow">›</span>
              </a>

              <a href="products.php?cat=thithaisan" class="mobile-accordion-item <?= (in_array(($_GET['cat'] ?? ''), ['thithaisan', '2', '3'], true)) ? 'active' : '' ?>">
                <div class="accordion-item-icon" style="background:#FEF2F2;color:#DC2626">🥩</div>
                <div class="accordion-item-content">
                  <div class="accordion-item-name">
                    <span>Thịt &amp; Thủy Hải Sản</span>
                  </div>
                  <div class="accordion-item-desc">Bò Mỹ, heo, hải sản tươi hút chân không</div>
                </div>
                <span class="accordion-item-arrow">›</span>
              </a>

              <a href="products.php?cat=raunam" class="mobile-accordion-item <?= (in_array(($_GET['cat'] ?? ''), ['raunam', '4', '5'], true)) ? 'active' : '' ?>">
                <div class="accordion-item-icon" style="background:#ECFDF5;color:#059669">🥬</div>
                <div class="accordion-item-content">
                  <div class="accordion-item-name">
                    <span>Rau Củ &amp; Nấm</span>
                  </div>
                  <div class="accordion-item-desc">Đà Lạt tươi non sục rửa ozone</div>
                </div>
                <span class="accordion-item-arrow">›</span>
              </a>

              <a href="products.php" class="mobile-accordion-item accordion-item-all <?= ($active_page === 'products' && empty($_GET['cat'])) ? 'active' : '' ?>">
                <div class="accordion-item-icon" style="background:rgba(136,7,55,0.08);color:#880737">✨</div>
                <div class="accordion-item-content">
                  <div class="accordion-item-name">
                    <span style="font-weight:800;color:var(--c-wine-bordeaux, #880737)">Xem toàn bộ <?= $catalogTotalCount ?> món</span>
                  </div>
                  <div class="accordion-item-desc">Trọn bộ thực phẩm tươi &amp; gia vị</div>
                </div>
                <span class="accordion-item-arrow" style="color:var(--c-wine-bordeaux, #880737);font-weight:bold">➔</span>
              </a>

            </div>
          </div>
        </div>
        <a href="fridge.php" class="mobile-nav-link <?= ($active_page === 'fridge') ? 'active' : '' ?>">Tủ Lạnh AI</a>
        <a href="blog.php" class="mobile-nav-link <?= ($active_page === 'blog') ? 'active' : '' ?>">Cẩm Nang</a>
        <a href="orders.php" class="mobile-nav-link <?= ($active_page === 'orders') ? 'active' : '' ?>">Đơn Hàng</a>
        <a href="wishlist.php" class="mobile-nav-link <?= ($active_page === 'wishlist') ? 'active' : '' ?>">Món Yêu Thích (<?= $wishlistCount ?>)</a>
        <a href="contact.php" class="mobile-nav-link <?= ($active_page === 'contact') ? 'active' : '' ?>">Liên Hệ</a>
        <?php if ($currentUser): ?>
          <a href="change_password.php" class="mobile-nav-link <?= ($active_page === 'change_password') ? 'active' : '' ?>">🔑 Đổi Mật Khẩu</a>
        <?php endif; ?>
        <?php if ($currentUser && $currentUser['role'] === 'admin'): ?>
          <a href="admin.php" class="mobile-nav-link" style="color:#880737;font-weight:800;background:rgba(136,7,55,0.08)">Cổng Quản Trị Hệ Thống</a>
        <?php endif; ?>
      </div>

      <div style="margin-top:auto;padding-top:20px;border-top:1px solid #F1F5F9">
        <?php if ($currentUser): ?>
          <a href="logout.php" class="btn btn-outline" style="width:100%;min-height:48px;border-radius:var(--radius-md)">
            Đăng Xuất (<?= e($currentUser['name']) ?>)
          </a>
        <?php else: ?>
          <a href="login.php" class="btn btn-primary" style="width:100%;min-height:48px;border-radius:var(--radius-md)">
            Đăng Nhập / Đăng Ký
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- COMMAND PALETTE MODAL (CTRL+K FUZZY SEARCH) -->
  <div class="cmd-palette-backdrop" id="cmdPaletteModal" onclick="if(event.target===this) closeCmdPalette()">
    <div class="cmd-palette-box">
      <div class="cmd-input-wrap">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--text-muted);flex-shrink:0"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" class="cmd-search-input" id="cmdSearchInput" placeholder="Tìm kiếm nhanh 100+ thực phẩm, sốt, mâm cơm (Gõ để tìm)..." autocomplete="off">
        <kbd class="cmd-kbd" onclick="closeCmdPalette()" style="cursor:pointer">ESC</kbd>
      </div>
      <div class="cmd-results-list" id="cmdResultsList">
        <div style="padding:24px 20px;text-align:center;color:var(--text-muted);font-size:13.5px;display:flex;align-items:center;justify-content:center;gap:8px">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--c-wine-bordeaux)"><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
          <span>Nhập tên nguyên liệu, loại thịt, rau củ hoặc sốt để tìm kiếm tức thì...</span>
        </div>
      </div>
    </div>
  </div>
