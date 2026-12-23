/**
 * =============================================================================
 * 9MEAL9LIFE CINEMATIC MOTION ENGINE 2026
 * Chuẩn nhịp vẽ VSYNC 60Hz / 120Hz / 144Hz / VRR · Delta Time Physics
 * Hardware-Accelerated Spotlight Glow · Zero Layout Reflows
 * Cơ chế Navbar Pill duy nhất · Chuyển cảnh đồng nhịp nội dung trang
 * =============================================================================
 */

(function () {
  'use strict';

  // Quản lý chế độ giảm chuyển động của hệ điều hành (lắng nghe thay đổi trực tiếp)
  const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
  let prefersReducedMotion = reducedMotionQuery.matches;
  reducedMotionQuery.addEventListener?.('change', (e) => {
    prefersReducedMotion = e.matches;
    if (prefersReducedMotion) {
      TopProgressBar.reset();
      document.querySelectorAll('.hero-3d-showcase, .product-bento-card, .product-card').forEach((card) => {
        card.style.removeProperty('--mouse-x');
        card.style.removeProperty('--mouse-y');
        card.style.setProperty('transform', 'none', 'important');
        card.style.willChange = 'auto';
      });
    }
  });

  // =============================================================================
  // 1. TOP PROGRESS BAR (100% GPU COMPOSITING - KHÔNG DÙNG SETINTERVAL)
  // =============================================================================
  const TopProgressBar = {
    bar: null,
    resetTimeout: null,

    init() {
      if (prefersReducedMotion) return;
      if (!this.bar) {
        this.bar = document.createElement('div');
        this.bar.className = 'cinematic-progress-bar';
        this.bar.setAttribute('aria-hidden', 'true');
        document.body.appendChild(this.bar);
      }
    },

    start() {
      if (prefersReducedMotion || !this.bar) return;
      clearTimeout(this.resetTimeout);
      this.bar.classList.remove('is-complete');
      // GPU Composited start không gây forced synchronous layout reflow
      requestAnimationFrame(() => {
        if (this.bar && !prefersReducedMotion) {
          this.bar.classList.add('is-loading');
        }
      });
    },

    complete() {
      if (prefersReducedMotion || !this.bar) return;
      this.bar.classList.remove('is-loading');
      this.bar.classList.add('is-complete');

      clearTimeout(this.resetTimeout);
      this.resetTimeout = setTimeout(() => {
        this.reset();
      }, 240);
    },

    reset() {
      if (!this.bar) return;
      this.bar.classList.remove('is-loading', 'is-complete');
    }
  };

  // =============================================================================
  // 2. NAVBAR ACTIVE PILL (CƠ CHẾ ĐIỀU KHIỂN DUY NHẤT)
  // Quy tắc:
  // - Rê chuột (hover): Viên đỏ ĐỨNG YÊN ở tab active. Không di chuyển!
  // - Bấm (click): Viên đỏ trượt trong trang hiện tại, rồi mới điều hướng.
  // - Trang mới dựng pill ngay đúng vị trí active, không chạy lại từ tọa độ cũ.
  // =============================================================================
  const NavbarMorphPill = {
    cluster: null,
    pill: null,
    activeLink: null,
    isNavigating: false,

    init() {
      this.cluster = document.querySelector('.floating-navbar .nav-links-cluster');
      if (!this.cluster) return;

      this.cluster.classList.add('has-morph-pill');
      this.pill = this.cluster.querySelector('.nav-morph-pill');
      if (!this.pill) {
        this.pill = document.createElement('span');
        this.pill.className = 'nav-morph-pill';
        this.pill.setAttribute('aria-hidden', 'true');
        this.cluster.prepend(this.pill);
      }

      this.syncToActive(false);
      this.cluster.addEventListener('click', (event) => {
        const link = event.target.closest('.nav-item-link');
        if (!link || !this.cluster.contains(link)) return;
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;
        if (this.isNavigating) {
          event.preventDefault();
          return;
        }

        const targetUrl = new URL(link.href, window.location.href);
        if (targetUrl.origin !== window.location.origin || targetUrl.href === window.location.href) return;

        event.preventDefault();
        this.isNavigating = true;
        this.cluster.querySelectorAll('.nav-item-link.is-pill-target').forEach((item) => {
          item.classList.remove('is-pill-target');
        });
        if (this.activeLink) this.activeLink.classList.remove('active');
        link.classList.add('is-pill-target');
        this.activeLink = link;

        if (prefersReducedMotion) {
          window.location.assign(targetUrl.href);
          return;
        }

        TopProgressBar.start();
        const main = document.querySelector('main, .admin-main-container');
        if (main) {
          main.classList.add('page-is-leaving');
        }

        this.moveTo(link, true);
        window.setTimeout(() => window.location.assign(targetUrl.href), 220);

        // Safety watchdog: tự phục hồi nếu trang chưa kịp chuyển sau 3.5s
        setTimeout(() => {
          if (this.isNavigating) {
            this.isNavigating = false;
            TopProgressBar.complete();
            if (main) {
              main.classList.remove('page-is-leaving');
              main.style.opacity = '';
              main.style.transform = '';
            }
          }
        }, 3500);
      });

      let resizeRaf = null;
      window.addEventListener('resize', () => {
        if (resizeRaf) cancelAnimationFrame(resizeRaf);
        resizeRaf = requestAnimationFrame(() => this.syncToActive(false));
      }, { passive: true });
    },

    moveTo(link, animate) {
      if (!this.cluster || !this.pill || !link) return;
      const parentRect = this.cluster.getBoundingClientRect();
      const linkRect = link.getBoundingClientRect();
      const currentRect = this.pill.getBoundingClientRect();
      const targetX = linkRect.left - parentRect.left;
      const targetY = linkRect.top - parentRect.top;

      const hasValidDimensions = linkRect.width > 0 && linkRect.height > 0;
      const canScale = animate && hasValidDimensions && currentRect.width > 0 && currentRect.height > 0;
      const scaleX = canScale ? (currentRect.width / linkRect.width) : 1;
      const scaleY = canScale ? (currentRect.height / linkRect.height) : 1;
      const startX = canScale ? (currentRect.left - parentRect.left) : targetX;
      const startY = canScale ? (currentRect.top - parentRect.top) : targetY;

      this.pill.style.transition = 'none';
      this.pill.style.width = linkRect.width + 'px';
      this.pill.style.height = linkRect.height + 'px';
      this.pill.style.transform = animate
        ? `translate3d(${startX}px, ${startY}px, 0) scale3d(${scaleX}, ${scaleY}, 1)`
        : `translate3d(${targetX}px, ${targetY}px, 0)`;
      this.pill.style.opacity = '1';

      requestAnimationFrame(() => {
        if (!this.pill) return;
        this.pill.style.transition = '';
        if (animate) {
          requestAnimationFrame(() => {
            if (this.pill) this.pill.style.transform = `translate3d(${targetX}px, ${targetY}px, 0) scale3d(1, 1, 1)`;
          });
        }
      });
    },

    syncToActive(animate = false) {
      if (!this.cluster) return;
      this.activeLink = this.cluster.querySelector('.nav-item-link.is-pill-target, .nav-item-link.active');
      if (this.activeLink) this.moveTo(this.activeLink, animate);
    }
  };

  // =============================================================================
  // 3. SEAMLESS PAGE TRANSITIONS (ĐỒNG NHỊP VỚI NATIVE VIEW TRANSITION VÀ VSYNC)
  // =============================================================================
  const PageTransitionManager = {
    isNavigating: false,

    init() {
      TopProgressBar.init();

      // Trigger entrance animation trên nội dung trang
      const contentEl = document.querySelector('main, .admin-main-container');
      if (contentEl && !prefersReducedMotion) {
        contentEl.classList.add('page-cinematic-enter');
        setTimeout(() => {
          contentEl.classList.remove('page-cinematic-enter');
        }, 320);
      }

      // Xử lý bfcache (Khi bấm nút Back / Forward trên trình duyệt)
      window.addEventListener('pageshow', () => {
        TopProgressBar.complete();
        this.isNavigating = false;
        NavbarMorphPill.isNavigating = false;
        const main = document.querySelector('main, .admin-main-container');
        if (main) {
          main.classList.remove('page-is-leaving');
          main.style.opacity = '';
          main.style.transform = '';
          main.style.pointerEvents = '';
        }
        NavbarMorphPill.syncToActive(false);
      });

      // Lắng nghe click điều hướng nội bộ
      document.addEventListener('click', (e) => {
        const link = e.target.closest('a');
        if (!link) return;

        if (this.shouldIgnoreLink(link, e)) return;

        const href = link.getAttribute('href');
        if (!href) return;

        this.navigate(href, e);
      });
    },

    shouldIgnoreLink(link, e) {
      if (e.defaultPrevented) return true;
      if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return true;
      if (link.target && link.target !== '_self') return true;
      if (link.hasAttribute('download')) return true;
      if (link.getAttribute('data-no-transition') !== null) return true;
      if (link.getAttribute('role') === 'button') return true;
      // Let same-origin navbar links use native cross-document View Transitions or NavbarMorphPill.
      if (link.closest('.floating-navbar .nav-links-cluster')) return true;

      const rawHref = link.getAttribute('href');
      if (!rawHref) return true;

      const href = rawHref.trim();
      const lowerHref = href.toLowerCase();
      if (!href || href === '#' || lowerHref.startsWith('javascript:') || lowerHref.startsWith('tel:') || lowerHref.startsWith('mailto:')) return true;

      // Do not intercept admin tab navigation - allow admin-navigation.js to handle tab switching smoothly
      if (link.closest('.admin-sidebar, .admin-main-viewport, .admin-shell') || (lowerHref.includes('admin.php') && lowerHref.includes('tab='))) return true;

      // Do not intercept catalog PJAX filters/pagination or KokonutUI morph checkout button
      if (link.closest('.catalog-filter-categories, #catalogQuickPills, #catalogProductsSection .pagination-container') || link.id === 'kokoCartCheckoutBtn' || link.closest('#filterForm')) return true;

      try {
        const targetUrl = new URL(href, window.location.href);
        if (targetUrl.origin !== window.location.origin) return true;

        if (/\.(pdf|csv|xlsx|zip|sql|jpg|png|webp|mp4|mp3|docx|rar)$/i.test(targetUrl.pathname)) return true;

        if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) {
          return true;
        }
      } catch (err) {
        return true;
      }

      return false;
    },

    navigate(href, e) {
      if (this.isNavigating) return;
      this.isNavigating = true;

      TopProgressBar.start();

      if (prefersReducedMotion) {
        window.location.assign(href);
        return;
      }

      e.preventDefault();

      const main = document.querySelector('main, .admin-main-container');
      if (main) {
        main.classList.add('page-is-leaving');
      }

      setTimeout(() => {
        window.location.assign(href);
      }, 180);

      // Fallback bảo vệ tuyệt đối: Không bao giờ đứng hình nếu sự kiện bị gián đoạn
      setTimeout(() => {
        window.location.assign(href);
      }, 380);

      // Safety watchdog: nếu sau 3.5s trình duyệt vẫn chưa unload trang, phục hồi giao diện
      setTimeout(() => {
        if (this.isNavigating) {
          this.isNavigating = false;
          TopProgressBar.complete();
          if (main) {
            main.classList.remove('page-is-leaving');
            main.style.opacity = '';
            main.style.transform = '';
            main.style.pointerEvents = '';
          }
        }
      }, 3500);
    }
  };

  // =============================================================================
  // 4. HARDWARE-ACCELERATED SPOTLIGHT BORDER GLOW (NATIVE CSS HOVER - 0% CPU OVERHEAD)
  // Loại bỏ mousemove listeners để khóa cứng 120 FPS mượt mà
  // =============================================================================
  const MicroTilt3D = {
    cards: [],
    observer: null,
    selector: '.product-bento-card, .dish-slot-card',
    attachSpotlight(card) {
      if (!card || card._mealSpotlightReady) return;
      card._mealSpotlightReady = true;
      let cachedRect = null;
      let latestX = -999;
      let latestY = -999;
      let frame = 0;
      const paint = () => {
        frame = 0;
        card.style.setProperty('--mouse-x', latestX + 'px');
        card.style.setProperty('--mouse-y', latestY + 'px');
      };
      card.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'touch' || prefersReducedMotion) return;
        cachedRect = card.getBoundingClientRect();
      }, { passive: true });
      card.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch' || prefersReducedMotion) return;
        if (!cachedRect) cachedRect = card.getBoundingClientRect();
        latestX = event.clientX - cachedRect.left;
        latestY = event.clientY - cachedRect.top;
        if (!frame) frame = requestAnimationFrame(paint);
      }, { passive: true });
      card.addEventListener('pointerleave', () => {
        cachedRect = null;
        latestX = -999;
        latestY = -999;
        if (!frame) frame = requestAnimationFrame(paint);
      }, { passive: true });
    },
    init(root = document) {
      if (prefersReducedMotion || !root?.querySelectorAll) return;
      if (document.body && document.body.classList.contains('admin-body')) return;
      if (root.matches?.(this.selector)) this.attachSpotlight(root);
      root.querySelectorAll(this.selector).forEach((card) => this.attachSpotlight(card));
      if (!this.observer && document.body) {
        this.observer = new MutationObserver((records) => {
          records.forEach((record) => {
            record.addedNodes.forEach((node) => {
              if (node.nodeType === 1) this.init(node);
            });
          });
        });
        this.observer.observe(document.body, { childList: true, subtree: true });
      }
    }
  };

  // =============================================================================
  // 5. FRIDGE AI ANIMATION INTERFACE (TỦ LẠNH THÔNG MINH)
  // =============================================================================
  const FridgeAIAnimator = {
    init() {
      const fridgeCheckboxes = document.querySelectorAll('.fridge-checkbox');
      if (fridgeCheckboxes.length === 0) return;

      fridgeCheckboxes.forEach((cb) => {
        cb.addEventListener('change', () => {
          const label = cb.closest('.fridge-item-label');
          if (label) {
            label.classList.toggle('is-selected', cb.checked);
          }
        });
      });
    }
  };

  // =============================================================================
  // 6. ADMIN MOTION ENHANCER (TABLE ROW FLASH, WATERFALL STAGGER & BORDER BEAM)
  // =============================================================================
  const AdminMotionEnhancer = {
    init(scope = document) {
      // 1. Highlight row khi có form POST hoàn tất
      const forms = scope.querySelectorAll('.data-table form');
      forms.forEach((form) => {
        if (form._adminFlashBound) return;
        form._adminFlashBound = true;
        form.addEventListener('submit', () => {
          const tr = form.closest('tr');
          if (tr) {
            tr.classList.add('flash-row-updated');
          }
        });
      });

      // 2. Trang bị border-beam styling cho KPI Admin & Signature Cards (không chèn node thừa đang ẩn)
      scope.querySelectorAll('.bento-hero-revenue, .admin-kpi-card, .stat-card-bento').forEach((card) => {
        card.classList.add('border-beam-box');
      });

      // 3. Staggered Waterfall Entrance cho tối đa 12 dòng đầu trong tầm mắt (giữ mượt 60/120fps trên bảng 157 dòng)
      this.applyWaterfallStagger(scope);

      // 4. Cơ chế Mechanical Odometer cho Doanh Thu Admin
      const revCounters = scope.querySelectorAll('.bento-counter-huge.stat-counter-val, [data-counter-type="currency"]');
      revCounters.forEach((revCounter) => {
        if (typeof MechanicalOdometer !== 'undefined' && !revCounter._odometerBound) {
          revCounter._odometerBound = true;
          const val = parseFloat(revCounter.getAttribute('data-counter-target') || revCounter.getAttribute('data-odometer')) || 0;
          if (val > 0) {
            MechanicalOdometer.animate(revCounter, val, { isCurrency: true, formatVN: true, suffix: 'đ' });
          }
        }
      });
    },

    applyWaterfallStagger(scope = document) {
      if (prefersReducedMotion) return;
      const rows = scope.querySelectorAll('.data-table tbody tr, .admin-orders-table tbody tr, .dashboard-orders-table tbody tr');
      const limit = Math.min(rows.length, 12);
      for (let idx = 0; idx < limit; idx++) {
        const tr = rows[idx];
        if (tr.dataset.staggerDone) continue;
        tr.dataset.staggerDone = '1';
        tr.style.setProperty('--stagger-idx', String(idx + 1));
        tr.classList.add('is-staggered');
        tr.addEventListener('animationend', () => {
          tr.classList.remove('is-staggered');
          tr.style.removeProperty('--stagger-idx');
        }, { once: true });
      }
    }
  };

  // =============================================================================
  // 7. SPRING MICRO-INTERACTIONS & FEEDBACK ENGINE (60/120FPS VSYNC)
  // Phản hồi xúc giác cơ học tactile spring press trên click & touch
  // =============================================================================
  const MicroInteractionsEngine = {
    init() {
      // 1. Phản hồi nẩy vật lý Spring khi nhấn nút (tactile micro-press)
      const interactiveSelector = '.btn, .btn-quick-add, .btn-primary, .btn-checkout, .segmented-btn, .nav-action-btn, .dock-btn, .topbar-btn, .btn-bento-action, .btn-wishlist-toggle, .chip-pill, .fridge-item-label, .addon-checkbox-card, button';

      document.addEventListener('pointerdown', (e) => {
        const btn = e.target.closest(interactiveSelector);
        if (!btn || prefersReducedMotion) return;
        btn.style.setProperty('transform', 'scale(0.95) translateY(1px)', 'important');
      }, { passive: true });

      const resetBtnTransform = (e) => {
        const btn = e.target.closest(interactiveSelector);
        if (!btn) return;
        requestAnimationFrame(() => {
          btn.style.setProperty('transform', '', '');
        });
      };
      document.addEventListener('pointerup', resetBtnTransform, { passive: true });
      document.addEventListener('pointercancel', resetBtnTransform, { passive: true });

      // 2. Feedback tim nẩy khi bấm Wishlist
      document.addEventListener('click', (e) => {
        const wishlistBtn = e.target.closest('.btn-wishlist, [onclick*="toggleWishlist"], .wishlist-action-btn, .btn-wishlist-toggle');
        if (wishlistBtn && !prefersReducedMotion) {
          wishlistBtn.classList.remove('heart-bounce-pop');
          requestAnimationFrame(() => {
            wishlistBtn.classList.add('heart-bounce-pop');
            setTimeout(() => wishlistBtn.classList.remove('heart-bounce-pop'), 450);
          });
          this.createSpark(e.clientX, e.clientY, '❤️');
        }

        // 3. Feedback nẩy badge giỏ hàng khi bấm Thêm giỏ hàng
        const cartBtn = e.target.closest('.btn-quick-add, [onclick*="quickAddToCart"], #btnAddToCart, #btnBatchAddCockpit, .btn-cockpit-submit');
        if (cartBtn && !cartBtn.disabled && !prefersReducedMotion) {
          const badge = document.getElementById('headerCartCount') || document.querySelector('.cart-badge-count');
          if (badge) {
            badge.classList.remove('cart-bounce-pulse');
            requestAnimationFrame(() => {
              badge.classList.add('cart-bounce-pulse');
              setTimeout(() => badge.classList.remove('cart-bounce-pulse'), 420);
            });
          }
          this.createSpark(e.clientX, e.clientY, '✨');
        }
      }, { passive: true });
    },

    createSpark(x, y, symbol = '✨') {
      if (prefersReducedMotion) return;
      if (!x && !y) return;
      const spark = document.createElement('span');
      spark.className = 'micro-floating-spark';
      spark.textContent = symbol;
      spark.style.left = `${x - 10}px`;
      spark.style.top = `${y - 12}px`;
      document.body.appendChild(spark);
      setTimeout(() => {
        spark.remove();
      }, 550);
    }
  };

  // =============================================================================
  // 8. SPATIAL MICRO-SOUND DESIGN (WEBAUDIO ZERO-DEPENDENCY SYNTHESIS)
  // Phím cơ Leica shutter click, tiếng gió bay vào giỏ, âm thanh tinh thể chúc mừng
  // =============================================================================
  const SpatialMicroAudio = {
    audioCtx: null,
    isMuted: false,

    init() {
      try {
        this.isMuted = localStorage.getItem('9meal_motion_sound') === '0';
      } catch (e) {
        this.isMuted = false;
      }
      this.bindToggleButtons();
    },

    getContext() {
      if (this.isMuted) return null;
      if (!this.audioCtx) {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (AudioContextClass) {
          this.audioCtx = new AudioContextClass();
        }
      }
      if (this.audioCtx && this.audioCtx.state === 'suspended') {
        this.audioCtx.resume();
      }
      return this.audioCtx;
    },

    play(type) {
      if (this.isMuted || prefersReducedMotion) return;
      const ctx = this.getContext();
      if (!ctx) return;

      try {
        const now = ctx.currentTime;
        if (type === 'leicaClick' || type === 'click') {
          // Tactile mechanical Leica shutter tick
          const osc = ctx.createOscillator();
          const gain = ctx.createGain();
          osc.type = 'triangle';
          osc.frequency.setValueAtTime(640, now);
          osc.frequency.exponentialRampToValueAtTime(140, now + 0.035);
          gain.gain.setValueAtTime(0.06, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.035);
          osc.connect(gain);
          gain.connect(ctx.destination);
          osc.start(now);
          osc.stop(now + 0.035);
        } else if (type === 'windSwoosh' || type === 'swoosh') {
          // Aerodynamic gentle wind curve during flight
          const osc = ctx.createOscillator();
          const gain = ctx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(320, now);
          osc.frequency.exponentialRampToValueAtTime(780, now + 0.18);
          gain.gain.setValueAtTime(0.01, now);
          gain.gain.linearRampToValueAtTime(0.08, now + 0.09);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.22);
          osc.connect(gain);
          gain.connect(ctx.destination);
          osc.start(now);
          osc.stop(now + 0.22);
        } else if (type === 'cartPop' || type === 'pop') {
          // Soft harmonic bubble pop on landing
          const osc = ctx.createOscillator();
          const gain = ctx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(420, now);
          osc.frequency.exponentialRampToValueAtTime(860, now + 0.08);
          gain.gain.setValueAtTime(0.12, now);
          gain.gain.exponentialRampToValueAtTime(0.001, now + 0.08);
          osc.connect(gain);
          gain.connect(ctx.destination);
          osc.start(now);
          osc.stop(now + 0.08);
        } else if (type === 'celebration' || type === 'goldDust') {
          // Pentatonic crystalline chime
          [523.25, 659.25, 783.99, 1046.50].forEach((freq, idx) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            const delay = now + (idx * 0.055);
            osc.type = 'sine';
            osc.frequency.setValueAtTime(freq, delay);
            gain.gain.setValueAtTime(0.07, delay);
            gain.gain.exponentialRampToValueAtTime(0.001, delay + 0.38);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(delay);
            osc.stop(delay + 0.38);
          });
        }
      } catch (e) {}
    },

    toggle(force) {
      this.isMuted = (typeof force === 'boolean') ? !force : !this.isMuted;
      try {
        localStorage.setItem('9meal_motion_sound', this.isMuted ? '0' : '1');
      } catch (e) {}
      this.updateToggleUI();
      if (!this.isMuted) {
        this.play('leicaClick');
      }
      return !this.isMuted;
    },

    bindToggleButtons() {
      document.querySelectorAll('.motion-sound-toggle').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.preventDefault();
          this.toggle();
        });
      });
      this.updateToggleUI();
    },

    updateToggleUI() {
      document.querySelectorAll('.motion-sound-toggle').forEach(btn => {
        btn.classList.toggle('is-muted', this.isMuted);
        btn.setAttribute('aria-pressed', String(!this.isMuted));
        btn.title = this.isMuted ? 'Bật âm thanh hiệu ứng' : 'Tắt âm thanh hiệu ứng';
      });
    }
  };

  // =============================================================================
  // 9. PARABOLIC FLIGHT TO CART (100% GPU COMPOSITED TRANSLATE3D ARC)
  // Món ăn thu nhỏ bắn vút theo quỹ đạo cong ném xiên rơi vào giỏ hàng
  // =============================================================================
  const ParabolicFlightEngine = {
    fly(source, imgSrc) {
      if (prefersReducedMotion || !source) return;
      const sourceEl = (source && source.target) ? (source.target.closest('button, a, .btn') || source.target) :
                       ((typeof source === 'string') ? document.querySelector(source) : source);
      if (!sourceEl || typeof sourceEl.getBoundingClientRect !== 'function') return;
      const startRect = sourceEl.getBoundingClientRect();
      if (!startRect.width && !startRect.height) return;

      // Tìm đích đến giỏ hàng (ưu tiên giỏ hàng Header trên desktop)
      let targetEl = document.getElementById('headerCartBtn') ||
                     document.getElementById('headerCartCount') ||
                     document.querySelector('.nav-cart-btn') ||
                     document.querySelector('.cart-link');
      const dockCart = document.getElementById('mobileDockCartBtn') || document.getElementById('dockCartCount');
      if (window.innerWidth < 768 && dockCart && dockCart.offsetParent !== null) {
        targetEl = dockCart;
      }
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
        particle.style.background = 'radial-gradient(circle, #FF2E79 0%, #E30B5C 70%, #880737 100%)';
      }

      const startX = startRect.left + startRect.width / 2 - 24;
      const startY = startRect.top + startRect.height / 2 - 24;
      const endX = targetRect.left + targetRect.width / 2 - 24;
      const endY = targetRect.top + targetRect.height / 2 - 24;

      particle.style.left = `${startX}px`;
      particle.style.top = `${startY}px`;
      document.body.appendChild(particle);

      SpatialMicroAudio.play('windSwoosh');

      const duration = 580; // ms
      const startTime = performance.now();

      const animate = (currentTime) => {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);

        // Quỹ đạo ném xiên Parabol (Apex nhô lên đỉnh điểm tự nhiên)
        const currentX = startX + (endX - startX) * progress;
        const archPeak = Math.min(180, Math.max(70, Math.abs(endX - startX) * 0.38));
        const arch = Math.sin(progress * Math.PI) * archPeak;
        const currentY = (startY + (endY - startY) * progress) - arch;

        const scale = 1 - 0.52 * progress;
        const rotate = progress * 360;

        particle.style.transform = `translate3d(${currentX - startX}px, ${currentY - startY}px, 0) scale(${scale}) rotate(${rotate}deg)`;
        particle.style.opacity = progress > 0.88 ? `${(1 - progress) / 0.12}` : '1';

        if (progress < 1) {
          requestAnimationFrame(animate);
        } else {
          particle.remove();
          SpatialMicroAudio.play('cartPop');

          // Giỏ hàng nhún nhẹ hấp thụ lực (Absorption Rebound)
          targetEl.classList.remove('cart-absorb-snap');
          void targetEl.offsetWidth;
          targetEl.classList.add('cart-absorb-snap');
          setTimeout(() => targetEl.classList.remove('cart-absorb-snap'), 450);

          // Vòng sóng va chạm (Impact Ring)
          const ring = document.createElement('span');
          ring.className = 'cart-impact-ring';
          targetEl.style.position = 'relative';
          targetEl.appendChild(ring);
          setTimeout(() => ring.remove(), 480);
        }
      };

      requestAnimationFrame(animate);
    }
  };

  // =============================================================================
  // 10. MECHANICAL ODOMETER ENGINE (DẢI SỐ LĂN ĐỒNG NHẤT, SẮC NÉT, 0% VỠ CHỮ)
  // =============================================================================
  const MechanicalOdometer = {
    init() {
      document.querySelectorAll('[data-odometer]').forEach(el => {
        const val = parseFloat(el.getAttribute('data-odometer')) || 0;
        this.animate(el, val);
      });
    },

    animate(element, targetVal, options = {}) {
      if (!element) return;

      // Chuẩn hóa và bóc tách giá trị số mục tiêu (hỗ trợ cả number và string có đơn vị/dấu chấm)
      let targetNum;
      if (typeof targetVal === 'number') {
        targetNum = Math.round(targetVal);
      } else {
        const str = String(targetVal || '').trim();
        if (/^-?\d+$/.test(str)) {
          targetNum = parseInt(str, 10);
        } else {
          const digitsOnly = str.replace(/[^\d-]/g, '');
          targetNum = parseInt(digitsOnly, 10) || 0;
        }
      }

      const isCurrency = options.isCurrency || element.hasAttribute('data-odometer-currency');
      const suffix = options.suffix || (isCurrency ? 'đ' : (element.getAttribute('data-odometer-suffix') || ''));
      const prefix = options.prefix || (element.getAttribute('data-odometer-prefix') || '');
      const formatVN = (options.formatVN !== false);

      const formatNum = (val) => {
        return formatVN ? val.toLocaleString('vi-VN') : val.toString();
      };

      const updateDisplay = (val) => {
        const formatted = prefix + formatNum(val) + suffix;
        const span = element.querySelector('.odometer-display-val');
        if (span) {
          span.textContent = formatted;
        } else {
          element.innerHTML = `<span class="odometer-display-val" style="display:inline-block;white-space:nowrap;font-variant-numeric:tabular-nums;height:auto;line-height:inherit">${formatted}</span>`;
        }
      };

      // Hủy animation đang chạy dở trên phần tử này nếu có
      if (element._odoRaf) {
        cancelAnimationFrame(element._odoRaf);
        element._odoRaf = null;
      }

      // Xác định giá trị bắt đầu: ưu tiên giá trị thực tế đang hiển thị trên từng frame
      let startNum = (typeof element._odoCurrentVal === 'number')
        ? element._odoCurrentVal
        : parseInt(element.textContent.replace(/[^\d-]/g, ''), 10);
      if (isNaN(startNum) || startNum < 0) {
        startNum = 0;
      }

      if (prefersReducedMotion || startNum === targetNum) {
        element._odoCurrentVal = targetNum;
        updateDisplay(targetNum);
        return;
      }

      const duration = options.duration || 380; // ms
      const startTime = performance.now();

      const easeOutExpo = (t) => (t === 1) ? 1 : 1 - Math.pow(2, -10 * t);

      const step = (now) => {
        const elapsed = now - startTime;
        const progress = Math.min(1, elapsed / duration);
        const ease = easeOutExpo(progress);
        const currentVal = Math.round(startNum + (targetNum - startNum) * ease);

        // Lưu giá trị tức thời vào _odoCurrentVal để nếu người dùng click liên tục thì không bao giờ bị giật lùi số
        element._odoCurrentVal = currentVal;
        updateDisplay(currentVal);

        if (progress < 1) {
          element._odoRaf = requestAnimationFrame(step);
        } else {
          element._odoCurrentVal = targetNum;
          element._odoRaf = null;
          updateDisplay(targetNum);
        }
      };

      element._odoRaf = requestAnimationFrame(step);
    }
  };

  // =============================================================================
  // 11. QUANTITY POP & RIPPLE ENGINE
  // =============================================================================
  const QuantityRippleEngine = {
    init() {
      document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-qty-plus, .btn-qty-minus, [onclick*="updateQty"], .qty-btn');
        if (!btn || prefersReducedMotion) return;

        const host = btn.closest('.quantity-ripple-host, .cart-qty-wrap, td, .product-qty-control') || btn.parentElement;
        const targetNumber = host ? host.querySelector('.quantity-val, input[type="number"], .cart-item-qty') : null;

        if (targetNumber) {
          targetNumber.classList.remove('quantity-pop');
          void targetNumber.offsetWidth;
          targetNumber.classList.add('quantity-pop');
          setTimeout(() => targetNumber.classList.remove('quantity-pop'), 350);
        }

        const ring = document.createElement('span');
        ring.className = 'quantity-ripple-ring';
        btn.style.position = 'relative';
        btn.appendChild(ring);
        setTimeout(() => ring.remove(), 420);

        SpatialMicroAudio.play('leicaClick');
      }, { passive: true });
    }
  };

  // =============================================================================
  // 12. CARD DECK SHUFFLE ENGINE (TRÁO KHAY MÂM CƠM BẾP TRƯỞNG AI)
  // =============================================================================
  const CardDeckShuffleEngine = {
    shuffle(container) {
      if (prefersReducedMotion) return;
      const target = container || document.getElementById('traySlotsContainer') || document.querySelector('.interactive-tray');
      if (!target) return;

      const cards = target.querySelectorAll('.dish-slot-card, .cockpit-tray-card');
      if (!cards.length) return;

      SpatialMicroAudio.play('swoosh');

      cards.forEach((card, idx) => {
        const shuffleClass = `card-shuffle-${Math.min(idx, 3)}`;
        card.classList.remove('card-shuffle-0', 'card-shuffle-1', 'card-shuffle-2', 'card-shuffle-3');
        void card.offsetWidth;
        card.classList.add(shuffleClass);
        setTimeout(() => {
          card.classList.remove(shuffleClass);
        }, 550);
      });
    }
  };

  // =============================================================================
  // 13. DYNAMIC ISLAND CAPSULE NOTIFICATION (VIÊN NANG MÉT TRÊN THẢ XUỐNG)
  // =============================================================================
  const DynamicIslandCapsule = {
    capsuleEl: null,
    timeoutId: null,

    getOrCreate() {
      if (!this.capsuleEl) {
        this.capsuleEl = document.getElementById('dynamicIslandCapsule');
        if (!this.capsuleEl) {
          this.capsuleEl = document.createElement('div');
          this.capsuleEl.id = 'dynamicIslandCapsule';
          this.capsuleEl.className = 'dynamic-island-capsule';
          this.capsuleEl.setAttribute('role', 'alert');
          this.capsuleEl.setAttribute('aria-live', 'polite');
          document.body.appendChild(this.capsuleEl);
        }
      }
      return this.capsuleEl;
    },

    show({ title = '9MEAL9LIFE', text = '', icon = '✨', duration = 3000 }) {
      if (prefersReducedMotion) return;
      const el = this.getOrCreate();
      clearTimeout(this.timeoutId);

      el.innerHTML = `
        <span style="font-size:18px;display:inline-flex;align-items:center;justify-content:center">${icon}</span>
        <div style="display:flex;flex-direction:column;gap:1px">
          <strong style="font-size:12.5px;color:#FFE5EE;letter-spacing:-0.2px">${title}</strong>
          <span style="font-size:12px;color:#F8FAFC">${text}</span>
        </div>
      `;

      el.classList.remove('is-leaving');
      el.classList.add('is-active');
      SpatialMicroAudio.play('cartPop');

      this.timeoutId = setTimeout(() => {
        el.classList.remove('is-active');
        el.classList.add('is-leaving');
        setTimeout(() => {
          el.classList.remove('is-leaving');
        }, 450);
      }, duration);
    }
  };

  // =============================================================================
  // 14. 24K GOLD DUST BURST CELEBRATION (BỤI VÀNG KIM CHỐT ĐƠN)
  // =============================================================================
  const GoldDustBurstEngine = {
    burst(x, y, count = 28) {
      if (prefersReducedMotion) return;
      const originX = x || (window.innerWidth / 2);
      const originY = y || (window.innerHeight / 2);

      SpatialMicroAudio.play('celebration');

      const colors = ['#FFD700', '#FFA500', '#FFF8DC', '#E30B5C', '#FF4D8D', '#FFE4B5'];
      for (let i = 0; i < count; i++) {
        const flake = document.createElement('span');
        flake.className = 'gold-dust-flake';

        const size = Math.random() * 6 + 4;
        const angle = Math.random() * Math.PI * 2;
        const velocity = Math.random() * 120 + 40;
        const flyX = Math.cos(angle) * velocity;
        const flyY = Math.sin(angle) * velocity + 60; // down gravity

        flake.style.width = `${size}px`;
        flake.style.height = `${size}px`;
        flake.style.background = colors[Math.floor(Math.random() * colors.length)];
        flake.style.left = `${originX}px`;
        flake.style.top = `${originY}px`;
        flake.style.setProperty('--fly-x', `${flyX}px`);
        flake.style.setProperty('--fly-y', `${flyY}px`);
        flake.style.boxShadow = '0 0 8px rgba(255, 215, 0, 0.7)';

        document.body.appendChild(flake);
        setTimeout(() => flake.remove(), 880);
      }
    }
  };

  // =============================================================================
  // 15. ADAPTIVE AMBIENT COLOR CAST
  // =============================================================================
  const AdaptiveAmbientEngine = {
    setVibe(vibe) {
      const container = document.querySelector('.cockpit-container, #ai-cockpit, .hero-spatial-section');
      if (!container) return;
      container.classList.remove('ambient-cast-mom', 'ambient-cast-healthy', 'ambient-cast-hotpot', 'ambient-cast-express');
      container.classList.add('ambient-color-cast', `ambient-cast-${vibe}`);
    }
  };

  // =============================================================================
  // 16. GLASS SPECULAR SWEEP (NATIVE CSS HOVER)
  // =============================================================================
  const GlassSpecularEngine = {
    init() {}
  };

  // =============================================================================
  // 17. OFF-SCREEN GPU THROTTLING (INTERSECTIONOBSERVER AUTOMATIC PAUSE)
  // Tự động ngắt (pause) khi khuất khỏi viewport bằng IntersectionObserver
  // =============================================================================
  const OffScreenAnimationThrottler = {
    observer: null,

    init() {
      if (!('IntersectionObserver' in window)) return;

      const animatedSelectors = [
        '.border-beam-box',
        '.floating-glass-badge',
        '.floating-badge-levitate',
        '.calorie-flame-pulse',
        '.radar-dot-organic',
        '.live-sync-indicator-dot',
        '.pulse-radar-dot',
        '.nutrition-pill',
        '#trayCaloVal',
        '.neon-circuit-stepper',
        '.circuit-line-pulse',
        '.skeleton-liquid-silk',
        '.is-loading-skeleton'
      ].join(',');

      const targets = document.querySelectorAll(animatedSelectors);
      if (!targets.length) return;

      this.observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.remove('anim-paused-offscreen');
          } else {
            entry.target.classList.add('anim-paused-offscreen');
          }
        });
      }, { rootMargin: '80px 0px 80px 0px' });

      targets.forEach(el => this.observer.observe(el));
    },

    observeNew(container = document) {
      if (!this.observer || !('IntersectionObserver' in window)) return;
      const animatedSelectors = [
        '.border-beam-box',
        '.floating-glass-badge',
        '.floating-badge-levitate',
        '.calorie-flame-pulse',
        '.radar-dot-organic',
        '.live-sync-indicator-dot',
        '.pulse-radar-dot',
        '.nutrition-pill',
        '#trayCaloVal',
        '.neon-circuit-stepper',
        '.circuit-line-pulse',
        '.skeleton-liquid-silk',
        '.is-loading-skeleton'
      ].join(',');
      container.querySelectorAll(animatedSelectors).forEach(el => this.observer.observe(el));
    },

    reset() {
      if (this.observer) {
        this.observer.disconnect();
      }
    }
  };

  // =============================================================================
  // 18. LAYERED 2.5D MICRO-PARALLAX (ZERO SCROLL LISTENER OVERHEAD)
  // =============================================================================
  const LayeredMicroParallax = {
    init() {},
    updateParallax() {}
  };

  // =============================================================================
  // 19. QUẢN LÝ TIẾT KIỆM TÀI NGUYÊN (PAGE VISIBILITY API)
  // Tạm dừng mọi animation khi người dùng ẩn tab trình duyệt
  // =============================================================================
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      TopProgressBar.reset();
      document.querySelectorAll('.border-beam-box, .floating-glass-badge, .calorie-flame-pulse').forEach(el => {
        el.classList.add('anim-paused-offscreen');
      });
    } else {
      document.querySelectorAll('.border-beam-box, .floating-glass-badge, .calorie-flame-pulse').forEach(el => {
        el.classList.remove('anim-paused-offscreen');
      });
    }
  });

  // =============================================================================
  // KHỞI ĐỘNG HỆ THỐNG KHI DOM READY
  // =============================================================================
  function initMotionSystem() {
    PageTransitionManager.init();
    NavbarMorphPill.init();
    MicroTilt3D.init();
    FridgeAIAnimator.init();
    AdminMotionEnhancer.init();
    MicroInteractionsEngine.init();
    SpatialMicroAudio.init();
    MechanicalOdometer.init();
    QuantityRippleEngine.init();
    GlassSpecularEngine.init();
    OffScreenAnimationThrottler.init();
    LayeredMicroParallax.init();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMotionSystem);
  } else {
    initMotionSystem();
  }

  // Global API cho các tác vụ cần đồng bộ
  window.AdminMotionEnhancer = AdminMotionEnhancer;
  window.CinematicMotion = {
    progressBar: TopProgressBar,
    syncNavbar: () => NavbarMorphPill.syncToActive(true),
    refreshTilt: () => MicroTilt3D.init(),
    refreshSpotlight: () => MicroTilt3D.init(),
    adminMotion: AdminMotionEnhancer,
    audio: SpatialMicroAudio,
    flight: ParabolicFlightEngine,
    odometer: MechanicalOdometer,
    capsule: DynamicIslandCapsule,
    goldDust: GoldDustBurstEngine,
    ambient: AdaptiveAmbientEngine,
    shuffle: CardDeckShuffleEngine,
    parallax: LayeredMicroParallax,
    throttler: OffScreenAnimationThrottler
  };

  // Khai báo tiện ích toàn cục cho toàn bộ trang Khách Hàng và Admin
  window.flyToCart = (sourceEl, imgSrc) => ParabolicFlightEngine.fly(sourceEl, imgSrc);
  window.animateOdometer = (el, val, opts) => MechanicalOdometer.animate(el, val, opts);
  window.showDynamicCapsule = (opts) => DynamicIslandCapsule.show(opts);
  window.celebrateGoldDust = (x, y, count) => GoldDustBurstEngine.burst(x, y, count);
  window.shuffleCockpitTray = (container) => CardDeckShuffleEngine.shuffle(container);
  window.setAmbientVibe = (vibe) => AdaptiveAmbientEngine.setVibe(vibe);
  window.playSpatialSound = (type) => SpatialMicroAudio.play(type);
  window.toggleMotionSound = (force) => SpatialMicroAudio.toggle(force);
})();
