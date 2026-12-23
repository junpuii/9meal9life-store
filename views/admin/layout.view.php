<?php
// Safe declarations for standalone IDE analysis
require_once dirname(__DIR__, 2) . '/config/database.php';
$page_title                 = $page_title ?? '9MEAL9LIFE - Quản Trị Hệ Thống';
$activeTab                  = $activeTab ?? 'dashboard';
$statNewOrders              = $statNewOrders ?? 0;
$statOrders                 = $statOrders ?? 0;
$statCustomers              = $statCustomers ?? 0;
$statUnreadFeedback         = $statUnreadFeedback ?? 0;
$feedbackCount              = $feedbackCount ?? 0;
$statProducts               = $statProducts ?? 0;
$categories                 = $categories ?? [];
$voucherCount               = $voucherCount ?? 0;
$articleCount               = $articleCount ?? 0;
$adminCount                 = $adminCount ?? 0;
$adminName                  = $_SESSION['user']['name'] ?? $_SESSION['admin_user']['HoTen'] ?? ($adminName ?? 'Ban Quản Trị Hệ Thống');
$activeTabNames             = $activeTabNames ?? [];
$adminTabIntros             = $adminTabIntros ?? [];
$adminTabMetrics            = $adminTabMetrics ?? [];
$msg                        = $msg ?? '';
$msgType                    = $msgType ?? 'success';
$statLowStock               = $statLowStock ?? 0;
$lowStockItems              = $lowStockItems ?? [];
$mealRecommendationGroups   = $mealRecommendationGroups ?? [];
$analyticsJson              = $analyticsJson ?? '{}';
?>
<!DOCTYPE html>

<html lang="vi">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title><?= e($page_title) ?></title>

  

  <!-- GOOGLE FONTS BE VIETNAM PRO & INTER -->

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <?php
    $adminStaticRootDir = dirname(__DIR__, 2);
    $adminBentoCssFile = $adminStaticRootDir . '/css/admin-liquid-bento.css';
    $adminBentoJsFile  = $adminStaticRootDir . '/js/admin-liquid-bento.js';
    $adminCssExpFile   = $adminStaticRootDir . '/css/admin-experience.css';
    $adminMotionCssFile = $adminStaticRootDir . '/css/motion.css';
    $adminMotionJsFile  = $adminStaticRootDir . '/js/motion.js';
    $adminDbMotionCssFile = $adminStaticRootDir . '/css/designbookmark-motion.css';
    $adminDbMotionJsFile  = $adminStaticRootDir . '/js/designbookmark-motion.js';
    $adminBentoCssVer  = file_exists($adminBentoCssFile) ? filemtime($adminBentoCssFile) : time();
    $adminBentoJsVer   = file_exists($adminBentoJsFile) ? filemtime($adminBentoJsFile) : time();
    $adminCssExpVer    = file_exists($adminCssExpFile) ? filemtime($adminCssExpFile) . '-' . filesize($adminCssExpFile) : '1.0';
    $adminMotionCssVer = file_exists($adminMotionCssFile) ? filemtime($adminMotionCssFile) : time();
    $adminMotionJsVer  = file_exists($adminMotionJsFile) ? filemtime($adminMotionJsFile) : time();
    $adminDbMotionCssVer = file_exists($adminDbMotionCssFile) ? filemtime($adminDbMotionCssFile) : time();
    $adminDbMotionJsVer  = file_exists($adminDbMotionJsFile) ? filemtime($adminDbMotionJsFile) : time();
  ?>
  <link rel="stylesheet" href="css/admin-liquid-bento.css?v=<?= $adminBentoCssVer ?>">
  <link rel="stylesheet" href="css/motion.css?v=<?= $adminMotionCssVer ?>">
  <link rel="stylesheet" href="css/designbookmark-motion.css?v=<?= $adminDbMotionCssVer ?>">
  <script src="js/admin-liquid-bento.js?v=<?= $adminBentoJsVer ?>" defer></script>
  <script src="js/motion.js?v=<?= $adminMotionJsVer ?>" defer></script>
  <script src="js/designbookmark-motion.js?v=<?= $adminDbMotionJsVer ?>" defer></script>
  <link rel="stylesheet" href="css/admin-experience.css?v=<?= $adminCssExpVer ?>">


  <!-- CHART.JS 4.4.1 (LOADED FOR ALL ADMIN TABS TO ENSURE SEAMLESS SPA TRANSITIONS) -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>(function(){try{if(window.innerWidth>=992&&localStorage.getItem('9meal_admin_sidebar_collapsed')==='1'){document.documentElement.classList.add('admin-sidebar-collapsed-init');document.documentElement.style.setProperty('--admin-sidebar-w','76px');}}catch(e){}})();</script>
</head>

