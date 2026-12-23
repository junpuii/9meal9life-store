/**
 * 9MEAL9LIFE - Master Admin Navigation & Experience Engine 2026
 * 100% GPU-Composited · Zero-Reflow · Seamless Multi-Page & SPA Transitions
 * Real-Time Cross-Tab Synchronization (BroadcastChannel & Storage fallback)
 *
 * Capabilities:
 * 1. Magnetic active pill on sidebar navigation with spring physics.
 * 2. Seamless tab switching without full screen flashes (View Transitions + fetch fallback).
 * 3. Breathing organic radar dots for order & AI assistant statuses.
 * 4. Ruby glow flash on table updates and order status progression.
 * 5. Real-time cross-tab live synchronization (BroadcastChannel '9meal_live_sync' & storage events).
 * 6. Background polling fallback (pollAdminLiveSync) via /api/live_sync_status.php.
 * 7. 100% Preservation of existing CRUD, forms, Chart.js, and table filter scripts.
 */

(function () {
  'use strict';

  // Feature detection
  const hasViewTransition = typeof document.startViewTransition === 'function';
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  // State
  let isNavigating = false;
  let currentActiveTab = null;
  let progressBarEl = null;

  // Cross-Tab Broadcast Channel
  let syncChannel = null;
  try {
    if (typeof window.BroadcastChannel !== 'undefined') {
      syncChannel = new BroadcastChannel('9meal_live_sync');
    }
  } catch (e) {
    syncChannel = null;
  }

  // =========================================================================
  // 1. TOP PROGRESS BAR (Visual feedback during fetch)
  // =========================================================================
  function getOrCreateProgressBar() {
    if (!progressBarEl) {
      progressBarEl = document.querySelector('.admin-tab-progress-bar');
      if (!progressBarEl) {
        progressBarEl = document.createElement('div');
        progressBarEl.className = 'admin-tab-progress-bar';
        progressBarEl.setAttribute('aria-hidden', 'true');
        document.body.appendChild(progressBarEl);
      }
    }
    return progressBarEl;
  }

  function startProgress() {
    const bar = getOrCreateProgressBar();
    bar.classList.remove('done');
    void bar.offsetWidth; // force reflow once for animation trigger
    bar.classList.add('active');
  }

  function endProgress() {
    const bar = getOrCreateProgressBar();
    bar.classList.add('done');
    setTimeout(() => {
      bar.classList.remove('active', 'done');
    }, 360);
  }

  // =========================================================================
  // 2. MAGNETIC ACTIVE PILL ON SIDEBAR NAVIGATION
  // =========================================================================
  let pillEl = null;
  let sidebarNavEl = null;
  let resizeRaf = null;

  function initMagneticPill() {
    pillEl = document.getElementById('sidebarSpringPill');
    sidebarNavEl = document.querySelector('.sidebar-nav');
    if (!pillEl || !sidebarNavEl) return;

    // Track active nav item
    const navItems = Array.from(sidebarNavEl.querySelectorAll('.nav-item'));
    if (!navItems.length) return;

    // Tắt hoàn toàn CSS transition để Spring Physics Solver tự do điều khiển 120fps không bị lag/trễ
    pillEl.style.setProperty('transition', 'none', 'important');

    // =========================================================================
    // DUAL STRETCHY SPRING PHYSICS ENGINE (Chuẩn DesignBookmark Luxury Motion)
    // - hlLead: Lò xo dẫn đầu (620, 36) - bứt tốc cực nhanh kéo dãn thân viên thuốc
    // - hlTrail: Lò xo theo đuôi (200, 20) - rượt đuổi chậm hơn, tạo độ nảy đàn hồi (overshoot)
    // - hlOp: Lò xo độ mờ (400, 32)
    // =========================================================================
    const hlLead = [620, 36];
    const hlTrail = [200, 20];
    const hlOp = [400, 32];

    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function createSpring(val, k, c) {
      if (prefersReduced) c = 2 * Math.sqrt(k);
      return { x: val, v: 0, t: val, k: k, c: c };
    }

    function tuneSpring(s, k, c) {
      s.k = k;
      s.c = prefersReduced ? (2 * Math.sqrt(k)) : c;
    }

    function stepSpring(s, dt) {
      const steps = Math.max(1, Math.min(8, Math.ceil(dt * 240)));
      const h = dt / steps;
      for (let i = 0; i < steps; i++) {
        const a = -s.k * (s.x - s.t) - s.c * s.v;
        s.v += a * h;
        s.x += s.v * h;
      }
    }

    function isSettled(s, eps = 0.2) {
      return Math.abs(s.x - s.t) < eps && Math.abs(s.v) < eps;
    }

    // 2 đầu lò xo: HT (Highlight Top) và HB (Highlight Bottom)
    const HT = createSpring(0, hlLead[0], hlLead[1]);
    const HB = createSpring(40, hlLead[0], hlLead[1]);
    const HO = createSpring(0, hlOp[0], hlOp[1]);

    let rafId = null;
    let lastTime = 0;
    let currentHoverIdx = -1;

    function renderDOM() {
      const top = Math.min(HT.x, HB.x);
      const height = Math.max(12, Math.abs(HB.x - HT.x));
      const opacity = Math.max(0, Math.min(1, HO.x));
      pillEl.style.transform = `translate3d(0, ${top.toFixed(2)}px, 0)`;
      pillEl.style.height = `${height.toFixed(2)}px`;
      pillEl.style.opacity = opacity.toFixed(3);
    }

    function loop(now) {
      if (!lastTime) lastTime = now;
      const dt = Math.min((now - lastTime) / 1000, 1 / 30);
      lastTime = now;

      stepSpring(HT, dt);
      stepSpring(HB, dt);
      stepSpring(HO, dt);

      renderDOM();

      if (isSettled(HT) && isSettled(HB) && isSettled(HO, 0.005)) {
        // Dừng loop khi đã về đích -> 0% CPU khi đứng yên
        rafId = null;
        lastTime = 0;
        HT.x = HT.t; HB.x = HB.t; HO.x = HO.t;
        HT.v = HB.v = HO.v = 0;
        renderDOM();
      } else {
        rafId = requestAnimationFrame(loop);
      }
    }

    function wakeLoop() {
      if (rafId === null) {
        lastTime = performance.now();
        rafId = requestAnimationFrame(loop);
      }
    }

    function getActiveNavItem() {
      return sidebarNavEl ? sidebarNavEl.querySelector('.nav-item.active') : null;
    }

    function movePillTo(element, instant = false) {
      if (!pillEl || !sidebarNavEl) return;
      if (!element || !element.isConnected) {
        HO.t = 0;
        if (instant || prefersReduced) {
          HO.x = 0; HO.v = 0;
          renderDOM();
        } else {
          wakeLoop();
        }
        currentHoverIdx = -1;
        return;
      }

      const top = element.offsetTop;
      const height = element.offsetHeight || 40;
      const bottom = top + height;
      const targetIdx = navItems.indexOf(element);

      if (instant || prefersReduced) {
        if (rafId !== null) {
          cancelAnimationFrame(rafId);
          rafId = null;
        }
        HT.x = HT.t = top;
        HB.x = HB.t = bottom;
        HT.v = HB.v = 0;
        HO.x = HO.t = 1;
        HO.v = 0;
        currentHoverIdx = targetIdx;
        renderDOM();
        return;
      }

      // Xác định hướng lướt chuột để kích hoạt co dãn chất lỏng (Liquid Jelly Stretch)
      if (currentHoverIdx < 0) {
        // Lần đầu di chuyển: gán điểm xuất phát rồi bung lò xo
        HT.x = HT.t = top;
        HB.x = HB.t = bottom;
        HT.v = HB.v = 0;
      } else if (targetIdx !== currentHoverIdx) {
        const isMovingDown = targetIdx > currentHoverIdx;
        if (isMovingDown) {
          // Lướt xuống dưới: Mép đáy (HB) dẫn đầu phóng nhanh, mép đỉnh (HT) rượt theo sau
          tuneSpring(HB, hlLead[0], hlLead[1]);
          tuneSpring(HT, hlTrail[0], hlTrail[1]);
        } else {
          // Lướt lên trên: Mép đỉnh (HT) dẫn đầu phóng nhanh, mép đáy (HB) rượt theo sau
          tuneSpring(HT, hlLead[0], hlLead[1]);
          tuneSpring(HB, hlTrail[0], hlTrail[1]);
        }
      }

      HT.t = top;
      HB.t = bottom;
      HO.t = 1;
      currentHoverIdx = targetIdx;
      wakeLoop();
    }

    // Gắn sự kiện lướt chuột co giãn đàn hồi cho toàn bộ các mục menu Sidebar
    navItems.forEach((item) => {
      item.addEventListener('mouseenter', () => {
        movePillTo(item);
      });
      item.addEventListener('focus', () => {
        movePillTo(item);
      });
    });

    // Khi chuột rời khỏi thanh điều hướng: Co giãn đàn hồi trở về đúng tab Active
    sidebarNavEl.addEventListener('mouseleave', () => {
      const activeItem = getActiveNavItem();
      if (activeItem) {
        movePillTo(activeItem);
      } else {
        HO.t = 0;
        currentHoverIdx = -1;
        wakeLoop();
      }
    });

    // Đặt vị trí ban đầu (không trễ, không FOUC)
    const initialActive = getActiveNavItem();
    if (initialActive) {
      movePillTo(initialActive, true);
    }

    // Quan sát tải font chữ để cập nhật lại tọa độ chuẩn xác từng pixel
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(() => {
        const active = getActiveNavItem();
        if (active) movePillTo(active, true);
      }).catch(() => {});
    }

    // Quan sát co giãn cửa sổ
    window.addEventListener('resize', () => {
      if (resizeRaf) cancelAnimationFrame(resizeRaf);
      resizeRaf = requestAnimationFrame(() => {
        const active = getActiveNavItem();
        if (active) movePillTo(active, true);
      });
    }, { passive: true });

    // Expose movePillTo helper cho toàn hệ thống SPA & DesignBookmark
    window.AdminNav = window.AdminNav || {};
    window.AdminNav.movePillTo = movePillTo;
  }

  // =========================================================================
  // 3. BREATHING ORGANIC RADAR DOTS (Order & AI Statuses)
  // =========================================================================
  function enhanceStatusRadarDots(scope = document) {
    // 1. Order status badges in tables
    const statusBadges = scope.querySelectorAll('.badge-status');
    statusBadges.forEach((badge) => {
      let dot = badge.querySelector('.status-indicator-dot, .pulse-radar-dot, span:first-child');
      const text = badge.textContent.trim().toLowerCase();

      // Determine appropriate color theme
      let theme = 'emerald';
      if (text.includes('nhận đơn') || text.includes('chờ')) {
        theme = 'blue';
      } else if (text.includes('sơ chế') || text.includes('đóng gói') || text.includes('chuẩn bị')) {
        theme = 'amber';
      } else if (text.includes('shipper') || text.includes('giao')) {
        theme = 'purple';
      } else if (text.includes('hủy')) {
        theme = 'ruby';
      } else if (text.includes('thành công') || text.includes('hoàn thành')) {
        theme = 'emerald';
      }

      if (dot && dot.childNodes.length === 0) {
        dot.classList.add('status-indicator-dot');
        dot.classList.remove('emerald', 'blue', 'amber', 'purple', 'ruby');
        dot.classList.add(theme);
      } else if (!dot) {
        // Prepend organic radar dot if absent
        dot = document.createElement('span');
        dot.className = `status-indicator-dot ${theme}`;
        badge.insertBefore(dot, badge.firstChild);
      }
    });

    // 2. AI assistant online status indicator
    const aiBadges = scope.querySelectorAll('.bento-badge-live, .bento-hero-pill-status');
    aiBadges.forEach((badge) => {
      const dot = badge.querySelector('.pulse-radar-dot');
      if (dot && !dot.classList.contains('emerald')) {
        dot.classList.add('emerald');
      }
    });
  }

  // =========================================================================
  // 4. RUBY GLOW FLASH ON TABLE UPDATES
  // =========================================================================
  function flashTableRow(target) {
    if (!target) return;
    const element = typeof target === 'string' ? document.querySelector(target) : target;
    if (!element) return;

    // Không để animation stagger/reveal cũ xung đột làm dòng bị ẩn opacity: 0
    element.classList.remove('is-staggered', 'db-motion-reveal', 'admin-table-row-enter', 'ruby-glow-flash');
    element.style.removeProperty('--stagger-idx');
    element.dataset.staggerDone = '1';
    void element.offsetWidth; // trigger reflow for animation restart
    element.classList.add('ruby-glow-flash');

    const cleanup = () => {
      element.classList.remove('ruby-glow-flash');
    };
    const firstCell = element.querySelector('td') || element;
    firstCell.addEventListener('animationend', cleanup, { once: true });
    setTimeout(cleanup, 1500);
  }

  // =========================================================================
  // 5. SCRIPT EXECUTION ENGINE (Safely evaluates dynamic scripts)
  // =========================================================================
  function executeTabScripts(container) {
    if (!container) return;
    const scripts = Array.from(container.querySelectorAll('script'));
    scripts.forEach((oldScript) => {
      const type = (oldScript.getAttribute('type') || '').toLowerCase().trim();
      if (type && type !== 'text/javascript' && type !== 'application/javascript' && type !== 'module') {
        return;
      }
      const newScript = document.createElement('script');
      // Copy attributes
      Array.from(oldScript.attributes).forEach((attr) => {
        newScript.setAttribute(attr.name, attr.value);
      });
      // Copy inline code
      newScript.textContent = oldScript.textContent;
      oldScript.parentNode.replaceChild(newScript, oldScript);
    });
  }

  // =========================================================================
  // 6. SEARCH & FILTER HELPER (setupAdminTabSearch)
  // =========================================================================
  window.setupAdminTabSearch = function (scope = document) {
    // Ensure all filter functions bind correctly when tabs change
    const searchInputs = scope.querySelectorAll('input[id*="SearchInput"], select[id*="Filter"]');
    searchInputs.forEach((input) => {
      // Re-trigger attached event listeners if any input value exists
      if (input.value && typeof input.onkeyup === 'function') {
        try { input.onkeyup(); } catch (e) {}
      }
      if (input.value && typeof input.onchange === 'function') {
        try { input.onchange(); } catch (e) {}
      }
    });
  };

  // =========================================================================
  // 7. SEAMLESS TAB SWITCHING (No Full-Screen Flashes)
  // =========================================================================
  function getTabNameFromUrl(urlString) {
    try {
      const parsed = new URL(urlString, window.location.href);
      return parsed.searchParams.get('tab') || 'dashboard';
    } catch (e) {
      return 'dashboard';
    }
  }

  function updateSidebarActiveState(newTab) {
    if (!sidebarNavEl) sidebarNavEl = document.querySelector('.sidebar-nav');
    if (!sidebarNavEl) return;

    const navItems = sidebarNavEl.querySelectorAll('.nav-item');
    let newActiveItem = null;

    navItems.forEach((item) => {
      const itemTab = getTabNameFromUrl(item.getAttribute('href') || '');
      const isMatch = itemTab === newTab || (newTab === 'camnang' && itemTab === 'articles');
      if (isMatch) {
        item.classList.add('active');
        newActiveItem = item;
      } else {
        item.classList.remove('active');
      }
    });

    if (window.AdminNav && typeof window.AdminNav.movePillTo === 'function') {
      window.AdminNav.movePillTo(newActiveItem);
    }
  }

  function closeMobileSidebarIfOpen() {
    const adminSidebar = document.getElementById('adminSidebar');
    const adminSidebarBackdrop = document.getElementById('adminSidebarBackdrop');
    if (adminSidebar) {
      adminSidebar.classList.remove('open', 'active');
    }
    if (adminSidebarBackdrop) {
      adminSidebarBackdrop.classList.remove('open', 'active');
    }
  }

  async function switchTab(url, options = { pushHistory: true }) {
    if (isNavigating) return;
    const targetTab = getTabNameFromUrl(url);

    // If clicking same tab and not back/forward, smoothly scroll to top
    if (targetTab === currentActiveTab && options.pushHistory) {
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    isNavigating = true;
    startProgress();

    // Optimistically update active indicator on sidebar
    updateSidebarActiveState(targetTab);

    try {
      const response = await fetch(url, {
        cache: 'no-store',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-Admin-Seamless': '1'
        }
      });

      if (!response.ok) {
        // Fallback to normal navigation if server returned error
        window.location.href = url;
        return;
      }

      const htmlText = await response.text();
      const parser = new DOMParser();
      const newDoc = parser.parseFromString(htmlText, 'text/html');

      const nextViewport = newDoc.querySelector('.admin-main-viewport') || newDoc.querySelector('.admin-main-container');
      const currentContainer = document.querySelector('.admin-main-container');

      if (!nextViewport || !currentContainer) {
        // Fallback to full navigation
        window.location.href = url;
        return;
      }

      const newContainer = newDoc.querySelector('.admin-main-container');

      // Helper to commit the DOM update cleanly without observer/GPU leaks
      const applyTabDOM = () => {
        window.__adminTabSwapping = true;
        try {
          // 0. Clean up previous tab charts & disconnect old observers to release detached DOM/VRAM
          if (typeof window.destroyAdminDashboardCharts === 'function') {
            window.destroyAdminDashboardCharts();
          }
          if (window.AdminExperience && typeof window.AdminExperience.reset === 'function') {
            window.AdminExperience.reset();
          }
          if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.resetAdminObservers === 'function') {
            window.DesignBookmarkMotion.resetAdminObservers();
          }
          if (window.CinematicMotion && window.CinematicMotion.throttler && typeof window.CinematicMotion.throttler.reset === 'function') {
            window.CinematicMotion.throttler.reset();
          }

          // 1. Update document title
          if (newDoc.title) {
            document.title = newDoc.title;
          }

          // 2. Update body classes (preserving transient runtime states like is-sidebar-animating)
          const wasSidebarAnimating = document.body.classList.contains('is-sidebar-animating');
          document.body.className = newDoc.body.className;
          if (wasSidebarAnimating) document.body.classList.add('is-sidebar-animating');

          // 3. Update topbar active breadcrumb + title bar if available
          const newBcActive = newDoc.querySelector('.topbar-breadcrumb .bc-active');
          const curBcActive = document.querySelector('.topbar-breadcrumb .bc-active');
          if (newBcActive && curBcActive) {
            curBcActive.textContent = newBcActive.textContent;
          }

          const newTitleBar = newDoc.querySelector('.admin-title-bar');
          const curTitleBar = document.querySelector('.admin-title-bar');
          if (newTitleBar && curTitleBar) {
            curTitleBar.outerHTML = newTitleBar.outerHTML;
          }

          // 4. Update topbar metrics if available
          const newMetrics = newDoc.querySelector('.admin-module-metrics');
          const curMetrics = document.querySelector('.admin-module-metrics');
          if (newMetrics && curMetrics) {
            curMetrics.outerHTML = newMetrics.outerHTML;
          }

          // 5. Replace main container HTML
          if (newContainer) {
            currentContainer.innerHTML = newContainer.innerHTML;
          }

          // 5b. Synchronize modals if updated in newDoc
          const newEditModal = newDoc.querySelector('#editProductModal');
          const curEditModal = document.querySelector('#editProductModal');
          if (newEditModal && curEditModal) {
            curEditModal.innerHTML = newEditModal.innerHTML;
          }
          const newReplyModal = newDoc.querySelector('#replyFeedbackModal');
          const curReplyModal = document.querySelector('#replyFeedbackModal');
          if (newReplyModal && curReplyModal) {
            curReplyModal.innerHTML = newReplyModal.innerHTML;
          }

          // 5c. Synchronize sidebar count badges across tabs
          const newSidebarNav = newDoc.querySelector('.sidebar-nav');
          if (newSidebarNav && sidebarNavEl) {
            newSidebarNav.querySelectorAll('.nav-item').forEach((newItem) => {
              const href = newItem.getAttribute('href');
              const curItem = sidebarNavEl.querySelector(`.nav-item[href="${href}"]`);
              if (curItem) {
                const newBadge = newItem.querySelector('.nav-count, .nav-badge-alert, .nav-badge-warning');
                const curBadge = curItem.querySelector('.nav-count, .nav-badge-alert, .nav-badge-warning');
                if (newBadge && curBadge) {
                  curBadge.className = newBadge.className;
                  curBadge.innerHTML = newBadge.innerHTML;
                } else if (newBadge && !curBadge) {
                  curItem.appendChild(newBadge.cloneNode(true));
                } else if (!newBadge && curBadge) {
                  curBadge.remove();
                }
              }
            });
          }

          // 6. Update URL in address bar
          if (options.pushHistory) {
            history.pushState({ tab: targetTab, url }, '', url);
          }
          currentActiveTab = targetTab;

          // 7. Dynamic tab script execution: Evaluate scripts cleanly within container
          executeTabScripts(currentContainer);

          // 8. Re-initialize tab-specific features with fresh analytics data
          if (targetTab === 'dashboard') {
            let payload = null;
            const payloadEl = currentContainer.querySelector('#adminAnalyticsPayload') || newDoc.querySelector('#adminAnalyticsPayload');
            if (payloadEl) {
              try { payload = JSON.parse(payloadEl.textContent); } catch (e) {}
            }
            if (typeof window.initAdminDashboardCharts === 'function') {
              window.initAdminDashboardCharts(payload);
            }
          }
          if (typeof window.initBentoCounters === 'function') {
            window.initBentoCounters(true);
          }
          if (window.AdminExperience && typeof window.AdminExperience.refresh === 'function') {
            window.AdminExperience.refresh(currentContainer);
          }
          if (typeof window.setupAdminTabSearch === 'function') {
            window.setupAdminTabSearch(currentContainer);
          }
          if (window.AdminMotionEnhancer && typeof window.AdminMotionEnhancer.init === 'function') {
            window.AdminMotionEnhancer.init(currentContainer);
          }
          if (window.DesignBookmarkMotion) {
            if (typeof window.DesignBookmarkMotion.init === 'function') {
              window.DesignBookmarkMotion.init(currentContainer);
            }
            if (typeof window.DesignBookmarkMotion.enhanceScope === 'function') {
              window.DesignBookmarkMotion.enhanceScope(currentContainer);
            }
            if (typeof window.DesignBookmarkMotion.refreshModalObservers === 'function') {
              window.DesignBookmarkMotion.refreshModalObservers();
            }
          }
          if (window.CinematicMotion && window.CinematicMotion.throttler && typeof window.CinematicMotion.throttler.observeNew === 'function') {
            window.CinematicMotion.throttler.observeNew(currentContainer);
          }

          // 9. Enhance status radar dots on newly injected tables
          enhanceStatusRadarDots(currentContainer);

          // 10. Close mobile sidebar if open
          closeMobileSidebarIfOpen();

          // 11. Scroll viewport to top
          window.scrollTo({ top: 0, behavior: 'instant' });
        } finally {
          window.__adminTabSwapping = false;
        }
      };

      // Scoped GPU-composited Crossfade-Rise on .admin-main-container (zero full-page ViewTransition VRAM spike!)
      if (!prefersReducedMotion.matches) {
        currentContainer.classList.remove('is-tab-entering');
        applyTabDOM();
        void currentContainer.offsetWidth;
        currentContainer.classList.add('is-tab-entering');
        currentContainer.addEventListener('animationend', () => {
          currentContainer.classList.remove('is-tab-entering');
        }, { once: true });
      } else {
        applyTabDOM();
      }

    } catch (err) {
      console.warn('Seamless navigation encountered an error, falling back:', err);
      window.location.href = url;
    } finally {
      endProgress();
      isNavigating = false;
    }
  }

  function syncSidebarBadgesFromDoc(newDoc) {
    const newSidebarNav = newDoc.querySelector('.sidebar-nav');
    if (!sidebarNavEl) sidebarNavEl = document.querySelector('.sidebar-nav');
    if (!newSidebarNav || !sidebarNavEl) return;
    newSidebarNav.querySelectorAll('.nav-item').forEach((newItem) => {
      const href = newItem.getAttribute('href');
      const curItem = sidebarNavEl.querySelector(`.nav-item[href="${href}"]`);
      if (curItem) {
        const newBadge = newItem.querySelector('.nav-count, .nav-badge-alert, .nav-badge-warning');
        const curBadge = curItem.querySelector('.nav-count, .nav-badge-alert, .nav-badge-warning');
        if (newBadge && curBadge) {
          curBadge.className = newBadge.className;
          curBadge.innerHTML = newBadge.innerHTML;
        } else if (newBadge && !curBadge) {
          curItem.appendChild(newBadge.cloneNode(true));
        } else if (!newBadge && curBadge) {
          curBadge.remove();
        }
      }
    });
  }

  function commitInPlaceRefresh(newDoc, highlightSelector = null) {
    const currentContainer = document.querySelector('.admin-main-container');
    const newContainer = newDoc.querySelector('.admin-main-container');
    if (!newContainer || !currentContainer) return;

    // Bảo toàn vị trí cuộn & giá trị bộ lọc đang dùng để không nhảy trang hay mất filter
    const prevScrollY = window.scrollY;
    const preservedInputs = {};
    currentContainer.querySelectorAll('input[id*="SearchInput"], select[id*="Filter"]').forEach((el) => {
      if (el.id && el.value) preservedInputs[el.id] = el.value;
    });

    window.__adminTabSwapping = true;
    try {
      if (window.AdminExperience && typeof window.AdminExperience.reset === 'function') {
        window.AdminExperience.reset();
      }
      if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.resetAdminObservers === 'function') {
        window.DesignBookmarkMotion.resetAdminObservers();
      }
      if (window.CinematicMotion && window.CinematicMotion.throttler && typeof window.CinematicMotion.throttler.reset === 'function') {
        window.CinematicMotion.throttler.reset();
      }

      currentContainer.innerHTML = newContainer.innerHTML;

      // Đánh dấu hiển thị ngay lập tức (0ms mất hình / không chạy lại entrance opacity:0 khi cập nhật tại chỗ)
      currentContainer.querySelectorAll(
        '.admin-title-bar, .admin-tab-intro, .stats-grid > *, .dashboard-analytics-bento > *, .admin-module-metrics > *, .admin-main-container > *, .bento-panel, .analytics-card, .admin-card, .admin-grid-layout > *'
      ).forEach((el) => {
        el.dataset.motionRevealReady = '1';
        el.classList.add('is-visible', 'is-motion-visible');
      });
      currentContainer.querySelectorAll('.data-table tbody tr').forEach((tr) => {
        tr.dataset.staggerDone = '1';
        tr.classList.remove('is-staggered', 'db-motion-reveal', 'admin-table-row-enter');
      });

      syncSidebarBadgesFromDoc(newDoc);
      executeTabScripts(currentContainer);

      // Khôi phục lại từ khóa / bộ lọc đang dùng
      Object.keys(preservedInputs).forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.value = preservedInputs[id];
      });

      if (currentActiveTab === 'dashboard') {
        let payload = null;
        const payloadEl = currentContainer.querySelector('#adminAnalyticsPayload') || newDoc.querySelector('#adminAnalyticsPayload');
        if (payloadEl) {
          try { payload = JSON.parse(payloadEl.textContent); } catch (e) {}
        }
        if (typeof window.initAdminDashboardCharts === 'function') {
          window.initAdminDashboardCharts(payload);
        }
      }
      if (typeof window.setupAdminTabSearch === 'function') {
        window.setupAdminTabSearch(currentContainer);
      }
      if (window.DesignBookmarkMotion) {
        if (typeof window.DesignBookmarkMotion.init === 'function') {
          window.DesignBookmarkMotion.init(currentContainer);
        }
        if (typeof window.DesignBookmarkMotion.refreshModalObservers === 'function') {
          window.DesignBookmarkMotion.refreshModalObservers();
        }
      }
      if (window.CinematicMotion && window.CinematicMotion.throttler && typeof window.CinematicMotion.throttler.observeNew === 'function') {
        window.CinematicMotion.throttler.observeNew(currentContainer);
      }

      enhanceStatusRadarDots(currentContainer);
    } finally {
      window.__adminTabSwapping = false;
    }

    if (Math.abs(window.scrollY - prevScrollY) > 4) {
      window.scrollTo({ top: prevScrollY, behavior: 'instant' });
    }

    if (highlightSelector) {
      requestAnimationFrame(() => flashTableRow(highlightSelector));
    }
  }

  // =========================================================================
  // 8. REFRESH ADMIN TAB (For Live Sync Updates Without Reload)
  // =========================================================================
  window.refreshAdminTab = async function (silent = false, highlightSelector = null) {
    if (isNavigating) return;
    if (!silent && window._deferredRefreshTimeout) {
      clearTimeout(window._deferredRefreshTimeout);
      window._deferredRefreshTimeout = null;
    }
    try {
      if (!silent) startProgress();
      const currentUrl = window.location.href;
      const response = await fetch(currentUrl, {
        cache: 'no-store',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-Admin-Seamless': '1'
        }
      });
      if (!response.ok) return;

      const htmlText = await response.text();
      const parser = new DOMParser();
      const newDoc = parser.parseFromString(htmlText, 'text/html');

      if (newDoc.querySelector('.admin-main-container') && document.querySelector('.admin-main-container')) {
        // Chỉ trì hoãn khi là live-sync ngầm (silent=true) và có modal gốc đang mở hoặc Admin đang gõ liệu
        if (silent) {
          const modalRoots = document.querySelectorAll(
            '.admin-modal, .modal, #editProductModal, #replyFeedbackModal, #editCategoryModal, #replyReviewModal, #adminFeedbackModal'
          );
          const isAnyModalOpen = Array.from(modalRoots).some((m) => {
            if (!m || !m.isConnected || m.getClientRects().length === 0) return false;
            const style = window.getComputedStyle(m);
            return style.display !== 'none' && style.visibility !== 'hidden' && style.opacity !== '0';
          });
          const activeEl = document.activeElement;
          const isEditingInput = activeEl && (
            activeEl.tagName === 'INPUT' ||
            activeEl.tagName === 'TEXTAREA' ||
            activeEl.tagName === 'SELECT' ||
            activeEl.isContentEditable
          );

          if (isAnyModalOpen || isEditingInput) {
            if (window._deferredRefreshTimeout) clearTimeout(window._deferredRefreshTimeout);
            window._deferredRefreshTimeout = setTimeout(() => {
              window._deferredRefreshTimeout = null;
              window.refreshAdminTab(true, highlightSelector);
            }, 8000);
            return;
          }
        }

        commitInPlaceRefresh(newDoc, highlightSelector);
      }
    } catch (e) {
      console.warn('refreshAdminTab error:', e);
    } finally {
      if (!silent) endProgress();
    }
  };

  // =========================================================================
  // 9. CROSS-TAB LIVE SYNCHRONIZATION (BroadcastChannel & Storage)
  // =========================================================================
  window.broadcastSyncEvent = function (type, payload = {}) {
    const data = Object.assign({ type, timestamp: Date.now() }, payload);
    if (syncChannel) {
      try { syncChannel.postMessage(data); } catch (e) {}
    }
    try {
      localStorage.setItem('9meal_live_sync', JSON.stringify(data));
    } catch (e) {}
  };

  function handleIncomingSync(data) {
    if (!data || !data.type) return;

    // React to customer or admin actions
    if (data.type === 'ORDER_PLACED' || data.type === 'ORDER_CANCELLED' || data.type === 'ORDER_STATUS_CHANGED') {
      const orderId = data.orderId || data.order_id;
      const targetRow = orderId ? `tr[data-order-id="${orderId}"], tr:has(input[value="${orderId}"])` : null;
      window.refreshAdminTab(true, targetRow);
    } else if (data.type === 'STOCK_UPDATED') {
      window.refreshAdminTab(true);
    }
  }

  if (syncChannel) {
    syncChannel.onmessage = function (event) {
      handleIncomingSync(event.data);
    };
  }

  window.addEventListener('storage', function (event) {
    if (event.key === '9meal_live_sync' && event.newValue) {
      try {
        const data = JSON.parse(event.newValue);
        handleIncomingSync(data);
      } catch (e) {}
    }
  });

  // =========================================================================
  // 10. BACKGROUND POLLING FALLBACK (pollAdminLiveSync)
  // =========================================================================
  let lastSyncState = null;
  function syncBaselineStateOnly() {
    fetch('api/live_sync_status.php', { cache: 'no-store' })
      .then((res) => (res.ok ? res.json() : null))
      .then((data) => {
        if (!data) return;
        lastSyncState = `${data.orders_hash ?? data.orders_count ?? ''}_${data.stock_hash ?? ''}_${data.latest_order_time ?? ''}`;
      })
      .catch(() => {});
  }

  function pollAdminLiveSync() {
    if (document.hidden || isNavigating) return;
    fetch('api/live_sync_status.php', { cache: 'no-store' })
      .then((res) => (res.ok ? res.json() : null))
      .then((data) => {
        if (!data) return;
        const currentState = `${data.orders_hash ?? data.orders_count ?? ''}_${data.stock_hash ?? ''}_${data.latest_order_time ?? ''}`;
        if (lastSyncState !== null && lastSyncState !== currentState) {
          window.refreshAdminTab(true);
        }
        lastSyncState = currentState;
      })
      .catch(() => {});
  }

  // Periodic polling every 6.5s
  setInterval(pollAdminLiveSync, 6500);

  // =========================================================================
  // 11. LINK INTERCEPTION ENGINE
  // =========================================================================
  function initLinkInterception() {
    document.addEventListener('click', (event) => {
      const link = event.target.closest('a');
      if (!link) return;

      if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
      }

      if (link.target === '_blank' || link.hasAttribute('download')) {
        return;
      }

      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
        return;
      }

      const isTabLink = (
        link.classList.contains('nav-item') ||
        link.classList.contains('sidebar-brand-link') ||
        link.hasAttribute('data-admin-tab') ||
        (href.includes('admin.php?tab=') && !href.includes('action='))
      );

      if (href.includes('action=')) {
        return;
      }

      if (isTabLink) {
        event.preventDefault();
        switchTab(link.href);
      }
    });

    window.addEventListener('popstate', (event) => {
      const stateUrl = (event.state && event.state.url) || window.location.href;
      switchTab(stateUrl, { pushHistory: false });
    });
  }

  // =========================================================================
  // 12. INLINE FORM SUBMISSIONS (update_order_status & restock_product)
  // =========================================================================
  function initInlineFormInterception() {
    document.addEventListener('submit', async (event) => {
      const form = event.target;
      if (!form || form.method.toUpperCase() !== 'POST') return;

      const actionInput = form.querySelector('input[name="action"]');
      const actionValue = actionInput ? actionInput.value : '';

      // Intercept both update_order_status and restock_product
      if (actionValue !== 'update_order_status' && actionValue !== 'restock_product') return;

      event.preventDefault();
      const submitBtn = form.querySelector('button[type="submit"]');
      const origBtnHtml = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.82';
        submitBtn.textContent = 'Đang cập nhật...';
      }

      const row = form.closest('tr');

      try {
        startProgress();
        const formData = new FormData(form);
        const targetUrl = form.getAttribute('action') || window.location.href;
        const targetTab = getTabNameFromUrl(targetUrl);

        const res = await fetch(targetUrl, {
          method: 'POST',
          body: formData,
          cache: 'no-store',
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        if (res.ok) {
          const orderId = formData.get('order_id');
          const maSP = formData.get('ma_sp');
          const newStatus = formData.get('status');

          const highlightSelector = orderId
            ? `tr[data-order-id="${orderId}"], tr:has(input[value="${orderId}"])`
            : row;

          // Tận dụng luôn HTML trả về từ POST nếu đang ở đúng tab (chỉ 1 request, nhanh gấp 2x & 0ms mất hình!)
          if (targetTab === currentActiveTab) {
            const htmlText = await res.text();
            const newDoc = new DOMParser().parseFromString(htmlText, 'text/html');
            if (newDoc.querySelector('.admin-main-container')) {
              commitInPlaceRefresh(newDoc, highlightSelector);
            } else {
              await window.refreshAdminTab(false, highlightSelector);
            }
          } else {
            await window.refreshAdminTab(false, highlightSelector);
          }

          // Đồng bộ baseline để pollAdminLiveSync không tự refresh đúp sau vài giây
          syncBaselineStateOnly();

          // Phát sóng real-time sang tab khách hàng (orders.php / products.php) không cần F5
          if (actionValue === 'update_order_status') {
            window.broadcastSyncEvent('ORDER_STATUS_CHANGED', { orderId, status: newStatus });
          } else if (actionValue === 'restock_product') {
            window.broadcastSyncEvent('STOCK_UPDATED', { maSP });
          }
        } else {
          form.submit();
        }
      } catch (e) {
        form.submit();
      } finally {
        endProgress();
        if (submitBtn && submitBtn.isConnected) {
          submitBtn.disabled = false;
          submitBtn.style.opacity = '';
          submitBtn.innerHTML = origBtnHtml;
        }
      }
    });
  }

  // =========================================================================
  // 13. AUTOMATIC RUBY GLOW FLASH ON SUCCESS ALERTS
  // =========================================================================
  function checkInitialSuccessFlash() {
    const alertBar = document.querySelector('.alert-bar-card');
    if (alertBar) {
      const firstRow = document.querySelector('.data-table tbody tr:first-child');
      if (firstRow) {
        setTimeout(() => flashTableRow(firstRow), 150);
      }
    }
  }

  // =========================================================================
  // 14. INITIALIZATION
  // =========================================================================
  function init() {
    currentActiveTab = getTabNameFromUrl(window.location.href);

    initMagneticPill();
    enhanceStatusRadarDots();
    initLinkInterception();
    initInlineFormInterception();
    checkInitialSuccessFlash();
    pollAdminLiveSync();

    if (typeof window.setupAdminTabSearch === 'function') {
      window.setupAdminTabSearch(document);
    }

    // Export Public API
    window.AdminNav = window.AdminNav || {};
    window.AdminNav.switchTab = switchTab;
    window.AdminNav.flashRow = flashTableRow;
    window.AdminNav.enhanceRadarDots = enhanceStatusRadarDots;
    window.AdminNav.refreshTab = window.refreshAdminTab;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();
