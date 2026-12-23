(function () {
  'use strict';

  // Client identifier for preventing self-echo on BroadcastChannel
  window.__9meal_client_id = window.__9meal_client_id || Math.random().toString(36).slice(2);

  // Cross-Tab Broadcast Channel
  let broadcastChannel = null;
  try {
    if (typeof window.BroadcastChannel !== 'undefined') {
      broadcastChannel = new BroadcastChannel('9meal_live_sync');
    }
  } catch (e) {
    broadcastChannel = null;
  }

  // Universal Cross-Tab Event Broadcaster
  window.broadcastLiveSync = function (payload) {
    const data = Object.assign({}, payload, {
      senderId: window.__9meal_client_id,
      timestamp: Date.now()
    });

    if (broadcastChannel) {
      try {
        broadcastChannel.postMessage(data);
      } catch (e) {}
    }

    try {
      localStorage.setItem('9meal_live_sync', JSON.stringify(data));
    } catch (e) {}
  };

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const compactViewport = window.matchMedia('(max-width: 768px)');
  const revealSelector = [
    '.hero-spatial-grid > div',
    '.cockpit-header',
    '.cockpit-controls',
    '.interactive-tray > *',
    '.products-grid > .product-bento-card',
    '.content-section > .container > .section-header',
    '.feature-section > .container > .section-header',
    '.brand-statement-section > .container'
  ].join(',');
  const compactRevealSelector = [
    revealSelector,
    '.hero-spatial-grid .hero-capsule-tag',
    '.hero-spatial-grid .hero-main-title',
    '.hero-spatial-grid .hero-3d-showcase',
    '.hero-spatial-grid .hero-description',
    '.hero-spatial-grid > div:first-child > div:nth-of-type(2)',
    '.hero-spatial-grid .hero-search-chips',
    '.hero-spatial-grid .hero-metrics-row',
    '.fridge-quick-combos',
    '#fridgeLayoutGrid > div:first-child',
    '#fridgeLayoutGrid > div:last-child > div:first-child'
  ].join(',');

  let observer = null;
  let chefVisibilityObserver = null;
  let productActionObserver = null;
  let heroMetricsVisible = false;
  const visibleProductActions = new Set();

  function makeVisible(elements) {
    elements.forEach((element) => element.classList.add('is-visible'));
  }

  function refresh(scope = document) {
    const elements = Array.from(scope.querySelectorAll(
      compactViewport.matches ? compactRevealSelector : revealSelector
    ));

    if (reducedMotion.matches || !('IntersectionObserver' in window)) {
      if (observer) observer.disconnect();
      makeVisible(Array.from(scope.querySelectorAll('.site-reveal')));
      makeVisible(elements);
      return;
    }

    if (!elements.length) return;
    elements.forEach((element) => element.classList.add('site-reveal'));

    if (!observer) {
      observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          currentObserver.unobserve(entry.target);
        });
      }, {
        threshold: compactViewport.matches ? 0.06 : 0.12,
        rootMargin: compactViewport.matches ? '0px 0px -2% 0px' : '0px 0px -4% 0px'
      });
    }

    elements.forEach((element) => {
      if (!element.classList.contains('is-visible')) observer.observe(element);
    });
  }

  function prepareCollectionHeading() {
    if (!document.querySelector('.products-grid')) return;
    document.querySelector('main.container h1')?.classList.add('site-collection-heading');
  }

  function syncCatalogFilters() {
    const details = document.querySelector('.catalog-filter-details');
    if (!details) return;
    details.open = !compactViewport.matches;
  }

  function updateChefVisibility(chefButton, mobileQuery) {
    const shouldHide = mobileQuery.matches && (heroMetricsVisible || visibleProductActions.size > 0);
    chefButton.classList.toggle('site-mobile-obscured', shouldHide);
  }

  function observeProductActions(chefButton, mobileQuery) {
    if (productActionObserver) productActionObserver.disconnect();
    visibleProductActions.clear();
    updateChefVisibility(chefButton, mobileQuery);
    if (!mobileQuery.matches || !('IntersectionObserver' in window)) return;

    const actions = document.querySelectorAll([
      '#ai-cockpit',
      '.interactive-tray',
      '.products-grid .product-footer-row .btn-quick-add',
      '.filter-sidebar',
      '.catalog-filter-summary',
      '.catalog-filter-details input',
      '.catalog-filter-details select',
      '.catalog-filter-details button'
    ].join(','));
    const buttonBounds = chefButton.getBoundingClientRect();
    if (!actions.length || !buttonBounds.width || !buttonBounds.height) return;

    const rootMargin = [
      `${-buttonBounds.top}px`,
      `${-(window.innerWidth - buttonBounds.right)}px`,
      `${-(window.innerHeight - buttonBounds.bottom)}px`,
      `${-buttonBounds.left}px`
    ].join(' ');

    productActionObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) visibleProductActions.add(entry.target);
        else visibleProductActions.delete(entry.target);
      });
      updateChefVisibility(chefButton, mobileQuery);
    }, { rootMargin, threshold: 0.01 });

    actions.forEach((action) => productActionObserver.observe(action));
  }

  function setupMobileChefVisibility() {
    const chefButton = document.getElementById('aiChefFloating');
    if (!chefButton) return;
    // Always keep the compact mobile circular AI button steadily visible in the corner (no abrupt flicker/hide on scroll)
    chefButton.classList.remove('site-mobile-obscured');
  }

  function setupMobileBottomDock() {
    const dock = document.querySelector('.mobile-bottom-dock');
    const chefFloating = document.getElementById('aiChefFloating');
    if (!dock) return;

    const mobileQuery = window.matchMedia('(max-width: 768px)');
    let lastScrollY = Math.max(0, window.scrollY || 0);
    let downDistance = 0;
    let upDistance = 0;
    let isDockHidden = false;
    let ticking = false;

    function setDockHidden(hidden) {
      if (isDockHidden === hidden) return;
      isDockHidden = hidden;
      dock.classList.toggle('is-dock-hidden', hidden);
      document.body.classList.toggle('is-dock-hidden', hidden);
      if (chefFloating) {
        chefFloating.classList.toggle('is-dock-hidden', hidden);
      }
    }

    function onScroll() {
      if (!mobileQuery.matches) {
        if (isDockHidden) setDockHidden(false);
        downDistance = 0;
        upDistance = 0;
        return;
      }

      const chatModal = document.getElementById('aiChefChatModal');
      const drawerOverlay = document.getElementById('mobileDrawerOverlay');
      if ((chatModal && chatModal.classList.contains('active')) ||
          (drawerOverlay && drawerOverlay.classList.contains('active'))) {
        setDockHidden(false);
        downDistance = 0;
        upDistance = 0;
        return;
      }

      if (!ticking) {
        window.requestAnimationFrame(() => {
          const sy = Math.max(0, window.scrollY || 0);
          const scrollDelta = sy - lastScrollY;
          const windowHeight = window.innerHeight;
          const docHeight = document.documentElement.scrollHeight;
          const atBottom = (sy + windowHeight) >= (docHeight - 35);

          // 1. Đầu trang hoặc chạm đáy trang: luôn hiển thị dock
          if (sy <= 30 || atBottom) {
            setDockHidden(false);
            downDistance = 0;
            upDistance = 0;
          }
          // 2. Cuộn xuống: tích lũy khoảng cách di chuyển để bắt kịp thao tác vuốt tự nhiên
          else if (scrollDelta > 0) {
            downDistance += scrollDelta;
            upDistance = 0;
            if (sy > 50 && downDistance > 10) {
              setDockHidden(true);
            }
          }
          // 3. Cuộn ngược lên: gỡ class tức thì
          else if (scrollDelta < 0) {
            upDistance += -scrollDelta;
            downDistance = 0;
            if (upDistance > 4 || sy <= 50) {
              setDockHidden(false);
            }
          }

          lastScrollY = sy;
          ticking = false;
        });
        ticking = true;
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });

    mobileQuery.addEventListener?.('change', (e) => {
      if (!e.matches && isDockHidden) {
        setDockHidden(false);
        downDistance = 0;
        upDistance = 0;
      }
    });
  }

  // ===========================================================================
  // REAL-TIME CROSS-TAB SYNC ENGINE (CUSTOMER SIDE)
  // ===========================================================================

  // Smoothly update Customer UI upon receiving backend changes without full F5
  let refreshCustomerDebounce = null;
  async function refreshCustomerView() {
    if (refreshCustomerDebounce) clearTimeout(refreshCustomerDebounce);
    refreshCustomerDebounce = setTimeout(async () => {
      refreshCustomerDebounce = null;
      const pathname = window.location.pathname;

      // 1. Customer order tracking screen (orders.php)
      if (pathname.includes('orders.php')) {
        // Không ghi đè DOM khi khách đang mở modal đánh giá hoặc đang nhập liệu
        const reviewModal = document.getElementById('reviewModal');
        const activeTag = document.activeElement ? document.activeElement.tagName : '';
        const isTypingInMain = (activeTag === 'INPUT' || activeTag === 'TEXTAREA' || activeTag === 'SELECT')
          && document.querySelector('main.container')?.contains(document.activeElement);
        if ((reviewModal && reviewModal.style.display === 'flex') || isTypingInMain) {
          return;
        }
        try {
          let fetchUrl = window.location.href;
          const selectedCard = document.querySelector('[data-selected-order-id]');
          const currentOrderId = selectedCard ? selectedCard.getAttribute('data-selected-order-id') : '';
          const currentOrderPhone = selectedCard ? selectedCard.getAttribute('data-selected-order-phone') : '';
          if (currentOrderId) {
            const u = new URL(fetchUrl, window.location.origin);
            if (!u.searchParams.has('order_id')) {
              u.searchParams.set('order_id', currentOrderId);
            }
            if (currentOrderPhone && !u.searchParams.has('phone')) {
              u.searchParams.set('phone', currentOrderPhone);
            }
            fetchUrl = u.toString();
          }

          const res = await fetch(fetchUrl, {
            cache: 'no-store',
            credentials: 'same-origin'
          });
          if (!res.ok) return;
          const html = await res.text();
          const nextDoc = new DOMParser().parseFromString(html, 'text/html');
          const nextMain = nextDoc.querySelector('main.container');
          const currMain = document.querySelector('main.container');
          if (nextMain && currMain) {
            // Guard: If an order was previously selected, don't overwrite with an empty state
            if (selectedCard && !nextDoc.querySelector('[data-selected-order-id]')) {
              return;
            }
            // Lưu lại vị trí cuộn & trạng thái bước cũ để cập nhật êm không chớp
            const prevScrollY = window.scrollY;
            currMain.innerHTML = nextMain.innerHTML;
            // Đánh dấu hiển thị ngay để không bị fade-out/ẩn phần tử khi đồng bộ live
            currMain.querySelectorAll('.site-reveal, .db-motion-reveal').forEach((el) => {
              el.classList.add('is-visible', 'is-motion-visible');
              el.dataset.motionRevealReady = '1';
            });
            refresh(currMain);
            if (window.DesignBookmarkMotion) {
              if (typeof window.DesignBookmarkMotion.initStarRating === 'function') {
                window.DesignBookmarkMotion.initStarRating(currMain);
              }
              if (typeof window.DesignBookmarkMotion.initLetterLimit === 'function') {
                window.DesignBookmarkMotion.initLetterLimit(currMain);
              }
            }
            currMain.querySelectorAll('.status-morphing-pill').forEach((pill) => {
              const pillText = pill.textContent.trim().toLowerCase();
              if (pillText.includes('thành công') || pillText.includes('hoàn tất')) {
                pill.classList.add('is-delivered');
                const dot = pill.querySelector('.radar-dot-organic');
                if (dot) {
                  dot.className = 'status-solid-dot';
                }
              }
              pill.classList.remove('status-morph-pulse');
              void pill.offsetWidth;
              pill.classList.add('status-morph-pulse');
            });
            if (Math.abs(window.scrollY - prevScrollY) > 4) {
              window.scrollTo({ top: prevScrollY, behavior: 'instant' });
            }
          }
        } catch (e) {}
      }

      // 2. Products / Catalog screen (products.php, details.php, index.php)
      else if (pathname.includes('products.php') || pathname.includes('details.php')) {
        try {
          const res = await fetch(window.location.href, {
            cache: 'no-store',
            credentials: 'same-origin'
          });
          if (!res.ok) return;
          const html = await res.text();
          const nextDoc = new DOMParser().parseFromString(html, 'text/html');
          const nextGrid = nextDoc.querySelector('.products-grid, .product-detail-card, #fridgeLayoutGrid');
          const currGrid = document.querySelector('.products-grid, .product-detail-card, #fridgeLayoutGrid');
          if (nextGrid && currGrid) {
            const currParent = currGrid.parentElement;
            const nextParent = nextGrid.parentElement;
            if (currParent && nextParent) {
              currParent.innerHTML = nextParent.innerHTML;
              refresh(currParent);
            }
          }
        } catch (e) {}
      }
    }, 60);
  }

  // Cross-Tab Incoming Message Handler
  function handleCustomerIncomingSync(data) {
    if (!data || data.senderId === window.__9meal_client_id) return;
    const adminEvents = [
      'ORDER_STATUS_CHANGED',
      'ORDER_STATUS_UPDATED',
      'ORDER_CANCELLED',
      'ORDER_PLACED',
      'STOCK_UPDATED',
      'ADMIN_UPDATE',
      'DATA_CHANGED',
      'SYNC_TRIGGER'
    ];
    if (adminEvents.includes(data.type)) {
      refreshCustomerView();
    }
  }

  if (broadcastChannel) {
    broadcastChannel.onmessage = function (event) {
      handleCustomerIncomingSync(event.data);
    };
  }

  window.addEventListener('storage', function (event) {
    if (event.key === '9meal_live_sync' && event.newValue) {
      try {
        const data = JSON.parse(event.newValue);
        handleCustomerIncomingSync(data);
      } catch (e) {}
    }
  });

  // Setup Customer Event Emitters (Order Created, Order Cancelled)
  function initCustomerSyncEmitters() {
    const urlParams = new URLSearchParams(window.location.search);

    // 1. Detect order successfully placed on checkout.php -> redirected to orders.php?created=1
    if (urlParams.get('created') === '1') {
      const orderId = urlParams.get('order_id') || '';
      window.broadcastLiveSync({
        type: 'ORDER_PLACED',
        orderId: orderId,
        source: 'checkout_redirect'
      });

      // Clean URL parameter without page reload
      urlParams.delete('created');
      const newQuery = urlParams.toString();
      const newUrl = window.location.pathname + (newQuery ? '?' + newQuery : '') + window.location.hash;
      window.history.replaceState({}, '', newUrl);
    }

    // 2. Checkout form submit trigger
    document.addEventListener('submit', function (event) {
      const form = event.target.closest('form');
      if (!form) return;
      const action = form.getAttribute('action') || '';
      if (window.location.pathname.includes('checkout.php') || action.includes('checkout.php')) {
        window.broadcastLiveSync({
          type: 'ORDER_PLACED',
          source: 'checkout_submit'
        });
      }
    });

    // 3. Customer order cancellation trigger
    document.addEventListener('submit', function (event) {
      const form = event.target.closest('form');
      if (!form) return;
      const actionInput = form.querySelector('input[name="action"]');
      if (actionInput && actionInput.value === 'cancel_order') {
        const cancelIdInput = form.querySelector('input[name="cancel_order_id"]');
        const orderId = cancelIdInput ? cancelIdInput.value : '';
        window.broadcastLiveSync({
          type: 'ORDER_CANCELLED',
          orderId: orderId,
          source: 'customer_cancel'
        });
      }
    });

    // 4. Page load check for cancellation success
    const alertDivs = document.querySelectorAll('div[style*="background:#ECFDF5"], div[style*="background: #ECFDF5"]');
    alertDivs.forEach((div) => {
      if (div.textContent.includes('hủy đơn hàng thành công') && !div.dataset.cancelBroadcasted) {
        div.dataset.cancelBroadcasted = 'true';
        window.broadcastLiveSync({
          type: 'ORDER_CANCELLED',
          source: 'cancel_page_rendered'
        });
      }
    });
  }

  // Lightweight Customer Polling Fallback (Tự động tạm dừng khi tab ẩn)
  function initCustomerPolling() {
    const pathname = window.location.pathname;

    // A. Tracking specific order on orders.php (đồng bộ tức thì khi quay lại tab + polling 3s siêu nhẹ)
    if (pathname.includes('orders.php')) {
      const getTrackedOrder = () => {
        const urlParams = new URLSearchParams(window.location.search);
        const selectedCard = document.querySelector('[data-selected-order-id]');
        return {
          orderId: urlParams.get('order_id') || (selectedCard ? selectedCard.getAttribute('data-selected-order-id') : ''),
          phone: urlParams.get('phone') || (selectedCard ? selectedCard.getAttribute('data-selected-order-phone') : '')
        };
      };

      const initialTracked = getTrackedOrder();
      if (!initialTracked.orderId) return;

      const statusPillEl = document.querySelector('.status-morphing-pill span:last-child');
      let lastKnownStatus = statusPillEl ? statusPillEl.textContent.trim() : null;
      let isChecking = false;

      const checkOrderStatusNow = async () => {
        if (document.hidden || isChecking) return;
        const { orderId, phone } = getTrackedOrder();
        if (!orderId) return;
        isChecking = true;
        try {
          let query = `?order_id=${encodeURIComponent(orderId)}`;
          if (phone) query += `&phone=${encodeURIComponent(phone)}`;
          const res = await fetch(`api/live_sync_status.php${query}`, {
            cache: 'no-store',
            credentials: 'same-origin'
          });
          if (res.ok) {
            const data = await res.json();
            if (data && data.success && data.order_status) {
              if (lastKnownStatus === null) {
                lastKnownStatus = data.order_status;
              } else if (data.order_status !== lastKnownStatus) {
                lastKnownStatus = data.order_status;
                refreshCustomerView();
              }
            }
          }
        } catch (e) {
        } finally {
          isChecking = false;
        }
      };

      // Tự đồng bộ ngay lập tức khi quay lại tab orders.php từ tab Admin (không cần F5!)
      document.addEventListener('visibilitychange', () => {
        if (!document.hidden) checkOrderStatusNow();
      });
      window.addEventListener('focus', checkOrderStatusNow, { passive: true });

      setInterval(checkOrderStatusNow, 3000);
    }

    // B. Catalog stock polling on products.php (mỗi 15s khi tab đang hiển thị)
    if (pathname.includes('products.php')) {
      let lastStockHash = null;
      setInterval(async () => {
        if (document.hidden) return;
        try {
          const res = await fetch('api/live_sync_status.php?scope=stock', {
            cache: 'no-store',
            credentials: 'same-origin'
          });
          if (res.ok) {
            const data = await res.json();
            if (data && data.success && data.stock_hash) {
              if (lastStockHash === null) {
                lastStockHash = data.stock_hash;
              } else if (data.stock_hash !== lastStockHash) {
                lastStockHash = data.stock_hash;
                refreshCustomerView();
              }
            }
          }
        } catch (e) {}
      }, 15000);
    }
  }

  window.SiteExperience = {
    refresh,
    setupMobileBottomDock,
    broadcastLiveSync: window.broadcastLiveSync,
    refreshCustomerView
  };

  // ===========================================================================
  // ORGANIC BENTO LUXURY 2026 - MOUSE SPOTLIGHT (CACHE BOUNDS + rAF BATCHING)
  // ===========================================================================
  function bindLuxuryCardSpotlight(card) {
    if (!card || card._luxurySpotlightBound) return;
    card._luxurySpotlightBound = true;

    let cachedRect = null;
    let rafId = null;
    let latestX = -999;
    let latestY = -999;

    const onPointerEnter = (e) => {
      if (e.pointerType === 'touch') return;
      cachedRect = card.getBoundingClientRect();
    };

    const onPointerMove = (e) => {
      if (e.pointerType === 'touch') return;
      if (!cachedRect) {
        cachedRect = card.getBoundingClientRect();
      }
      latestX = e.clientX - cachedRect.left;
      latestY = e.clientY - cachedRect.top;

      if (!rafId) {
        rafId = requestAnimationFrame(() => {
          card.style.setProperty('--mouse-x', `${latestX}px`);
          card.style.setProperty('--mouse-y', `${latestY}px`);
          rafId = null;
        });
      }
    };

    const onPointerLeave = () => {
      cachedRect = null;
      if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
    };

    card.addEventListener('pointerenter', onPointerEnter, { passive: true });
    card.addEventListener('pointermove', onPointerMove, { passive: true });
    card.addEventListener('pointerleave', onPointerLeave, { passive: true });
  }

  function initLuxuryCardSpotlight() {
    const cardSelectors = [
      '.product-card',
      '.bento-card',
      '.product-bento-card',
      '.pc-card',
      '.dish-slot-card',
      '.process-step-card',
      '.weekly-fluid-card',
      '.fridge-result-card',
      '.recipe-card-row',
      '.addon-checkbox-card'
    ].join(',');

    const cards = document.querySelectorAll(cardSelectors);
    cards.forEach(bindLuxuryCardSpotlight);

    // Dynamic cards observer: tự động gán spotlight cho các card load thêm mà không gây layout thrashing
    if (window.MutationObserver && document.body && !document.body._spotlightObserverActive) {
      document.body._spotlightObserverActive = true;
      const obs = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
          mutation.addedNodes.forEach((node) => {
            if (node.nodeType === 1) {
              if (node.matches && node.matches(cardSelectors)) {
                bindLuxuryCardSpotlight(node);
              }
              if (node.querySelectorAll) {
                node.querySelectorAll(cardSelectors).forEach(bindLuxuryCardSpotlight);
              }
            }
          });
        });
      });
      obs.observe(document.body, { childList: true, subtree: true });
    }
  }

  function initLuxuryMagneticButtons() {
    const btns = document.querySelectorAll('.btn-primary, .btn-magnetic, .hero-btn-primary, .btn-pill-primary, .btn-add-cart');
    btns.forEach(btn => {
      btn.addEventListener('mousemove', function (e) {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        btn.style.transform = `translate(${x * 0.22}px, ${y * 0.22}px) scale(1.025)`;
      });
      btn.addEventListener('mouseleave', function () {
        btn.style.transform = '';
      });
    });
  }

  function initLuxuryLineReveal() {
    const targets = document.querySelectorAll('.hero-title, .section-heading, .section-title, .bento-section-title, .reveal-line');
    if (!('IntersectionObserver' in window) || (typeof reducedMotion !== 'undefined' && reducedMotion.matches)) {
      targets.forEach(el => el.classList.add('is-revealed'));
      return;
    }
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    targets.forEach(el => {
      el.classList.add('reveal-line');
      observer.observe(el);
    });
  }

  // =============================================================================
  // BOUTIQUE LUXURY: RƯỢU VANG KÈM VIỀN VÀNG CHAMPAGNE
  // =============================================================================
  function initBoutiqueLuxury() {
    // 1. THANH TIẾN TRÌNH: RƯỢU VANG -> CHAMPAGNE (GPU Compositing ScaleX)
    let progress = document.getElementById('pcProgress');
    if (!progress) {
      progress = document.createElement('div');
      progress.id = 'pcProgress';
      document.body.prepend(progress);
    }
    let scrollRafId = null;
    const updateScrollProgress = () => {
      if (scrollRafId) return;
      scrollRafId = requestAnimationFrame(() => {
        const scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const pct = docHeight > 0 ? (scrollY / docHeight) : 0;
        const clamped = Math.min(1, Math.max(0, pct));
        progress.style.transform = `scaleX(${clamped})`;
        scrollRafId = null;
      });
    };
    window.addEventListener('scroll', updateScrollProgress, { passive: true });
    updateScrollProgress();

    // 2. TIÊU ĐỀ: CHỮ TRƯỢT TỪ LỚP CHE & GẠCH CHÂN CHUYỂN MÀU RƯỢU VANG SANG CHAMPAGNE
    const titleTargets = document.querySelectorAll(
      '.section-heading, .section-title, .bento-section-title, .hero-main-title'
    );
    if (titleTargets.length > 0 && ('IntersectionObserver' in window)) {
      const titleObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('in');
            titleObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });

      titleTargets.forEach((el) => {
        if (!el._pcTitleInit) {
          el._pcTitleInit = true;
          el.classList.add('pc-title');
          const innerHtml = el.innerHTML;
          el.innerHTML = `<span>${innerHtml}</span><span class="pc-line"></span>`;
          titleObserver.observe(el);
        }
      });
    }

    // 3. THẺ: VIỀN CHAMPAGNE MẢNH, BÓNG ĐỔ ẤM RƯỢU VANG, ÁNH SÁNG THEO CHUỘT & ẢNH MÀN KÉO
    const cardSelectors = [
      '.product-bento-card',
      '.product-card',
      '.dish-slot-card',
      '.bento-card',
      '.process-step-card',
      '.weekly-fluid-card',
      '.fridge-result-card',
      '.recipe-card-row',
      '.addon-checkbox-card'
    ];
    const cards = Array.from(document.querySelectorAll(cardSelectors.join(',')));
    
    if (cards.length > 0) {
      const isReduced = typeof reducedMotion !== 'undefined' && reducedMotion.matches;
      if (!isReduced && ('IntersectionObserver' in window)) {
        const cardObserver = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const card = entry.target;
              cardObserver.unobserve(card);
              const delay = parseInt(card.dataset.pcDelay || '0', 10);
              setTimeout(() => {
                card.classList.remove('pc-hide');
                card.classList.add('pc-curtain-open');
              }, delay);
            }
          });
        }, {
          threshold: 0.08,
          rootMargin: '0px 0px -30px 0px'
        });

        cards.forEach((card, index) => {
          if (!card.classList.contains('pc-card')) {
            card.classList.add('pc-card', 'pc-curtain-ready', 'pc-hide');
            card.dataset.pcDelay = String((index % 6) * 55);

            // Ánh sáng champagne đi theo chuột (tối ưu hóa pointer tracking có cache bounds & rAF)
            bindLuxuryCardSpotlight(card);

            cardObserver.observe(card);
          }
        });
      } else {
        cards.forEach((card) => {
          card.classList.add('pc-card', 'pc-curtain-open');
          card.classList.remove('pc-hide');
        });
      }
    }

    // 4. NÚT THÊM: NỀN RƯỢU VANG TRƯỢT LÊN, VIỀN CHAMPAGNE MẢNH
    const addButtons = document.querySelectorAll(
      '.btn-quick-add, .btn-add-cart, .product-bento-card .btn, button[onclick*="quickAddToCart"], button[onclick*="addToCart"]'
    );
    addButtons.forEach((btn) => {
      btn.classList.add('pc-btn-add');
    });

    // 5. TIM: NẢY NHẸ MỘT NHỊP KHI BẤM
    const wishlistButtons = document.querySelectorAll(
      '.btn-wishlist, .btn-wishlist-toggle, [data-wishlist], button[onclick*="toggleWishlist"], .heart-btn'
    );
    wishlistButtons.forEach((btn) => {
      if (btn._pcHeartBound) return;
      btn._pcHeartBound = true;
      btn.addEventListener('click', () => {
        btn.classList.remove('pc-heart-pop');
        void btn.offsetWidth;
        btn.classList.add('pc-heart-pop');
        setTimeout(() => {
          btn.classList.remove('pc-heart-pop');
        }, 500);
      });
    });
  }

  function initAll() {
    prepareCollectionHeading();
    syncCatalogFilters();
    refresh();
    setupMobileChefVisibility();
    setupMobileBottomDock();
    setupDaytimeContextGreeting();
    initCustomerSyncEmitters();
    initCustomerPolling();
    initLuxuryCardSpotlight();
    initLuxuryMagneticButtons();
    initLuxuryLineReveal();
    initBoutiqueLuxury();
  }

  function setupDaytimeContextGreeting() {
    const pill = document.getElementById('heroContextDaytimePill');
    if (!pill) return;
    const iconEl = document.getElementById('heroDaytimeIcon');
    const phaseEl = document.getElementById('heroDaytimePhase');
    const descEl = document.getElementById('heroDaytimeDesc');
    const h = new Date().getHours();
    let icon = '✨', phase = 'Đêm Muộn Thanh Đạm', desc = 'Đêm muộn thanh đạm — Bếp Trưởng 9MEAL luôn sẵn sàng phục vụ';
    if (h >= 5 && h < 11) {
      icon = '🌅'; phase = 'Bữa Sáng Tươi Mới'; desc = 'Chào buổi sáng! Bữa sáng nhẹ nhàng nạp năng lượng 7 phút';
    } else if (h >= 11 && h < 14) {
      icon = '☀️'; phase = 'Bữa Trưa Cấp Tốc'; desc = 'Trưa nay ăn gì nhanh gọn? Mâm cơm văn phòng cấp tốc 9 phút';
    } else if (h >= 14 && h < 18) {
      icon = '🌤️'; phase = 'Bữa Xế & Bếp Chiều'; desc = 'Bữa xế thanh mát & Chuẩn bị mâm cơm chiều gia đình';
    } else if (h >= 18 && h < 22) {
      icon = '🌙'; phase = 'Bữa Tối Sum Vầy'; desc = 'Bữa tối ấm cúng cùng gia đình — Đậm đà cơm Mẹ nấu & Lẩu nướng';
    }
    if (iconEl && iconEl.textContent !== icon) iconEl.textContent = icon;
    if (phaseEl && phaseEl.textContent !== phase) phaseEl.textContent = phase;
    if (descEl && descEl.textContent !== desc) descEl.textContent = desc;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }

  reducedMotion.addEventListener?.('change', (event) => {
    if (event.matches) {
      if (observer) observer.disconnect();
      observer = null;
      makeVisible(Array.from(document.querySelectorAll('.site-reveal')));
    } else {
      refresh();
    }
  });

  compactViewport.addEventListener?.('change', () => {
    syncCatalogFilters();
    if (observer) observer.disconnect();
    observer = null;
    refresh();
  });
})();