<body class="admin-body admin-page-<?= e($activeTab) ?>">

  <!-- MOBILE TOPBAR (< 992px) -->
  <div class="admin-mobile-topbar">
    <button type="button" class="admin-mobile-menu-toggle" id="adminMenuToggle" aria-label="Mở menu">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
    </button>
    <div class="admin-mobile-brand">
      <div class="brand-icon-wrap" style="width:30px;height:30px">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="color:#E30B5C"><path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12A10 10 0 0 1 12 2z"/><path d="M12 6v6l4 2"/></svg>
      </div>
      <span class="brand-name" style="font-weight:900;color:#2D0212">9MEAL<span style="color:#E30B5C">9LIFE</span></span>
      <span class="brand-badge-os" style="background:#880737;color:#FFF">OS</span>
    </div>
    <a href="index.php" target="_blank" class="admin-mobile-store-btn" title="Xem cửa hàng">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
    </a>
  </div>

  <div class="admin-layout-wrapper">
    <!-- BACKDROP FOR MOBILE DRAWER -->
    <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>

    <!-- LEFT SIDEBAR NAVIGATION -->
    <aside class="admin-sidebar" id="adminSidebar">
      <!-- SIDEBAR BRAND HAUTE-CUISINE -->
      <div class="sidebar-brand-box">
        <a href="admin.php?tab=dashboard" class="sidebar-brand-link" style="text-decoration:none">
          <div class="brand-icon-wrap">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="color:#E30B5C"><path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12A10 10 0 0 1 12 2z"/><path d="M12 6v6l4 2"/></svg>
          </div>
          <div class="brand-text-wrap">
            <div class="brand-title">9MEAL<span style="color:#E30B5C">9LIFE</span></div>
            <div class="brand-sub">KITCHEN OS · HAUTE-CUISINE</div>
          </div>
        </a>
        <?php $isAdminAppleOS = (bool)preg_match('/Macintosh|Mac OS X|iPhone|iPad|iPod/i', $_SERVER['HTTP_USER_AGENT'] ?? ''); $sidebarShortcut = $isAdminAppleOS ? '⌘B' : 'Ctrl+B'; ?>
        <button type="button" class="admin-sidebar-collapse-btn" id="adminSidebarCollapseBtn" aria-label="Thu gọn thanh bên" aria-expanded="true" title="Thu gọn thanh bên (<?= $sidebarShortcut ?>)">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 6.5 9 12l5.5 5.5"/></svg>
        </button>
        <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Đóng menu">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <!-- SIDEBAR NAVIGATION MENU -->
      <nav class="sidebar-nav">
        <div class="sidebar-spring-pill" id="sidebarSpringPill" aria-hidden="true"></div>
        <!-- GROUP 1: ĐIỀU HÀNH -->
        <div class="nav-group-title">Quản Trị Điều Hành</div>
        <a href="admin.php?tab=dashboard" class="nav-item <?= $activeTab === 'dashboard' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg></span>
          <span class="nav-label">Bảng Tổng Quan</span>
        </a>
        <a href="admin.php?tab=ai_logs" class="nav-item <?= $activeTab === 'ai_logs' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"></path></svg></span>
          <span class="nav-label">Bếp Trưởng AI Logs</span>
        </a>

        <!-- GROUP 2: BÁN HÀNG & ĐƠN HÀNG -->
        <div class="nav-group-title">Vận Hành Đơn Hàng</div>
        <a href="admin.php?tab=orders" class="nav-item <?= $activeTab === 'orders' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></span>
          <span class="nav-label">Quản Lý Đơn Hàng</span>
          <?php if ($statNewOrders > 0): ?>
            <span class="nav-badge-alert"><?= $statNewOrders ?></span>
          <?php else: ?>
            <span class="nav-count"><?= $statOrders ?></span>
          <?php endif; ?>
        </a>
        <a href="admin.php?tab=customers" class="nav-item <?= $activeTab === 'customers' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M20 8v6M23 11h-6"></path></svg></span>
          <span class="nav-label">Khách Hàng</span>
          <span class="nav-count"><?= $statCustomers ?></span>
        </a>
        <a href="admin.php?tab=feedback" class="nav-item <?= $activeTab === 'feedback' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg></span>
          <span class="nav-label">Góp Ý & Liên Hệ</span>
          <?php if ($statUnreadFeedback > 0): ?>
            <span class="nav-badge-warning"><?= $statUnreadFeedback ?></span>
          <?php else: ?>
            <span class="nav-count"><?= $feedbackCount ?></span>
          <?php endif; ?>
        </a>
        <a href="admin.php?tab=reviews" class="nav-item <?= $activeTab === 'reviews' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg></span>
          <span class="nav-label">Đánh Giá Khách Hàng</span>
        </a>

        <!-- GROUP 3: KHO THỰC PHẨM & NỘI DUNG -->
        <div class="nav-group-title">Kho Thực Phẩm & CMS</div>
        <a href="admin.php?tab=products" class="nav-item <?= $activeTab === 'products' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"></path></svg></span>
          <span class="nav-label">Kho Thực Phẩm</span>
          <span class="nav-count"><?= $statProducts ?></span>
        </a>
        <a href="admin.php?tab=categories" class="nav-item <?= $activeTab === 'categories' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg></span>
          <span class="nav-label">Danh Mục Món</span>
          <span class="nav-count"><?= count($categories) ?></span>
        </a>
        <a href="admin.php?tab=vouchers" class="nav-item <?= $activeTab === 'vouchers' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path><path d="M13 5v2"></path><path d="M13 17v2"></path><path d="M13 11v2"></path></svg></span>
          <span class="nav-label">Quản Lý Voucher</span>
          <span class="nav-count"><?= $voucherCount ?></span>
        </a>
        <a href="admin.php?tab=articles" class="nav-item <?= in_array($activeTab, ['articles', 'camnang']) ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path><path d="M6 6h10"></path><path d="M6 10h10"></path></svg></span>
          <span class="nav-label">Cẩm Nang Ẩm Thực</span>
          <span class="nav-count"><?= $articleCount ?></span>
        </a>

        <!-- GROUP 4: HỆ THỐNG -->
        <div class="nav-group-title">Hệ Thống Bảo Mật</div>
        <a href="admin.php?tab=admins" class="nav-item <?= $activeTab === 'admins' ? 'active' : '' ?>">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></span>
          <span class="nav-label">Tài Khoản Quản Trị</span>
          <span class="nav-count"><?= $adminCount ?></span>
        </a>
      </nav>

      <!-- SIDEBAR FOOTER: USER PROFILE -->
      <div class="sidebar-user-footer">
        <div class="sidebar-user-chip">
          <div class="user-avatar-badge"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div>
          <div class="user-info-text">
            <div class="user-name-label"><?= e($adminName) ?></div>
            <div class="user-role-label"><span class="dot-online"></span> Quản trị viên</div>
          </div>
        </div>
        <a href="logout.php" class="sidebar-logout-btn" title="Đăng Xuất Khỏi Hệ Thống">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
        </a>
      </div>
    </aside>

    <!-- MAIN WORKSPACE -->
    <div class="admin-main-viewport">
      <header class="admin-topbar">
        <div class="topbar-left">
          <div class="topbar-breadcrumb">
            <span class="bc-home" style="font-weight:900;color:#2D0212">9MEAL<span style="color:#E30B5C">9LIFE</span> ADMIN</span>
            <span class="bc-sep">/</span>
            <span class="bc-active"><?= e($activeTabNames[$activeTab] ?? 'Quản Trị') ?></span>
          </div>
          <div class="topbar-status-badge">
            <span class="status-pulse-dot"></span>
            <span>Hệ Thống Trực Tuyến · CSDL Đồng Bộ MySQL</span>
          </div>
        </div>
        <div class="topbar-right">
          <!-- ADMIN COMMAND PALETTE (#db-command-palette, Ctrl K / ⌘K) -->
          <div class="nav-cmd-anchor admin-cmd-anchor" id="adminCmdAnchor">
            <div class="nav-cmd-pal">
              <button type="button" class="nav-cmd-trig" aria-label="Tìm nhanh tính năng quản trị">
                <span class="nav-cmd-ico" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                </span>
                <span class="nav-cmd-ph">Đi nhanh tab...</span>
                <kbd><?= $isAdminAppleOS ? '⌘K' : 'Ctrl K' ?></kbd>
              </button>
              <div class="nav-cmd-box">
                <div class="nav-cmd-q">
                  <span class="nav-cmd-ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                  </span>
                  <input type="text" placeholder="Gõ tên tab (Đơn hàng, Kho, Voucher...)" autocomplete="off" spellcheck="false" aria-label="Tìm nhanh mục quản trị">
                  <kbd class="nav-cmd-esc" title="Đóng (ESC)">ESC</kbd>
                </div>
                <ul class="nav-cmd-res" role="listbox" aria-label="Kết quả điều hướng quản trị">
                  <div class="nav-cmd-hl" aria-hidden="true"></div>
                </ul>
              </div>
            </div>
          </div>

          <a href="index.php" target="_blank" class="topbar-btn btn-store">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            <span>Xem Cửa Hàng</span>
          </a>
          <button type="button" onclick="window.location.reload()" class="topbar-btn btn-refresh" title="Làm mới dữ liệu">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"></polyline><polyline points="1 20 1 14 7 14"></polyline><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
          </button>
        </div>
      </header>

      <div class="admin-main-container">

      <?php if ($activeTab !== 'dashboard' && isset($adminTabIntros[$activeTab])): $tabIntro = $adminTabIntros[$activeTab]; ?>
        <section class="admin-tab-intro" aria-labelledby="admin-tab-title">
          <div class="admin-tab-intro-copy">
            <div class="admin-tab-intro-eyebrow"><?= e($tabIntro['eyebrow']) ?> · 9MEAL9LIFE ADMIN</div>
            <h1 id="admin-tab-title"><?= e($tabIntro['title']) ?></h1>
            <p><?= e($tabIntro['description']) ?></p>
          </div>
          <div class="admin-tab-intro-metric"><?= e($tabIntro['metric']) ?></div>
        </section>
        <?php if (!empty($adminTabMetrics[$activeTab])): ?>
          <section class="admin-module-metrics" aria-label="Chỉ số <?= e($tabIntro['title']) ?>">
            <?php foreach ($adminTabMetrics[$activeTab] as $moduleMetric): ?>
              <article class="admin-module-metric">
                <span class="admin-module-metric-icon <?= e($moduleMetric['tone']) ?>" aria-hidden="true"><?= e($moduleMetric['icon']) ?></span>
                <div class="admin-module-metric-copy">
                  <div class="admin-module-metric-label"><?= e($moduleMetric['label']) ?></div>
                  <div class="admin-module-metric-value"><?= e($moduleMetric['value']) ?></div>
                  <div class="admin-module-metric-hint"><?= e($moduleMetric['hint'] ?? $moduleMetric['sub'] ?? '') ?></div>
                </div>
              </article>
            <?php endforeach; ?>
          </section>
        <?php endif; ?>
      <?php endif; ?>



    <!-- THANH THÔNG BÁO HOẠT ĐỘNG (REALTIME ALERT BAR) -->

    <div style="display:flex;gap:14px;margin-bottom:20px;flex-wrap:wrap">

      <?php if ($statNewOrders > 0): ?>
        <div class="alert-bar-card" style="flex:1;min-width:280px;display:flex;align-items:center;justify-content:space-between">
          <div style="display:flex;align-items:center;gap:12px">
            <div style="width:36px;height:36px;border-radius:8px;background:#FEE2E2;display:flex;align-items:center;justify-content:center;color:#E30B5C">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            </div>
            <div>
              <strong style="color:#0F172A;font-size:14px;display:block"><?= $statNewOrders ?> Đơn Hàng Mới Cần Chuẩn Bị</strong>
              <span style="font-size:12.5px;color:#64748B">Bếp trưởng đã nhận đơn, nguyên liệu cần sẵn sàng để giao.</span>
            </div>
          </div>
          <?php if ($activeTab === 'orders'): ?>
            <button type="button" onclick="window.scrollTo({top: 400, behavior: 'smooth'})" class="btn btn-primary" style="height:34px;padding:0 14px;font-size:12px">Đang Xem Đơn</button>
          <?php else: ?>
            <a href="admin.php?tab=orders" class="btn btn-primary" style="height:34px;padding:0 14px;font-size:12px">Xem Đơn Hàng ➔</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>



      <?php if ($statUnreadFeedback > 0): ?>
        <div class="alert-bar-card warning" style="flex:1;min-width:280px;display:flex;align-items:center;justify-content:space-between">
          <div style="display:flex;align-items:center;gap:12px">
            <div style="width:36px;height:36px;border-radius:8px;background:#FEF3C7;display:flex;align-items:center;justify-content:center;color:#D97706">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div>
              <strong style="color:#0F172A;font-size:14px;display:block"><?= $statUnreadFeedback ?> Góp Ý & Phản Hồi Mới</strong>
              <span style="font-size:12.5px;color:#64748B">Ý kiến khách hàng cần quản trị viên xem và giải đáp.</span>
            </div>
          </div>
          <?php if ($activeTab === 'feedback'): ?>
            <button type="button" onclick="openFirstPendingFeedbackModal()" class="btn btn-outline" style="height:34px;padding:0 14px;font-size:12px;background:#D97706;color:#fff;border-color:#D97706;font-weight:700;cursor:pointer">🔍 Mở Xem Góp Ý</button>
          <?php else: ?>
            <a href="admin.php?tab=feedback" class="btn btn-outline" style="height:34px;padding:0 14px;font-size:12px">Xem Góp Ý ➔</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </div>



    <!-- THÔNG BÁO FLASH -->

    <?php if ($msg !== ''): ?>

      <div style="background:<?= $msgType === 'success' ? '#ECFDF5' : '#FEF2F2' ?>;color:<?= $msgType === 'success' ? '#065F46' : '#991B1B' ?>;border:1px solid <?= $msgType === 'success' ? '#A7F3D0' : '#FECACA' ?>;border-radius:12px;padding:14px 18px;margin-bottom:20px;font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px">

        <span><?= $msgType === 'success' ? '✅' : '⚠️' ?></span> <span><?= e($msg) ?></span>

      </div>

    <?php endif; ?>



    <!-- CẢNH BÁO TỒN KHO DƯỚI 10 -->

    <?php if ($statLowStock > 0 && $activeTab === 'dashboard'): ?>

      <div style="background:#FFF1F2;border:1.5px solid #F43F5E;border-radius:16px;padding:18px 22px;margin-bottom:24px">

        <div style="display:flex;align-items:center;gap:10px;color:#BE123C;font-weight:800;font-size:15px;margin-bottom:8px">

          <span style="font-size:20px">🚨</span> CẢNH BÁO: CÓ <?= $statLowStock ?> SET MÂM CƠM SẮP HẾT HÀNG (DƯỚI 10 SUẤT)!

        </div>

        <p style="color:#881337;font-size:13.5px;margin:0 0 12px">Kho vận cần lập tức sơ chế bổ sung nguyên liệu để đáp ứng khung giờ giao hàng cao điểm.</p>

        <div style="display:flex;gap:10px;flex-wrap:wrap">

          <?php foreach ($lowStockItems as $l): ?>

            <form method="POST" action="admin.php?tab=<?= e($activeTab) ?>" style="display:inline-flex;align-items:center;background:#fff;padding:6px 12px;border-radius:8px;border:1px solid #FECDD3;gap:8px">
              <?= csrfField() ?>
              <input type="hidden" name="action" value="restock_product">

              <input type="hidden" name="ma_sp" value="<?= e($l['MaSP']) ?>">

              <span style="font-size:13px;font-weight:700"><?= e($l['TenSP']) ?>: <strong style="color:#E11D48"><?= $l['TonKho'] ?> suất</strong></span>

              <input type="number" name="add_qty" value="50" min="10" max="500" style="width:60px;padding:4px;border:1px solid #CBD5E1;border-radius:4px;font-size:12px">

              <button type="submit" style="background:#E11D48;color:#fff;border:none;padding:5px 10px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer">+ Nhập kho</button>

            </form>

          <?php endforeach; ?>

        </div>

      </div>

    <?php endif; ?>



    <!-- ========================================== -->

    <!-- TAB VIEWS ROUTING (SAFE RESOLUTION - ZERO DUPLICATE PATH) -->

    <!-- ========================================== -->

    <?php
    // Chuan hoa thu muc admin subviews, dam bao tim dung file tuyet doi
    $adminViewsDir = __DIR__;
    if (!file_exists($adminViewsDir . '/dashboard.php') && file_exists($adminViewsDir . '/admin_views/dashboard.php')) {
        $adminViewsDir = $adminViewsDir . '/admin_views';
    }
    ?>

    <?php require $adminViewsDir . '/dashboard.php'; ?>

    <?php require $adminViewsDir . '/orders.php'; ?>

    <?php require $adminViewsDir . '/products.php'; ?>

    <?php require $adminViewsDir . '/vouchers.php'; ?>

    <?php require $adminViewsDir . '/feedback.php'; ?>

    <?php require $adminViewsDir . '/categories.php'; ?>

    <?php require $adminViewsDir . '/reviews.php'; ?>

    <?php require $adminViewsDir . '/ai_logs.php'; ?>

    <?php require $adminViewsDir . '/articles.php'; ?>

    <?php require $adminViewsDir . '/customers.php'; ?>

    <?php require $adminViewsDir . '/admins.php'; ?>

</div> <!-- /.admin-main-container -->
    </div> <!-- /.admin-main-viewport -->
  </div> <!-- /.admin-layout-wrapper -->

  <script>
    // Toggle Mobile Sidebar Drawer
    (function() {
      var toggle = document.getElementById('adminMenuToggle');
      var sidebar = document.getElementById('adminSidebar');
      var backdrop = document.getElementById('adminSidebarBackdrop');
      var closeBtn = document.getElementById('sidebarCloseBtn');
      if (toggle && sidebar && backdrop) {
        toggle.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          sidebar.classList.toggle('open');
          backdrop.classList.toggle('open');
          if (typeof window.syncSidebarSpringPill === 'function') {
            requestAnimationFrame(() => window.syncSidebarSpringPill(null, false));
          }
        });
        if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
          e.preventDefault();
          sidebar.classList.remove('open');
          backdrop.classList.remove('open');
        });
      }
      backdrop.addEventListener('click', function(e) {
          e.preventDefault();
          sidebar.classList.remove('open');
          backdrop.classList.remove('open');
        });
      }
    })();

    function setProductPrefix(prefix) {

      var input = document.getElementById('input_ma_sp');

      if (!input) return;

      var cur = input.value.trim();

      cur = cur.replace(/^(NL_|SOT_|SET_)/i, '');

      input.value = prefix + cur;

      input.focus();

    }



    function autoUpdatePrefix(val) {

      if (val === 'nguyen_lieu') setProductPrefix('NL_');
      else if (val === 'sot') setProductPrefix('SOT_');
      else if (val === 'gia_vi') setProductPrefix('GV_');
      else if (val === 'set_mon') setProductPrefix('SET_');

    }

  </script>


<!-- =============================================================================
     PRODUCT EDIT MODAL (SỬA TOÀN DIỆN THÔNG TIN & ĐỔI ẢNH MÓN ĂN)
     ============================================================================= -->
<div id="editProductModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.65);backdrop-filter:blur(6px);z-index:99999;align-items:center;justify-content:center;padding:16px;box-sizing:border-box">
  <div style="background:#FFFFFF;border-radius:20px;max-width:760px;width:100%;max-height:92vh;overflow-y:auto;box-shadow:0 24px 60px rgba(0,0,0,0.3);border:1px solid rgba(136,7,55,0.15);box-sizing:border-box">
    
    <!-- Modal Header -->
    <div style="background:#5B0425;color:#fff;padding:18px 24px;border-radius:20px 20px 0 0;display:flex;justify-content:space-between;align-items:center">
      <div style="display:flex;align-items:center;gap:10px">
        <span style="font-size:20px">🍲</span>
        <h3 style="margin:0;font-size:18px;font-weight:800;color:#fff">Chỉnh Sửa Toàn Diện Thông Tin & Hình Ảnh Món Ăn</h3>
      </div>
      <button type="button" onclick="closeEditProductModal()" style="background:transparent;border:none;color:#fff;font-size:22px;cursor:pointer;line-height:1">✕</button>
    </div>

    <!-- Modal Form -->
    <form method="POST" action="admin.php?tab=products" enctype="multipart/form-data" style="padding:24px" id="editProductFullForm">
      <?= csrfField() ?>
      <input type="hidden" name="action" value="update_product_full">
      <input type="hidden" name="ma_sp" id="edit_modal_masp">

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Mã sản phẩm (Cố định):</label>
          <div id="edit_modal_masp_display" style="padding:10px 14px;background:#F1F5F9;border-radius:8px;font-weight:800;color:#0F172A;font-size:14px"></div>
        </div>
        <div>
          <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Danh mục món ăn *</label>
          <select name="ma_dm" id="edit_modal_madm" required style="width:100%;min-height:44px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px">
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int)$cat['MaDM'] ?>"><?= e($cat['TenDM']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div style="margin-bottom:16px">
        <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Tên món ăn (Chuẩn vị ẩm thực, không từ rườm rà) *</label>
        <input type="text" name="ten_sp" id="edit_modal_tensp" required placeholder="Ví dụ: Ba chỉ kho tiêu" style="width:100%;min-height:44px;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box">
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:16px">
        <div>
          <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Giá bán (đ) *</label>
          <input type="number" name="gia_ban" id="edit_modal_giaban" required min="1000" step="1000" style="width:100%;min-height:44px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box">
        </div>
        <div>
          <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Giá gốc (đ)</label>
          <input type="number" name="gia_goc" id="edit_modal_giagoc" min="0" step="1000" style="width:100%;min-height:44px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box">
        </div>
        <div>
          <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Số lượng tồn kho *</label>
          <input type="number" name="ton_kho" id="edit_modal_tonkho" required min="0" style="width:100%;min-height:44px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box">
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:16px">
        <div>
          <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Đơn vị tính</label>
          <input type="text" name="don_vi_tinh" id="edit_modal_donvitinh" placeholder="Khay 300g / Suất" style="width:100%;min-height:44px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box">
        </div>
        <div>
          <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Calo (kcal)</label>
          <input type="number" name="calo" id="edit_modal_calo" min="0" placeholder="450" style="width:100%;min-height:44px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box">
        </div>
        <div>
          <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Thời gian nấu (phút)</label>
          <input type="number" name="thoi_gian_nau" id="edit_modal_thoigian" min="1" placeholder="9" style="width:100%;min-height:44px;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;box-sizing:border-box">
        </div>
      </div>

      <details style="margin-bottom:16px;border:1px solid #E2E8F0;border-radius:10px;padding:12px">
        <summary style="font-size:12.5px;font-weight:700;color:#1E293B;cursor:pointer">Nhóm gợi ý trên trang chủ</summary>
        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin-top:12px">
          <?php foreach ($mealRecommendationGroups as $groupKey => $group): ?>
            <label style="display:flex;align-items:flex-start;gap:7px;font-size:12px;line-height:1.35;color:#475569">
              <input type="checkbox" name="nhom_goi_y[]" value="<?= e($groupKey) ?>" class="edit-meal-group-checkbox" style="margin:1px 0 0">
              <span><?= e($group['label']) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
        <p style="font-size:11.5px;color:#64748B;margin:8px 0 0">Mặt hàng loại sốt không hiển thị như món gợi ý.</p>
      </details>

      <!-- QUẢN LÝ HÌNH ẢNH MÓN ĂN TRỰC QUAN -->
      <div style="background:#FDFBFC;border:1px dashed #880737;border-radius:14px;padding:18px;margin-bottom:20px">
        <label style="font-size:13px;font-weight:800;color:#880737;display:block;margin-bottom:12px">
          🖼️ Quản Lý Hình Ảnh Món Ăn (Xem trước & Tải ảnh mới từ máy tính):
        </label>
        
        <div style="display:flex;gap:20px;align-items:center;flex-wrap:wrap">
          <div>
            <img id="editProductPreview" src="images/baroi_khotieu.jpg" alt="Preview ảnh món" style="width:120px;height:120px;object-fit:cover;border-radius:12px;border:2px solid #E2E8F0;box-shadow:0 4px 12px rgba(0,0,0,0.08);display:block">
          </div>
          <div style="flex:1;min-width:260px">
            <div style="margin-bottom:10px">
              <label style="font-size:12px;font-weight:700;color:#475569;display:block;margin-bottom:4px">1. Tải file ảnh mới từ máy tính (JPG, PNG, WEBP):</label>
              <input type="file" name="hinh_anh_file" id="editProductFileInput" accept="image/*" onchange="previewSelectedImage(this)" style="font-size:13px">
            </div>
            <div>
              <label style="font-size:12px;font-weight:700;color:#475569;display:block;margin-bottom:4px">2. Hoặc giữ đường dẫn ảnh hiện tại:</label>
              <input type="text" name="hinh_anh_path" id="edit_modal_hinhanh" placeholder="images/ten_anh.jpg" style="width:100%;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box">
            </div>
          </div>
        </div>
      </div>

      <div style="margin-bottom:16px">
        <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Mô tả tóm tắt món ăn</label>
        <textarea name="mo_ta" id="edit_modal_mota" rows="2" style="width:100%;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box"></textarea>
      </div>

      <div style="margin-bottom:24px">
        <label style="font-size:12.5px;font-weight:700;color:#1E293B;display:block;margin-bottom:6px">Thành phần nguyên liệu & sốt đi kèm</label>
        <textarea name="thanh_phan" id="edit_modal_thanhphan" rows="2" style="width:100%;padding:8px 12px;border:1px solid #CBD5E1;border-radius:8px;font-size:13px;box-sizing:border-box"></textarea>
      </div>

      <div style="display:flex;gap:12px;justify-content:flex-end">
        <button type="button" onclick="closeEditProductModal()" style="min-height:44px;padding:10px 20px;border:1px solid #CBD5E1;background:#fff;border-radius:10px;font-weight:600;cursor:pointer">Đóng / Hủy</button>
        <button type="submit" style="min-height:44px;padding:10px 28px;background:linear-gradient(135deg, #E30B5C 0%, #880737 100%);color:#fff;border:none;border-radius:10px;font-weight:800;cursor:pointer;box-shadow:0 4px 14px rgba(227,11,92,0.3)">Lưu Thay Đổi</button>
      </div>
    </form>
  </div>
</div>

<script>
window.removeVietnameseTones = window.removeVietnameseTones || function (str) {
  if (!str) return '';
  return str.toString().normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .replace(/[đĐ]/g, m => (m === 'đ' ? 'd' : 'd'))
    .toLowerCase()
    .trim();
};

window.matchesSearch = window.matchesSearch || function (text, query) {
  if (!query) return true;
  if (!text) return false;
  const qLower = query.toLowerCase().trim();
  const textLower = text.toLowerCase();
  if (textLower.includes(qLower)) return true;
  const qNorm = window.removeVietnameseTones(qLower);
  const textNorm = window.removeVietnameseTones(textLower);
  return textNorm.includes(qNorm);
};

function openEditProductModal(p) {
  document.getElementById('edit_modal_masp').value = p.MaSP || '';
  document.getElementById('edit_modal_masp_display').textContent = p.MaSP || '';
  document.getElementById('edit_modal_tensp').value = p.TenSP || '';
  document.getElementById('edit_modal_madm').value = p.MaDM || 1;
  document.getElementById('edit_modal_giaban').value = p.GiaBan || 0;
  document.getElementById('edit_modal_giagoc').value = p.GiaGoc || 0;
  document.getElementById('edit_modal_tonkho').value = p.TonKho || 0;
  document.getElementById('edit_modal_donvitinh').value = p.DonViTinh || 'Suất';
  document.getElementById('edit_modal_calo').value = p.Calo || 450;
  document.getElementById('edit_modal_thoigian').value = p.ThoiGianNau || 9;
  document.getElementById('edit_modal_hinhanh').value = p.HinhAnh || '';
  document.getElementById('edit_modal_mota').value = p.MoTa || '';
  document.getElementById('edit_modal_thanhphan').value = p.ThanhPhan || '';
  const selectedMealGroups = new Set(Array.isArray(p.NhomGoiY) ? p.NhomGoiY : []);
  document.querySelectorAll('.edit-meal-group-checkbox').forEach(input => {
    input.checked = selectedMealGroups.has(input.value);
  });

  const imgPath = p.HinhAnh ? (p.HinhAnh.startsWith('http') || p.HinhAnh.startsWith('images/') ? p.HinhAnh : 'images/' + p.HinhAnh) : 'images/baroi_khotieu.jpg';
  document.getElementById('editProductPreview').src = imgPath;
  document.getElementById('editProductFileInput').value = '';

  document.getElementById('editProductModal').style.display = 'flex';
}

function closeEditProductModal() {
  document.getElementById('editProductModal').style.display = 'none';
}

function previewSelectedImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('editProductPreview').src = e.target.result;
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<!-- MODAL TRẢ LỜI GÓP Ý KHÁCH HÀNG -->
<div id="replyFeedbackModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(45,2,18,0.62);z-index:9999;align-items:center;justify-content:center;padding:16px">
  <div style="background:#fff;border-radius:18px;max-width:540px;width:100%;padding:26px;box-shadow:0 20px 40px rgba(0,0,0,0.25);position:relative">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #F1F5F9;padding-bottom:14px;margin-bottom:18px">
      <h3 style="margin:0;font-size:18px;font-weight:900;color:#2D0212">💬 Phản Hồi Khách Hàng: <span id="replyModalCustomerName"></span></h3>
      <button type="button" onclick="closeReplyModal()" style="background:none;border:none;font-size:22px;cursor:pointer;color:#94A3B8">✕</button>
    </div>
    <form method="POST" action="admin.php?tab=feedback">
      <?= csrfField() ?>
      <input type="hidden" name="action" value="reply_feedback">
      <input type="hidden" name="ma_lh" id="replyModalMaLH" value="0">
      <div style="margin-bottom:16px">
        <label style="display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:6px">Nội Dung Phản Hồi Của Bếp Trưởng 9MEAL9LIFE *</label>
        <textarea name="noi_dung_phan_hoi" id="replyModalContent" rows="5" required placeholder="Dạ 9MEAL9LIFE xin chào anh/chị! Chúng em đã ghi nhận ý kiến và xin giải đáp như sau..." style="width:100%;padding:12px;border:1.5px solid #CBD5E1;border-radius:10px;font-size:13.5px;box-sizing:border-box;font-family:inherit;outline:none"></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:10px">
        <button type="button" onclick="closeReplyModal()" style="background:#F1F5F9;color:#475569;border:none;padding:10px 18px;border-radius:8px;font-weight:700;cursor:pointer">Hủy Bỏ</button>
        <button type="submit" style="background:#880737;color:#fff;border:none;padding:10px 22px;border-radius:8px;font-weight:700;cursor:pointer">Gửi Phản Hồi Ngay</button>
      </div>
    </form>
  </div>
</div>

<script>
function openReplyModal(maLH, hoTen, phanHoiCu) {
  document.getElementById('replyModalMaLH').value = maLH;
  document.getElementById('replyModalCustomerName').textContent = hoTen;
  document.getElementById('replyModalContent').value = phanHoiCu || '';
  document.getElementById('replyFeedbackModal').style.display = 'flex';
}
function closeReplyModal() {
  document.getElementById('replyFeedbackModal').style.display = 'none';
}
</script>


<?php if ($activeTab === 'dashboard'): ?>
<script id="adminAnalyticsPayload" type="application/json"><?= $analyticsJson ?? '{}' ?></script>
<script>
  window.analyticsData = <?= $analyticsJson ?? '{}' ?>;
  if (typeof window.initAdminDashboardCharts === 'function') {
    window.initAdminDashboardCharts(window.analyticsData);
  }
</script>
<?php endif; ?>

<?php
$adminJsNavFile = ($adminStaticRootDir ?? dirname(__DIR__, 2)) . '/js/admin-navigation.js';
$adminJsExpFile = ($adminStaticRootDir ?? dirname(__DIR__, 2)) . '/js/admin-experience.js';
$adminJsNavVer = file_exists($adminJsNavFile) ? filemtime($adminJsNavFile) : '1.0';
$adminJsExpVer = file_exists($adminJsExpFile) ? filemtime($adminJsExpFile) : '1.0';
?>
<script src="js/admin-navigation.js?v=<?= $adminJsNavVer ?>"></script>
<?php if (!empty($_SESSION['_admin_sync_broadcast'])): 
  $syncPayloadJson = json_encode($_SESSION['_admin_sync_broadcast'], JSON_UNESCAPED_UNICODE);
  unset($_SESSION['_admin_sync_broadcast']);
?>
<script>
  (function() {
    const payload = <?= $syncPayloadJson ?>;
    if (typeof window.broadcastSyncEvent === 'function') {
      window.broadcastSyncEvent(payload.type, payload);
    }
  })();
</script>
<?php endif; ?>
<script src="js/admin-experience.js?v=<?= $adminJsExpVer ?>"></script>

</body>

</html>
