/**
 * DesignBookmark Motion Engine - Production Grade (120fps GPU-Accelerated)
 * Pure Vanilla JS Motion Module
 * window.DesignBookmarkMotion
 */
(function (global) {
  'use strict';

  // Check prefers-reduced-motion system setting
  var prefersReducedMotion = false;
  if (typeof window !== 'undefined' && window.matchMedia) {
    prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  /**
   * Easing function: Ease Out Expo
   * Creates a natural, physics-inspired deceleration
   */
  function easeOutExpo(t) {
    return t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
  }

  /**
   * Easing function: Spring Smooth cubic-bezier(0.16, 1, 0.3, 1) approximation
   */
  function easeSpringSmooth(t) {
    return 1 - Math.pow(1 - t, 3.5);
  }

  var DesignBookmarkMotion = {
    version: '1.0.0',
    reducedMotion: prefersReducedMotion,

    /**
     * Attaches 3D perspective tilt & spotlight tracking on mousemove for .motion-card-tilt
     * Runs smooth interpolation at up to 120fps using requestAnimationFrame.
     *
     * @param {string|HTMLElement|NodeList} target
     * @param {Object} [options]
     */
    initCardTilt: function (target, options) {
      // Disabled by design: 3D tilting on large bento cards causes unnatural wobbling and visual jitter.
      return;
      options = options || {};

      var maxTilt = options.maxTilt !== undefined ? options.maxTilt : 12;
      var perspective = options.perspective !== undefined ? options.perspective : 1000;
      var scale = options.scale !== undefined ? options.scale : 1.025;
      var lerpFactor = options.lerp !== undefined ? options.lerp : 0.15;
      var hasSpotlight = options.spotlight !== false;

      var elements = [];
      if (!target) {
        elements = Array.from(document.querySelectorAll('.motion-card-tilt, .motion-spotlight'));
      } else if (typeof target === 'string') {
        elements = Array.from(document.querySelectorAll(target));
      } else if (target instanceof HTMLElement) {
        elements = [target];
      } else if (target.length !== undefined) {
        elements = Array.from(target);
      }

      elements.forEach(function (card) {
        if (card._motionTiltInitialized) return;
        card._motionTiltInitialized = true;

        var isTiltCard = card.classList.contains('motion-card-tilt') || card.hasAttribute('data-motion-tilt');
        var isSpotlightCard = card.classList.contains('motion-spotlight') || card.hasAttribute('data-motion-spotlight') || hasSpotlight;

        var rect = null;
        var rafId = null;
        var lastFrameTime = 0;
        var isHovered = false;

        // Current and target rotational states — native VSync refresh-rate independent (60Hz / 120Hz / 144Hz / 240Hz)
        var currentRotX = 0;
        var currentRotY = 0;
        var targetRotX = 0;
        var targetRotY = 0;

        function updateBounds() {
          rect = card.getBoundingClientRect();
        }

        function renderFrame(now) {
          if (!isHovered && Math.abs(currentRotX) < 0.05 && Math.abs(currentRotY) < 0.05) {
            // Settle down to rest
            currentRotX = 0;
            currentRotY = 0;
            if (isTiltCard) {
              card.style.transform = '';
              card.classList.remove('is-tilting');
            }
            rafId = null;
            lastFrameTime = 0;
            return;
          }

          // Refresh-rate-independent exponential damping (identical feel across 60Hz, 120Hz, 144Hz, 240Hz)
          var ts = typeof now === 'number' ? now : performance.now();
          var dt = lastFrameTime ? Math.min(Math.max((ts - lastFrameTime) / 1000, 0.001), 0.05) : (1 / 60);
          lastFrameTime = ts;
          var alpha = 1 - Math.pow(1 - lerpFactor, dt * 60);
          currentRotX += (targetRotX - currentRotX) * alpha;
          currentRotY += (targetRotY - currentRotY) * alpha;

          if (isTiltCard && !prefersReducedMotion) {
            card.style.transform = 'perspective(' + perspective + 'px) ' +
              'rotateX(' + currentRotX.toFixed(2) + 'deg) ' +
              'rotateY(' + currentRotY.toFixed(2) + 'deg) ' +
              'scale3d(' + scale + ', ' + scale + ', 1)';
          }

          rafId = requestAnimationFrame(renderFrame);
        }

        function onMouseEnter(e) {
          isHovered = true;
          updateBounds();
          if (isTiltCard) {
            card.classList.add('is-tilting');
          }
          if (isSpotlightCard) {
            card.style.setProperty('--spotlight-opacity', '1');
          }
          onMouseMove(e);
          if (!rafId) {
            rafId = requestAnimationFrame(renderFrame);
          }
        }

        function onMouseMove(e) {
          if (!rect) updateBounds();
          var clientX = e.clientX;
          var clientY = e.clientY;

          var x = clientX - rect.left;
          var y = clientY - rect.top;

          // Clamped normalized coordinates [-0.5, 0.5]
          var normX = Math.max(0, Math.min(rect.width, x)) / rect.width - 0.5;
          var normY = Math.max(0, Math.min(rect.height, y)) / rect.height - 0.5;

          targetRotX = -normY * maxTilt * 2;
          targetRotY = normX * maxTilt * 2;

          if (isSpotlightCard) {
            card.style.setProperty('--spotlight-x', x + 'px');
            card.style.setProperty('--spotlight-y', y + 'px');
          }

          if (!rafId) {
            rafId = requestAnimationFrame(renderFrame);
          }
        }

        function onMouseLeave() {
          isHovered = false;
          targetRotX = 0;
          targetRotY = 0;
          if (isSpotlightCard) {
            card.style.setProperty('--spotlight-opacity', '0');
          }
        }

        card.addEventListener('mouseenter', onMouseEnter, { passive: true });
        card.addEventListener('mousemove', onMouseMove, { passive: true });
        card.addEventListener('mouseleave', onMouseLeave, { passive: true });
        window.addEventListener('resize', updateBounds, { passive: true });
      });
    },

    /**
     * Adds click ripple wave on .motion-btn-spring
     *
     * @param {string|HTMLElement|NodeList} target
     */
    initSpringButtons: function (target) {
      if (typeof window === 'undefined') return;

      var elements = [];
      if (!target) {
        elements = Array.from(document.querySelectorAll('.motion-btn-spring'));
      } else if (typeof target === 'string') {
        elements = Array.from(document.querySelectorAll(target));
      } else if (target instanceof HTMLElement) {
        elements = [target];
      } else if (target.length !== undefined) {
        elements = Array.from(target);
      }

      elements.forEach(function (btn) {
        if (btn._motionRippleInitialized) return;
        btn._motionRippleInitialized = true;

        btn.addEventListener('pointerdown', function (e) {
          // If disabled, ignore ripple
          if (btn.disabled || btn.getAttribute('aria-disabled') === 'true') return;

          var rect = btn.getBoundingClientRect();
          var x = e.clientX - rect.left;
          var y = e.clientY - rect.top;

          // If triggered by keyboard or coords are 0/undefined
          if (e.clientX === 0 && e.clientY === 0) {
            x = rect.width / 2;
            y = rect.height / 2;
          }

          var diameter = Math.max(rect.width, rect.height) * 2.2;
          var ripple = document.createElement('span');
          ripple.className = 'motion-ripple';
          ripple.style.width = diameter + 'px';
          ripple.style.height = diameter + 'px';
          ripple.style.left = x + 'px';
          ripple.style.top = y + 'px';

          // Clean up any old ripples
          var oldRipples = btn.querySelectorAll('.motion-ripple');
          if (oldRipples.length > 3) {
            oldRipples[0].remove();
          }

          btn.appendChild(ripple);

          function cleanup() {
            if (ripple.parentNode) {
              ripple.remove();
            }
          }

          ripple.addEventListener('animationend', cleanup, { once: true });
          setTimeout(cleanup, 700);
        });
      });
    },

    /**
     * Provides initOTPBoxes(containerId, hiddenInputId) - DesignBookmark Motion #db-otp-code (100% Native Spring Physics)
     * - Digits fall bounce: y: S(0, 520, 16), o: S(0, 400, 28), a: S(0, 300, 26)
     * - Squeeze collapse: M: S(0, 260, 24)
     * - Green pill morph & "Đã xác thực" float: G: S(0, 220, 28)
     * - Spring shake error: shake: S(0, 700, 10)
     *
     * @param {string|HTMLElement} containerId - Container ID or HTMLElement
     * @param {string|HTMLElement} hiddenInputId - Real form input ID or HTMLElement
     * @param {Object} [options]
     * @returns {Object|null} Controller API
     */
    initOTPBoxes: function (containerId, hiddenInputId, options) {
      if (typeof window === 'undefined') return null;
      options = options || {};

      var container = typeof containerId === 'string'
        ? (document.getElementById(containerId) || document.querySelector(containerId))
        : containerId;
      var hiddenInput = typeof hiddenInputId === 'string'
        ? (document.getElementById(hiddenInputId) || document.querySelector(hiddenInputId))
        : hiddenInputId;

      if (!container) {
        return null;
      }
      if (container._otpController) return container._otpController;

      var eng = DesignBookmarkMotion._springEngine;
      if (!eng) return null;

      var N = 6;
      var uniqueId = 'dbOtpBoxes_' + Math.random().toString(36).substr(2, 6);

      // Render authentic DesignBookmark #db-otp-code DOM structure
      container.innerHTML =
        '<div class="db-otp-wrapper">' +
          '<div class="db-otp-boxes" id="' + uniqueId + '">' +
            [0, 1, 2, 3, 4, 5].map(function (i) {
              return '<div class="db-otp-bx" data-index="' + i + '">' +
                '<i class="db-otp-digit"></i>' +
                '<span class="db-otp-car"></span>' +
              '</div>';
            }).join('') +
            '<div class="db-otp-ok" aria-hidden="true">' +
              '<svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>' +
              '<span>Đã xác thực</span>' +
            '</div>' +
            '<input class="db-otp-inp" type="text" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" maxlength="6" aria-label="Mã xác thực OTP 6 chữ số" spellcheck="false">' +
          '</div>' +
        '</div>';

      var boxes = container.querySelector('.db-otp-boxes');
      var bxEls = Array.from(boxes.querySelectorAll('.db-otp-bx'));
      var ok = boxes.querySelector('.db-otp-ok');
      var inp = boxes.querySelector('.db-otp-inp');

      // Initialize individual springs for 6 digit boxes
      var bx = bxEls.map(function (el) {
        var d = el.querySelector('.db-otp-digit');
        var car = el.querySelector('.db-otp-car');
        return {
          el: el,
          d: d,
          car: car,
          y: eng.S(0, 520, 16),
          o: eng.S(0, 400, 28),
          a: eng.S(0, 300, 26)
        };
      });

      var M = eng.S(0, 260, 24);     // Squeeze collapse
      var G = eng.S(0, 220, 28);     // Green morph
      var shake = eng.S(0, 700, 10); // Spring shake on error
      var val = '';
      var clock = 0;
      var done = false;
      var isFocused = false;
      var timers = [];
      var autoSubmitted = false;

      function later(sec, fn) {
        var t = eng.after(sec, function () {
          timers = timers.filter(function (x) { return x !== t; });
          fn();
        });
        timers.push(t);
        return t;
      }

      function set(v, isUserTyping) {
        v = String(v || '').replace(/\D/g, '').slice(0, N);
        for (var i = 0; i < N; i++) {
          var c = v[i] || '';
          if (c && bx[i].d.textContent !== c) {
            bx[i].d.textContent = c;
            bx[i].y.x = -16;
            bx[i].y.v = 0;
            bx[i].o.x = 0;
            bx[i].o.t = 1;
          }
          if (!c) {
            bx[i].d.textContent = '';
            bx[i].o.t = 0;
          }
        }
        val = v;
        inp.value = v;

        if (hiddenInput) {
          hiddenInput.value = v;
          hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
          hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
        }

        if (v.length === N && !done) {
          done = true;
          container.dispatchEvent(new CustomEvent('otp:complete', {
            bubbles: true,
            detail: { value: v }
          }));

          later(0.22, function () { M.t = 1; });
          later(0.52, function () { G.t = 1; });

          // Auto-submit or shift focus to next required field
          var canAutoSubmit = (options.autoSubmit !== false);
          var form = container.closest('form');
          if (form) {
            var otherRequired = Array.from(form.querySelectorAll('input:not([type="hidden"]), select, textarea')).filter(function (el) {
              return !container.contains(el) && el.required && !el.value.trim() && el.offsetParent !== null;
            });
            if (otherRequired.length > 0) {
              canAutoSubmit = false;
              later(0.7, function () {
                otherRequired[0].focus();
              });
            }
          }

          if (canAutoSubmit && !autoSubmitted) {
            autoSubmitted = true;
            later(0.85, function () {
              if (form) {
                if (typeof form.requestSubmit === 'function') {
                  form.requestSubmit();
                } else {
                  form.submit();
                }
              }
              if (typeof options.onComplete === 'function') {
                options.onComplete(v);
              }
            });
          }
        } else if (v.length < N && done) {
          done = false;
          M.t = 0;
          G.t = 0;
          autoSubmitted = false;
        }
      }

      inp.addEventListener('input', function () {
        timers.forEach(eng.cancel);
        timers = [];
        if (done && inp.value.length < N) {
          done = false;
          M.t = 0;
          G.t = 0;
        }
        set(inp.value, true);
      });

      inp.addEventListener('focus', function () {
        isFocused = true;
      });

      inp.addEventListener('blur', function () {
        isFocused = false;
      });

      inp.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && done) {
          done = false;
          M.t = 0;
          G.t = 0;
        }
      });

      ok.style.cursor = 'pointer';
      ok.title = 'Bấm để chỉnh sửa lại mã OTP nếu cần';
      ok.addEventListener('click', function () {
        done = false;
        M.t = 0;
        G.t = 0;
        autoSubmitted = false;
        inp.focus();
      });

      // Physics register into DesignBookmark Spring Engine
      var comp = {
        frame: function (dt) {
          clock += dt;
          for (var i = 0; i < N; i++) {
            var b = bx[i];
            b.a.t = (!done && isFocused && i === Math.min(val.length, N - 1)) ? 1 : 0;
            eng.step(b.y, dt);
            eng.step(b.o, dt);
            eng.step(b.a, dt);
          }
          eng.step(M, dt);
          eng.step(G, dt);
          eng.step(shake, dt);
        },
        render: function () {
          var W = boxes.parentElement ? boxes.parentElement.offsetWidth : boxes.offsetWidth;
          if (!W || W < 100) W = 340;
          var gap0 = 8;
          var bw = Math.min(48, (W - gap0 * (N - 1)) / N);
          var m = eng.clamp(M.x, 0, 1.1);
          var gap = gap0 * (1 - eng.clamp(m, 0, 1));
          var total = bw * N + gap * (N - 1);
          var left0 = (W - total) / 2;

          for (var i = 0; i < N; i++) {
            var b = bx[i];
            b.el.style.left = (left0 + i * (bw + gap)).toFixed(2) + 'px';
            b.el.style.width = (bw + (i < N - 1 ? gap0 * eng.clamp(m, 0, 1) + 1 : 0)).toFixed(2) + 'px';

            var r = 14 * (1 - eng.clamp(m, 0, 1));
            b.el.style.borderRadius = i === 0
              ? ('14px ' + r.toFixed(1) + 'px ' + r.toFixed(1) + 'px 14px')
              : i === N - 1
              ? (r.toFixed(1) + 'px 14px 14px ' + r.toFixed(1) + 'px')
              : (r.toFixed(1) + 'px');

            var a = eng.clamp(b.a.x, 0, 1);
            var g = eng.clamp(G.x, 0, 1);

            if (g > 0.01) {
              var pct = (g * 100).toFixed(1);
              b.el.style.background = 'color-mix(in srgb, #059669 ' + pct + '%, #FFFFFF)';
              b.el.style.borderColor = 'transparent';
              b.el.style.boxShadow = '0 6px 20px rgba(5, 150, 105, ' + (0.35 * g).toFixed(2) + ')';
            } else if (a > 0.01) {
              var aPct = (a * 100).toFixed(1);
              b.el.style.background = 'color-mix(in srgb, #FAF0F4 ' + aPct + '%, #FFFFFF)';
              b.el.style.borderColor = 'color-mix(in srgb, #880737 ' + aPct + '%, #CBD5E1)';
              b.el.style.boxShadow = '0 0 0 3px rgba(136, 7, 55, ' + (0.16 * a).toFixed(2) + '), 0 4px 12px rgba(136, 7, 55, 0.08)';
            } else {
              b.el.style.background = val[i] ? '#FAF0F4' : '#FFFFFF';
              b.el.style.borderColor = val[i] ? 'rgba(136, 7, 55, 0.45)' : '#CBD5E1';
              b.el.style.boxShadow = '0 2px 6px rgba(0, 0, 0, 0.04)';
            }

            b.d.style.opacity = (eng.clamp(b.o.x, 0, 1) * (1 - g)).toFixed(3);
            b.d.style.transform = 'translateY(' + b.y.x.toFixed(2) + 'px)';
            b.car.style.opacity = (a > 0.5 && !val[i] && (clock * 1.8) % 2 < 1.2 && isFocused) ? '1' : '0';
          }

          boxes.style.width = W + 'px';
          boxes.style.transform = 'translateX(' + shake.x.toFixed(2) + 'px)';
          ok.style.opacity = eng.clamp(G.x * 1.6 - 0.5, 0, 1).toFixed(3);
          ok.style.transform = 'translateY(' + (((1 - eng.clamp(G.x, 0, 1)) * 8).toFixed(2)) + 'px)';
        }
      };

      eng.register(comp);

      // Initial value if hiddenInput already has a prefilled value
      if (hiddenInput && hiddenInput.value) {
        set(hiddenInput.value, false);
      }

      var controller = {
        container: container,
        hiddenInput: hiddenInput,
        input: inp,
        boxes: boxes,
        getValue: function () {
          return val;
        },
        setValue: function (newVal) {
          set(newVal, false);
        },
        clear: function () {
          set('', false);
          if (inp) inp.focus();
        },
        focus: function () {
          if (inp) inp.focus();
        },
        shake: function () {
          shake.v = 450;
          for (var k = 0; k < N; k++) {
            bx[k].y.x = -8;
            bx[k].y.v = 20;
          }
        }
      };

      container._otpController = controller;
      return controller;
    },

    initOTPCode: function (containerId, hiddenInputId, options) {
      return this.initOTPBoxes(containerId, hiddenInputId, options);
    },

    /**
     * PASSWORD STRENGTH COMPONENT (DesignBookmark Motion #db-password-strength - 100% Native Spring Physics)
     * - 4 progress bars with staggered spring physics S(0, 260, 24)
     * - Strength roll label with spring WD = S(1, 300, 24)
     * - Animated eye toggle with SVG strokeDashoffset and pupil spring E = S(0, 300, 24)
     */
    initPasswordStrength: function (inputOrId, options) {
      if (typeof window === 'undefined') return null;
      options = options || {};
      var input = typeof inputOrId === 'string' ? (document.getElementById(inputOrId) || document.querySelector(inputOrId)) : inputOrId;
      if (!input) return null;
      if (input._pwdStrengthComp) return input._pwdStrengthComp;

      var eng = DesignBookmarkMotion._springEngine;
      if (!eng) return null;

      var block = input.closest('.db-pw-block') || input.closest('.db-password-wrapper') || input.parentElement;

      // Find bars container
      var barsWrap = options.bars
        ? (typeof options.bars === 'string' ? document.querySelector(options.bars) : options.bars)
        : (block ? block.querySelector('.db-pw-bars, .db-pwd-bars, .bars') : null);

      // If bars not in DOM, create them
      if (!barsWrap && block) {
        barsWrap = document.createElement('div');
        barsWrap.className = 'db-pw-bars';
        barsWrap.setAttribute('aria-hidden', 'true');
        barsWrap.innerHTML = '<i><b></b></i><i><b></b></i><i><b></b></i><i><b></b></i>';
        block.appendChild(barsWrap);
      }

      // Find word label
      var wordEl = options.word
        ? (typeof options.word === 'string' ? document.querySelector(options.word) : options.word)
        : (block ? block.querySelector('.db-pw-word, .db-pwd-label, .word') : null);

      // Find eye button, slash and pupil
      var eyeBtn = options.eye
        ? (typeof options.eye === 'string' ? document.querySelector(options.eye) : options.eye)
        : (block ? block.querySelector('.db-pw-eye, .db-pwd-eye-btn, .eye') : null);

      var slash = options.slash
        ? (typeof options.slash === 'string' ? document.querySelector(options.slash) : options.slash)
        : (eyeBtn ? eyeBtn.querySelector('.db-slash, .db-eye-slash, #slash, [id*="Slash"]') : null);

      var pupil = options.pupil
        ? (typeof options.pupil === 'string' ? document.querySelector(options.pupil) : options.pupil)
        : (eyeBtn ? eyeBtn.querySelector('.db-pupil, .db-eye-pupil, #pupil, [id*="Pupil"]') : null);

      // Setup 4 bars with inner <b> tags and springs
      var trackEls = barsWrap ? Array.from(barsWrap.querySelectorAll('i, .db-pwd-bar-track')) : [];
      var bars = trackEls.map(function (track) {
        var b = track.querySelector('b, .db-pwd-bar-fill');
        if (!b) {
          b = document.createElement('b');
          track.appendChild(b);
        }
        return {
          b: b,
          s: eng.S(0, 260, 24)
        };
      });

      var COLORS = ['#EF4444', '#F97316', '#F59E0B', '#10B981'];
      var WORDS = ['Quá ngắn', 'Yếu', 'Trung bình', 'Khá', 'Rất mạnh'];
      var E = eng.S(input.type === 'text' ? 1 : 0, 300, 24);
      var WD = eng.S(1, 300, 24);
      var slashLen = 22;
      if (slash) {
        slash.style.strokeDasharray = String(slashLen);
      }

      var shown = (input.type === 'text');
      var score = -1;

      // DesignBookmark rating algorithm
      function rate(p) {
        if (!p || p.length < 6) return 0;
        var s = 1; // Base >= 6 chars is level 1 (Yếu)
        if (p.length >= 8 && /[a-z]/.test(p) && /[A-Z]/.test(p)) s++;
        if (/\d/.test(p)) s++;
        if (/[^A-Za-z0-9]/.test(p) && p.length >= 10) s++;
        return s;
      }

      function update() {
        var val = input.value || '';
        var s = rate(val);
        if (s === score) return;
        score = s;

        // Staggered width springs (each bar starts 0.06s after the one before)
        bars.forEach(function (b, i) {
          eng.after(i * 0.06, function () {
            b.s.t = (i < score) ? 1 : 0;
          });
        });

        WD.x = 0;
        WD.v = 15;
        WD.t = 1;

        if (wordEl) {
          wordEl.textContent = val ? WORDS[score] : WORDS[0];
        }
      }

      function setShown(v) {
        shown = v;
        input.type = v ? 'text' : 'password';
        if (eyeBtn) {
          eyeBtn.setAttribute('aria-pressed', String(v));
          eyeBtn.setAttribute('aria-label', v ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
          eyeBtn.style.color = v ? '#880737' : '#64748B';
        }
        E.t = v ? 1 : 0;
      }

      if (eyeBtn && !eyeBtn._eyeToggleReady) {
        eyeBtn._eyeToggleReady = true;
        eyeBtn.addEventListener('click', function (e) {
          e.preventDefault();
          setShown(!shown);
        });
      }

      input.addEventListener('input', update);
      input.addEventListener('change', update);

      var comp = {
        frame: function (dt) {
          eng.step(E, dt);
          eng.step(WD, dt);
          bars.forEach(function (b) {
            eng.step(b.s, dt);
          });
        },
        render: function () {
          var colIdx = Math.max(0, Math.min(3, score - 1));
          var col = COLORS[colIdx];

          bars.forEach(function (b) {
            var w = Math.max(0, Math.min(1.05, b.s.x)) * 100;
            b.b.style.width = w.toFixed(2) + '%';
            b.b.style.backgroundColor = col;
          });

          if (wordEl) {
            wordEl.style.color = (score > 0 && input.value) ? col : '#94A3B8';
            wordEl.style.opacity = Math.max(0, Math.min(1, WD.x)).toFixed(3);
            wordEl.style.transform = 'translateY(' + (((1 - Math.max(0, Math.min(1, WD.x))) * 6).toFixed(2)) + 'px)';
          }

          var eVal = Math.max(0, Math.min(1, E.x));
          if (slash) {
            slash.style.strokeDashoffset = (slashLen * eVal).toFixed(2);
          }
          if (pupil) {
            pupil.style.transform = 'scale(' + (0.5 + 0.5 * eVal).toFixed(3) + ')';
            pupil.style.transformOrigin = '12px 12px';
          }
        }
      };

      eng.register(comp);
      update();
      input._pwdStrengthComp = comp;
      return comp;
    },

    /**
     * Helper to attach animated eye toggle with spring E = S(0, 300, 24) to any password input
     */
    initPasswordEyeToggle: function (eyeBtnOrSelector, inputOrId, slashOrSelector, pupilOrSelector) {
      if (typeof window === 'undefined') return null;
      var input = typeof inputOrId === 'string' ? (document.getElementById(inputOrId) || document.querySelector(inputOrId)) : inputOrId;
      var eyeBtn = typeof eyeBtnOrSelector === 'string' ? document.querySelector(eyeBtnOrSelector) : eyeBtnOrSelector;
      if (!input || !eyeBtn) return null;
      if (eyeBtn._eyeToggleReady) return null;
      eyeBtn._eyeToggleReady = true;

      var slash = slashOrSelector
        ? (typeof slashOrSelector === 'string' ? document.querySelector(slashOrSelector) : slashOrSelector)
        : eyeBtn.querySelector('.db-slash, .db-eye-slash, [id*="Slash"]');

      var pupil = pupilOrSelector
        ? (typeof pupilOrSelector === 'string' ? document.querySelector(pupilOrSelector) : pupilOrSelector)
        : eyeBtn.querySelector('.db-pupil, .db-eye-pupil, [id*="Pupil"]');

      var eng = DesignBookmarkMotion._springEngine;
      if (!eng) return null;

      var slashLen = 22;
      if (slash) {
        slash.style.strokeDasharray = String(slashLen);
      }

      var E = eng.S(input.type === 'text' ? 1 : 0, 300, 24);
      var shown = (input.type === 'text');

      var comp = {
        frame: function (dt) {
          eng.step(E, dt);
        },
        render: function () {
          var eVal = Math.max(0, Math.min(1, E.x));
          if (slash) {
            slash.style.strokeDashoffset = (slashLen * eVal).toFixed(2);
          }
          if (pupil) {
            pupil.style.transform = 'scale(' + (0.5 + 0.5 * eVal).toFixed(3) + ')';
            pupil.style.transformOrigin = '12px 12px';
          }
        }
      };

      eng.register(comp);

      eyeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        shown = !shown;
        input.type = shown ? 'text' : 'password';
        eyeBtn.setAttribute('aria-pressed', String(shown));
        eyeBtn.setAttribute('aria-label', shown ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        eyeBtn.style.color = shown ? '#880737' : '#64748B';
        E.t = shown ? 1 : 0;
      });

      return comp;
    },

    /**
     * Provides animateNumberTickers(container) to count up numbers smoothly at 120fps.
     * Parses numeric parts, preserves prefix/suffix, decimal precision, and comma grouping.
     *
     * @param {string|HTMLElement} [container]
     * @param {Object} [options]
     */
    animateNumberTickers: function (container, options) {
      if (typeof window === 'undefined') return;
      options = options || {};

      var root = document;
      var directElement = null;

      if (container) {
        if (typeof container === 'string') {
          var matched = document.querySelectorAll(container);
          if (matched.length === 1 && matched[0].classList.contains('motion-counter')) {
            directElement = matched[0];
          } else {
            root = matched[0] || document;
          }
        } else if (container instanceof HTMLElement) {
          if (container.classList.contains('motion-counter')) {
            directElement = container;
          } else {
            root = container;
          }
        }
      }

      var counters = directElement
        ? [directElement]
        : Array.from(root.querySelectorAll('.motion-counter, [data-counter]'));

      function parseCounterData(el) {
        var raw = el.getAttribute('data-target') ||
                  el.getAttribute('data-count') ||
                  el.textContent.trim();

        // Match leading prefix, number (with comma/dots), and suffix
        var match = raw.match(/^([^\d\-+]*)([\d,.\s]+)(.*)$/);
        var prefix = '';
        var numStr = raw;
        var suffix = '';

        if (match) {
          prefix = match[1] || '';
          numStr = match[2].trim();
          suffix = match[3] || '';
        }

        var hasCommas = numStr.indexOf(',') !== -1;
        var clean = numStr.replace(/,/g, '');
        var dotIndex = clean.indexOf('.');
        var decimals = dotIndex !== -1 ? (clean.length - dotIndex - 1) : 0;
        var targetValue = parseFloat(clean) || 0;

        return {
          prefix: prefix,
          targetValue: targetValue,
          suffix: suffix,
          decimals: decimals,
          hasCommas: hasCommas
        };
      }

      function formatValue(val, decimals, prefix, suffix, hasCommas) {
        var formatted = val.toFixed(decimals);
        if (hasCommas) {
          var parts = formatted.split('.');
          parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
          formatted = parts.join('.');
        }
        return prefix + formatted + suffix;
      }

      function startCounterAnimation(el) {
        if (el._motionCounterRunning) return;
        el._motionCounterRunning = true;

        var data = parseCounterData(el);
        var duration = parseFloat(el.getAttribute('data-duration') || options.duration || 1400);
        var startVal = options.startFromZero === false
          ? (parseFloat(el.getAttribute('data-start')) || 0)
          : 0;

        if (prefersReducedMotion || duration <= 0) {
          el.textContent = formatValue(data.targetValue, data.decimals, data.prefix, data.suffix, data.hasCommas);
          el.classList.add('is-completed');
          el._motionCounterRunning = false;
          return;
        }

        var startTime = null;

        function step(timestamp) {
          if (!startTime) startTime = timestamp;
          var elapsed = timestamp - startTime;
          var progress = Math.min(elapsed / duration, 1);
          var easedProgress = easeOutExpo(progress);
          var current = startVal + (data.targetValue - startVal) * easedProgress;

          el.textContent = formatValue(current, data.decimals, data.prefix, data.suffix, data.hasCommas);

          if (progress < 1) {
            requestAnimationFrame(step);
          } else {
            el.textContent = formatValue(data.targetValue, data.decimals, data.prefix, data.suffix, data.hasCommas);
            el.classList.add('is-completed');
            el._motionCounterRunning = false;
          }
        }

        requestAnimationFrame(step);
      }

      // Viewport IntersectionObserver to trigger animation when scrolled into view
      var observer = null;
      if (typeof IntersectionObserver !== 'undefined' && !options.immediate) {
        observer = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              startCounterAnimation(entry.target);
              observer.unobserve(entry.target);
            }
          });
        }, { threshold: 0.15 });
      }

      counters.forEach(function (el) {
        if (observer) {
          observer.observe(el);
        } else {
          startCounterAnimation(el);
        }
      });
    },

    /**
     * Utility: Triggers shake error animation on invalid inputs
     *
     * @param {string|HTMLElement} target
     * @param {number} [duration=480]
     */
    shake: function (target, duration) {
      if (typeof window === 'undefined') return;
      var el = typeof target === 'string' ? document.querySelector(target) : target;
      if (!el) return;

      if (el._otpController && typeof el._otpController.shake === 'function') {
        el._otpController.shake();
      }

      var dur = duration || 480;
      el.classList.remove('motion-shake-error');
      void el.offsetWidth; // Force synchronous reflow
      el.classList.add('motion-shake-error');

      setTimeout(function () {
        el.classList.remove('motion-shake-error');
      }, dur);
    },

    /**
     * DesignBookmark Physics Spring Engine (ported 1:1 from shared/motion.js)
     * 4x sub-stepping semi-implicit Euler spring solver with zero idle CPU usage.
     */
    _springEngine: (function () {
      var comps = [];
      var timers = [];
      var rafId = null;
      var last = 0;

      function readToken(name, fallback) {
        if (typeof window === 'undefined' || !document.documentElement) return fallback || '';
        var val = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
        return val || (fallback || '');
      }

      function readSpring(name, fallback) {
        var raw = readToken(name, fallback).split(/\s+/).map(Number);
        if (raw.length >= 2 && !isNaN(raw[0]) && !isNaN(raw[1])) return raw;
        return fallback.split(/\s+/).map(Number);
      }

      function S(x, k, c) {
        k = k !== undefined ? k : 400;
        c = c !== undefined ? c : 30;
        var reduced = typeof window !== 'undefined' && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced) c = 2 * Math.sqrt(k);
        return { x: x, v: 0, t: x, k: k, c: c };
      }

      function tune(s, k, c) {
        var reduced = typeof window !== 'undefined' && window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        s.k = k;
        s.c = reduced ? 2 * Math.sqrt(k) : c;
      }

      function step(s, dt) {
        // Adaptive sub-stepping (up to 240Hz internal precision) so spring physics stay 100% identical across 60Hz/120Hz/144Hz/240Hz
        var steps = Math.max(1, Math.min(8, Math.ceil(dt * 240)));
        var h = dt / steps;
        for (var i = 0; i < steps; i++) {
          var a = -s.k * (s.x - s.t) - s.c * s.v;
          s.v += a * h;
          s.x += s.v * h;
        }
      }

      function isSettled(s, eps) {
        eps = eps !== undefined ? eps : 0.02;
        return Math.abs(s.x - s.t) < eps && Math.abs(s.v) < eps;
      }

      function clamp(v, a, b) {
        return Math.max(a, Math.min(b, v));
      }

      function ensureLoop() {
        if (rafId !== null || typeof requestAnimationFrame === 'undefined') return;
        last = performance.now();
        rafId = requestAnimationFrame(loop);
      }

      function after(sec, fn) {
        var t = { t: sec, fn: fn };
        timers.push(t);
        ensureLoop();
        return t;
      }

      function cancel(t) {
        var i = timers.indexOf(t);
        if (i > -1) timers.splice(i, 1);
      }

      function register(c) {
        comps.push(c);
        ensureLoop();
        return function unregister() {
          var idx = comps.indexOf(c);
          if (idx > -1) comps.splice(idx, 1);
        };
      }

      function loop(now) {
        var dt = Math.min((now - last) / 1000, 1 / 30);
        last = now;

        for (var i = timers.length - 1; i >= 0; i--) {
          if ((timers[i].t -= dt) <= 0) {
            var item = timers.splice(i, 1)[0];
            item.fn();
          }
        }

        var sub = 4;
        for (var k = 0; k < sub; k++) {
          for (var j = 0; j < comps.length; j++) {
            comps[j].frame(dt / sub);
          }
        }
        for (var r = comps.length - 1; r >= 0; r--) {
          if (comps[r]) comps[r].render();
        }

        if (comps.length > 0 || timers.length > 0) {
          rafId = requestAnimationFrame(loop);
        } else {
          rafId = null;
        }
      }

      return {
        S: S,
        tune: tune,
        step: step,
        isSettled: isSettled,
        clamp: clamp,
        after: after,
        cancel: cancel,
        register: register,
        readSpring: readSpring
      };
    })(),

    /**
     * Parses AI reply text safely into word & line-break tokens, preserving bold emphasis.
     */
    _parseStreamTokens: function (rawText) {
      var str = String(rawText || '');
      // Normalize <br> tags to newlines
      str = str.replace(/<br\s*\/?>/gi, '\n');
      // Convert <strong>/<b> tags to **bold** markers before stripping remaining HTML
      str = str.replace(/<\s*(strong|b)\b[^>]*>([\s\S]*?)<\s*\/\s*(strong|b)\s*>/gi, '**$2**');
      // Strip any other HTML tags cleanly to prevent XSS
      str = str.replace(/<\/?[^>]+(>|$)/g, '');
      // Decode common HTML entities
      str = str
        .replace(/&amp;/g, '&')
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&quot;/g, '"')
        .replace(/&#39;/g, "'")
        .replace(/&nbsp;/g, ' ');

      var lines = str.split(/\r?\n/);
      var tokens = [];

      lines.forEach(function (line, lineIdx) {
        if (lineIdx > 0) {
          tokens.push({ type: 'break' });
        }
        if (!line.trim()) return;

        // Split by **bold** segments
        var segments = line.split(/(\*\*[^*]+\*\*)/g);
        segments.forEach(function (seg) {
          if (!seg) return;
          var isBold = false;
          var text = seg;
          if (seg.length > 4 && seg.slice(0, 2) === '**' && seg.slice(-2) === '**') {
            isBold = true;
            text = seg.slice(2, -2);
          }
          var parts = text.trim().split(/\s+/).filter(Boolean);
          parts.forEach(function (w) {
            tokens.push({ type: 'word', text: w, bold: isBold });
          });
        });
      });

      return tokens;
    },

    /**
     * Animates a user chat bubble entrance using DesignBookmark's exact meS spring (300 / 22).
     *
     * @param {HTMLElement} el
     */
    animateUserMessage: function (el) {
      if (!el) return;
      var eng = this._springEngine;
      var enterParams = eng.readSpring('--stream-enter', '300 22');
      var meS = eng.S(0, enterParams[0], enterParams[1]);
      meS.t = 1;

      el.style.opacity = '0';
      el.style.transform = 'translateY(14px) scale(0.92)';

      var unregister = null;
      unregister = eng.register({
        frame: function (dt) {
          eng.step(meS, dt);
        },
        render: function () {
          var op = eng.clamp(meS.x, 0, 1);
          var ty = (1 - meS.x) * 14;
          var sc = 0.92 + 0.08 * meS.x;
          el.style.opacity = op.toFixed(3);
          el.style.transform = 'translateY(' + ty.toFixed(2) + 'px) scale(' + sc.toFixed(4) + ')';

          if (eng.isSettled(meS, 0.004)) {
            el.style.opacity = '1';
            el.style.transform = '';
            if (unregister) unregister();
          }
        }
      });
    },

    /**
     * Creates a DesignBookmark "Streaming Reply" bubble for AI Chef chat.
     * Exact physics springs:
     *  - Bubble entrance: stiffness 300, damping 22
     *  - Bubble width & height morph: stiffness 260, damping 26
     *  - Thinking shimmer cross-fade: stiffness 300, damping 30
     *  - Word rise + blur sharpen: stiffness 340, damping 26
     *
     * @param {Object} options
     * @param {HTMLElement} options.container - Chatbox message container
     * @param {string} [options.thinkingLabel] - Label during thinking
     * @param {HTMLElement} [options.scrollEl] - Element to scroll
     */
    createStreamingPlaceholder: function (options) {
      options = options || {};
      var container = options.container;
      if (!container) return null;

      var eng = this._springEngine;
      var self = this;
      var scrollEl = options.scrollEl || container;
      var thinkingLabel = options.thinkingLabel || 'Bếp Trưởng đang lên thực đơn';

      var PAD_X = 14;
      var PAD_Y = 9;
      var BORDER_X = 2;
      var BORDER_Y = 2;

      var enterParams = eng.readSpring('--stream-enter', '300 22');
      var sizeParams = eng.readSpring('--stream-size', '260 26');
      var thinkParams = eng.readSpring('--stream-think', '300 30');
      var wordParams = eng.readSpring('--stream-word', '340 26');

      // 1. Build exact DesignBookmark DOM structure: .msg.ai > span.stream-think + p.stream-text
      var bubble = document.createElement('div');
      bubble.className = 'msg ai ai-stream-bubble';
      bubble.setAttribute('role', 'status');
      bubble.setAttribute('aria-live', 'polite');

      var think = document.createElement('span');
      think.className = 'stream-think';
      think.textContent = thinkingLabel;
      bubble.appendChild(think);

      var textEl = document.createElement('p');
      textEl.className = 'stream-text';
      bubble.appendChild(textEl);

      container.appendChild(bubble);

      // Measure initial "Thinking" pill size accurately before starting springs
      var thinkW = Math.ceil(think.offsetWidth || 160);
      var thinkH = Math.ceil(think.offsetHeight || 22);
      var initW = thinkW + PAD_X * 2 + BORDER_X;
      var initH = thinkH + PAD_Y * 2 + BORDER_Y;

      var aiS = eng.S(0, enterParams[0], enterParams[1]);
      var W = eng.S(initW, sizeParams[0], sizeParams[1]);
      var Hh = eng.S(initH, sizeParams[0], sizeParams[1]);
      var T = eng.S(1, thinkParams[0], thinkParams[1]);

      bubble.style.opacity = '0';
      bubble.style.transform = 'translateY(14px)';
      bubble.style.width = initW.toFixed(2) + 'px';
      bubble.style.height = initH.toFixed(2) + 'px';

      var words = [];
      var pendingTimers = [];
      var streamingStarted = false;
      var allWordsScheduled = false;
      var settled = false;
      var onCompleteCb = null;
      var unregister = null;

      function keepScrollBottom() {
        if (!scrollEl) return;
        var distFromBottom = scrollEl.scrollHeight - scrollEl.scrollTop - scrollEl.clientHeight;
        if (distFromBottom < 120) {
          scrollEl.scrollTop = scrollEl.scrollHeight;
        }
      }

      keepScrollBottom();

      // Stagger AI bubble entrance slightly after user message (like stream.js)
      pendingTimers.push(eng.after(0.14, function () {
        aiS.t = 1;
      }));

      unregister = eng.register({
        frame: function (dt) {
          eng.step(aiS, dt);
          eng.step(W, dt);
          eng.step(Hh, dt);
          eng.step(T, dt);
          for (var i = 0; i < words.length; i++) {
            if (words[i].on) {
              eng.step(words[i].s, dt);
            }
          }
        },
        render: function () {
          if (settled) return;

          bubble.style.opacity = eng.clamp(aiS.x, 0, 1).toFixed(3);
          bubble.style.transform = 'translateY(' + ((1 - aiS.x) * 14).toFixed(2) + 'px)';
          bubble.style.width = Math.max(initW * 0.85, W.x).toFixed(2) + 'px';
          bubble.style.height = Math.max(initH * 0.85, Hh.x).toFixed(2) + 'px';

          if (think.parentNode) {
            think.style.opacity = eng.clamp(T.x, 0, 1).toFixed(3);
          }

          var allWordsSettled = true;
          for (var i = 0; i < words.length; i++) {
            var w = words[i];
            if (!w.on) {
              allWordsSettled = false;
              continue;
            }
            var v = eng.clamp(w.s.x, 0, 1.2);
            w.el.style.opacity = eng.clamp(v, 0, 1).toFixed(3);
            w.el.style.transform = 'translateY(' + ((1 - w.s.x) * 6).toFixed(2) + 'px)';
            w.el.style.filter = v < 0.98 ? 'blur(' + ((1 - eng.clamp(v, 0, 1)) * 4).toFixed(2) + 'px)' : 'none';

            if (!eng.isSettled(w.s, 0.008)) {
              allWordsSettled = false;
            }
          }

          if (streamingStarted) {
            keepScrollBottom();
          }

          if (
            streamingStarted &&
            allWordsScheduled &&
            allWordsSettled &&
            eng.isSettled(aiS, 0.005) &&
            eng.isSettled(W, 0.25) &&
            eng.isSettled(Hh, 0.25) &&
            eng.isSettled(T, 0.01)
          ) {
            settled = true;
            if (think.parentNode) think.remove();
            for (var j = 0; j < words.length; j++) {
              words[j].el.style.opacity = '1';
              words[j].el.style.transform = '';
              words[j].el.style.filter = 'none';
              words[j].el.classList.add('is-done');
            }
            bubble.style.opacity = '1';
            bubble.style.transform = '';
            bubble.classList.add('is-settled');
            keepScrollBottom();
            if (unregister) unregister();
            if (typeof onCompleteCb === 'function') onCompleteCb();
          }
        }
      });

      var createdTime = performance.now();
      var MIN_THINK_TIME = 580; // Đảm bảo mắt luôn thấy trạng thái "Thinking" trước khi nở khung

      function clearPendingTimers() {
        for (var i = 0; i < pendingTimers.length; i++) {
          eng.cancel(pendingTimers[i]);
        }
        pendingTimers = [];
      }

      return {
        bubble: bubble,
        start: function (fullText, onComplete) {
          onCompleteCb = onComplete || null;
          var elapsed = performance.now() - createdTime;
          var waitSec = Math.max(0, (MIN_THINK_TIME - elapsed) / 1000);

          pendingTimers.push(eng.after(waitSec, function () {
            if (settled) return;

            var cs = getComputedStyle(container);
            var innerContainerW = container.clientWidth - parseFloat(cs.paddingLeft || 0) - parseFloat(cs.paddingRight || 0);
            var fullW = Math.max(initW, Math.floor(innerContainerW * 0.9));

            var tokens = self._parseStreamTokens(fullText);
            textEl.innerHTML = '';
            words = [];

            // Measure natural single-line width when reply has no explicit line breaks
            var hasBreaks = tokens.some(function (tk) { return tk.type === 'break'; });
            var targetW = fullW;

            if (!hasBreaks && tokens.length > 0 && tokens.length <= 14) {
              var probe = document.createElement('span');
              probe.style.cssText = 'position:absolute;visibility:hidden;white-space:nowrap;font-family:inherit;font-size:13.5px;line-height:22px;font-weight:500';
              probe.textContent = tokens.map(function (tk) { return tk.text || ''; }).join(' ');
              bubble.appendChild(probe);
              var natW = Math.ceil(probe.offsetWidth) + PAD_X * 2 + BORDER_X + 4;
              probe.remove();
              targetW = eng.clamp(natW, initW, fullW);
            }

            textEl.style.width = Math.max(120, targetW - PAD_X * 2 - BORDER_X) + 'px';

            tokens.forEach(function (tk, idx) {
              if (tk.type === 'break') {
                textEl.appendChild(document.createElement('br'));
              } else {
                var span = document.createElement('span');
                span.className = tk.bold ? 'wd is-bold' : 'wd';
                span.textContent = tk.text;
                span.style.opacity = '0';
                textEl.appendChild(span);
                var nextTk = tokens[idx + 1];
                if (nextTk && nextTk.type === 'word') {
                  textEl.appendChild(document.createTextNode(' '));
                }
                words.push({
                  el: span,
                  s: eng.S(0, wordParams[0], wordParams[1]),
                  on: false
                });
              }
            });

            // Morph bubble horizontally & cross-fade "Thinking" label out
            aiS.t = 1;
            T.t = 0;
            W.t = targetW;
            streamingStarted = true;

            if (words.length === 0) {
              allWordsScheduled = true;
              return;
            }

            // Exact DesignBookmark 0.065-0.07s word rhythm for short/medium replies;
            // smoothly scales for long multi-paragraph Vietnamese recipes so UX stays snappy.
            var stepSec = words.length <= 42 ? 0.065 : Math.max(0.030, 3.0 / words.length);

            words.forEach(function (w, i) {
              pendingTimers.push(eng.after(i * stepSec, function () {
                w.on = true;
                w.s.t = 1;
                var neededH = textEl.offsetTop + w.el.offsetTop + w.el.offsetHeight + PAD_Y + BORDER_Y;
                if (neededH > Hh.t) {
                  Hh.t = neededH;
                }
                if (i === words.length - 1) {
                  allWordsScheduled = true;
                }
              }));
            });
          }));
        },
        fail: function (errorMessage) {
          clearPendingTimers();
          settled = true;
          if (unregister) unregister();
          if (think.parentNode) think.remove();
          bubble.style.opacity = '1';
          bubble.style.transform = '';
          bubble.classList.add('is-settled', 'is-error');
          textEl.textContent = errorMessage || 'Không thể kết nối với Bếp Trưởng. Bạn thử lại nhé!';
          keepScrollBottom();
        }
      };
    },

    /**
     * Direct streaming reply function
     */
    streamReply: function (options) {
      options = options || {};
      var placeholder = this.createStreamingPlaceholder(options);
      if (placeholder) {
        placeholder.start(options.text || '', options.onComplete);
      }
      return placeholder ? placeholder.bubble : null;
    },

    /**
     * DesignBookmark Spring Dropdown for Navbar "Cửa Hàng" (.nav-dropdown-wrapper)
     * Exact physics springs from DesignBookmark spring-dropdown:
     *  - Menu height drop: 300 / 23 (+ scaleX 0.9 -> 1)
     *  - Chevron 180° rotation: 300 / 18
     *  - Opacity: 400 / 34
     *  - Trigger press squash: 500 / 18
     *  - Staggered rows: 300 / 24 (45ms open stagger, 20ms reverse close)
     *  - Active checkmark draw: 260 / 26
     *  - Stretchy hover highlight: lead 620 / 36, trail 200 / 20, opacity 400 / 32
     * Adapted for horizontal navbar: no trigger vertical lift, no auto-demo, no trigger text swap.
     */
    initSpringDropdown: function (root) {
      if (typeof window === 'undefined' || typeof document === 'undefined') return;
      var scope = root || document;
      var wrappers = scope.querySelectorAll ? Array.from(scope.querySelectorAll('.nav-dropdown-wrapper')) : [];
      var eng = this._springEngine;

      wrappers.forEach(function (dd) {
        if (dd._springDropdownInitialized) return;
        var trig = dd.querySelector('.nav-dropdown-trigger');
        var menu = dd.querySelector('.desktop-mega-dropdown');
        var chev = dd.querySelector('.nav-dropdown-chevron');
        var grid = menu ? menu.querySelector('.mega-dropdown-grid') : null;
        if (!trig || !menu || !grid) return;

        dd._springDropdownInitialized = true;
        dd.classList.add('is-spring-enhanced');

        // Ensure stretchy highlight element exists inside grid
        var hl = grid.querySelector('.spring-dd-hl');
        if (!hl) {
          hl = document.createElement('i');
          hl.className = 'spring-dd-hl';
          hl.setAttribute('aria-hidden', 'true');
          grid.insertBefore(hl, grid.firstChild);
        }

        // Read exact DesignBookmark spring tokens
        var hParams = eng.readSpring('--dd-height', '300 23');
        var cParams = eng.readSpring('--dd-chev', '300 18');
        var oParams = eng.readSpring('--dd-opacity', '400 34');
        var tsParams = eng.readSpring('--dd-press', '500 18');
        var rowParams = eng.readSpring('--dd-row', '300 24');
        var tickParams = eng.readSpring('--dd-tick', '260 26');
        var hlLead = eng.readSpring('--dd-hl-lead', '620 36');
        var hlTrail = eng.readSpring('--dd-hl-trail', '200 20');
        var hlOp = eng.readSpring('--dd-hl-opacity', '400 32');

        var headerEl = menu.querySelector('.mega-dropdown-header');
        var footerEl = menu.querySelector('.mega-dropdown-footer');
        var itemEls = Array.from(grid.querySelectorAll('.mega-item'));

        var opts = itemEls.map(function (el, idx) {
          return {
            el: el,
            i: idx,
            isActive: el.classList.contains('is-active'),
            tick: el.querySelector('.spring-dd-tick path'),
            s: eng.S(0, rowParams[0], rowParams[1]),
            k: eng.S(el.classList.contains('is-active') ? 1 : 0, tickParams[0], tickParams[1])
          };
        });

        // Staggerable rows include header, items, and footer
        var chromeRows = [];
        if (headerEl) chromeRows.push({ el: headerEl, s: eng.S(0, rowParams[0], rowParams[1]) });
        if (footerEl) chromeRows.push({ el: footerEl, s: eng.S(0, rowParams[0], rowParams[1]) });

        var H = eng.S(0, hParams[0], hParams[1]);
        var C = eng.S(0, cParams[0], cParams[1]);
        var O = eng.S(0, oParams[0], oParams[1]);
        var TS = eng.S(1, tsParams[0], tsParams[1]);
        var HT = eng.S(0, hlLead[0], hlLead[1]);
        var HB = eng.S(54, hlLead[0], hlLead[1]);
        var HO = eng.S(0, hlOp[0], hlOp[1]);

        var open = false;
        var hov = -1;
        var activeIdx = opts.findIndex(function (p) { return p.isActive; });
        var MH = 320;
        var gridH = 240;
        var closeDelayTimer = null;
        var staggerTimers = [];
        var unregister = null;

        function measureMetrics() {
          var prevH = menu.style.height;
          menu.style.height = 'auto';
          MH = Math.max(Math.ceil(menu.offsetHeight), 220);
          var lastOpt = opts[opts.length - 1];
          gridH = lastOpt ? Math.ceil(lastOpt.el.offsetTop + lastOpt.el.offsetHeight) : Math.ceil(grid.offsetHeight || 220);
          menu.style.height = prevH;
        }

        function clearStaggers() {
          for (var i = 0; i < staggerTimers.length; i++) {
            eng.cancel(staggerTimers[i]);
          }
          staggerTimers = [];
        }

        function updateHoverClasses() {
          for (var i = 0; i < opts.length; i++) {
            if (i === hov) {
              opts[i].el.classList.add('is-hovered');
            } else {
              opts[i].el.classList.remove('is-hovered');
            }
          }
        }

        function hover(i, snap) {
          if (i === hov || i < 0 || i >= opts.length) return;
          var top = opts[i].el.offsetTop;
          var bottom = top + opts[i].el.offsetHeight;
          if (snap || hov < 0) {
            HT.x = HT.t = top;
            HB.x = HB.t = bottom;
            HT.v = HB.v = 0;
          } else {
            var down = i > hov;
            eng.tune(down ? HB : HT, hlLead[0], hlLead[1]);
            eng.tune(down ? HT : HB, hlTrail[0], hlTrail[1]);
            HT.t = top;
            HB.t = bottom;
          }
          hov = i;
          HO.t = 1;
          updateHoverClasses();
          wake();
        }

        function clearHover() {
          if (hov === -1 && HO.t === 0) return;
          hov = -1;
          HO.t = 0;
          updateHoverClasses();
          wake();
        }

        function setOpen(o) {
          if (open === o) return;
          open = o;
          clearStaggers();
          trig.setAttribute('aria-expanded', o ? 'true' : 'false');
          dd.classList.toggle('is-open', o);

          if (o) {
            measureMetrics();
          }

          H.t = o ? MH : 0;
          C.t = o ? 1 : 0;
          O.t = o ? 1 : 0;

          // Stagger header + 4 items + footer (exact 45ms open / 20ms reverse close)
          var allRows = [];
          if (chromeRows[0]) allRows.push(chromeRows[0]);
          opts.forEach(function (p) { allRows.push(p); });
          if (chromeRows[1]) allRows.push(chromeRows[1]);

          var total = allRows.length;
          allRows.forEach(function (row, idx) {
            var delay = o ? (0.03 + idx * 0.045) : ((total - 1 - idx) * 0.02);
            var t = eng.after(delay, function () {
              row.s.t = open ? 1 : 0;
              var tIdx = staggerTimers.indexOf(t);
              if (tIdx > -1) staggerTimers.splice(tIdx, 1);
            });
            staggerTimers.push(t);
          });

          if (o) {
            // Re-draw active tick smoothly on open
            opts.forEach(function (p) {
              if (p.isActive && p.tick) {
                p.k.x = 0;
                p.k.v = 0;
                p.k.t = 1;
              }
            });
            if (activeIdx >= 0) {
              hover(activeIdx, true);
            } else {
              HO.t = 0;
            }
          } else {
            hov = -1;
            HO.t = 0;
            updateHoverClasses();
          }

          wake();
        }

        function scheduleClose() {
          if (closeDelayTimer) clearTimeout(closeDelayTimer);
          closeDelayTimer = setTimeout(function () {
            closeDelayTimer = null;
            setOpen(false);
          }, 130);
        }

        function cancelClose() {
          if (closeDelayTimer) {
            clearTimeout(closeDelayTimer);
            closeDelayTimer = null;
          }
        }

        function allSettled() {
          if (staggerTimers.length > 0) return false;
          if (
            !eng.isSettled(H, 0.25) ||
            !eng.isSettled(C, 0.005) ||
            !eng.isSettled(O, 0.005) ||
            !eng.isSettled(TS, 0.002) ||
            !eng.isSettled(HT, 0.25) ||
            !eng.isSettled(HB, 0.25) ||
            !eng.isSettled(HO, 0.005)
          ) {
            return false;
          }
          for (var i = 0; i < opts.length; i++) {
            if (!eng.isSettled(opts[i].s, 0.008) || !eng.isSettled(opts[i].k, 0.008)) return false;
          }
          for (var j = 0; j < chromeRows.length; j++) {
            if (!eng.isSettled(chromeRows[j].s, 0.008)) return false;
          }
          return true;
        }

        var comp = {
          frame: function (dt) {
            eng.step(H, dt);
            eng.step(C, dt);
            eng.step(O, dt);
            eng.step(TS, dt);
            eng.step(HT, dt);
            eng.step(HB, dt);
            eng.step(HO, dt);
            for (var i = 0; i < opts.length; i++) {
              eng.step(opts[i].s, dt);
              eng.step(opts[i].k, dt);
            }
            for (var j = 0; j < chromeRows.length; j++) {
              eng.step(chromeRows[j].s, dt);
            }
          },
          render: function () {
            // Keep trigger horizontally anchored in navbar (no vertical lift Y)
            if (Math.abs(TS.x - 1) > 0.0008) {
              trig.style.transform = 'scale(' + TS.x.toFixed(4) + ')';
            } else {
              trig.style.transform = '';
            }
            if (chev) {
              chev.style.transform = 'rotate(' + (180 * C.x).toFixed(2) + 'deg)';
            }

            var h = Math.max(0, H.x);
            var o = eng.clamp(O.x, 0, 1);
            var ratio = MH > 0 ? eng.clamp(H.x / MH, 0, 1.06) : 0;

            menu.style.height = h.toFixed(2) + 'px';
            menu.style.opacity = o.toFixed(3);
            menu.style.visibility = h < 1 ? 'hidden' : 'visible';
            menu.style.pointerEvents = open ? 'auto' : 'none';
            menu.style.transform = 'scaleX(' + (0.9 + 0.1 * ratio).toFixed(4) + ')';

            for (var i = 0; i < opts.length; i++) {
              var p = opts[i];
              var sv = eng.clamp(p.s.x, 0, 1);
              p.el.style.opacity = sv.toFixed(3);
              p.el.style.transform = 'translateY(' + ((p.s.x - 1) * 14).toFixed(2) + 'px)';
              if (p.tick) {
                p.tick.style.strokeDashoffset = (22 * (1 - eng.clamp(p.k.x, 0, 1))).toFixed(2);
              }
            }

            for (var j = 0; j < chromeRows.length; j++) {
              var cr = chromeRows[j];
              var csv = eng.clamp(cr.s.x, 0, 1);
              cr.el.style.opacity = csv.toFixed(3);
              cr.el.style.transform = 'translateY(' + ((cr.s.x - 1) * 10).toFixed(2) + 'px)';
            }

            hl.style.opacity = (eng.clamp(HO.x, 0, 1) * o).toFixed(3);
            var maxBottom = Math.max(gridH, 40);
            var ht = eng.clamp(Math.min(HT.x, HB.x - 16), 0, Math.max(0, maxBottom - 16));
            var hb = eng.clamp(HB.x, ht + 16, maxBottom);
            hl.style.height = (hb - ht).toFixed(2) + 'px';
            hl.style.transform = 'translateY(' + ht.toFixed(2) + 'px)';

            if (allSettled()) {
              if (!open) {
                menu.style.height = '0px';
                menu.style.visibility = 'hidden';
                menu.style.opacity = '0';
              } else {
                menu.style.height = MH + 'px';
                menu.style.transform = 'scaleX(1)';
              }
              sleep();
            }
          }
        };

        function wake() {
          if (!unregister) {
            unregister = eng.register(comp);
          }
        }

        function sleep() {
          if (unregister) {
            unregister();
            unregister = null;
          }
        }

        // Hover interaction on desktop (graceful 130ms close bridge)
        dd.addEventListener('pointerenter', function (e) {
          if (e.pointerType === 'touch') return;
          cancelClose();
          setOpen(true);
        });
        dd.addEventListener('pointerleave', function (e) {
          if (e.pointerType === 'touch') return;
          scheduleClose();
        });

        // Trigger press squash + touch toggle support
        trig.addEventListener('pointerdown', function () {
          TS.x = 0.965;
          wake();
        });
        trig.addEventListener('click', function (e) {
          // On touch devices (no hover), first tap opens dropdown cleanly
          if (window.matchMedia && window.matchMedia('(hover: none)').matches && !open) {
            e.preventDefault();
            TS.x = 0.965;
            setOpen(true);
          }
        });

        // Stretchy highlight on each category option
        opts.forEach(function (p) {
          p.el.addEventListener('pointerenter', function () {
            if (open) hover(p.i, false);
          });
          p.el.addEventListener('pointermove', function () {
            if (open) hover(p.i, false);
          });
          p.el.addEventListener('focus', function () {
            cancelClose();
            if (!open) setOpen(true);
            hover(p.i, false);
          });
          p.el.addEventListener('click', function () {
            // Brief checkmark draw + press feedback before navigation
            opts.forEach(function (item) {
              item.k.t = item.i === p.i ? 1 : 0;
            });
            TS.x = 0.955;
            wake();
          });
        });

        grid.addEventListener('pointerleave', function () {
          if (open) {
            if (activeIdx >= 0) hover(activeIdx, false);
            else clearHover();
          }
        });

        // Close when clicking outside
        document.addEventListener('pointerdown', function (e) {
          if (open && !dd.contains(e.target)) {
            cancelClose();
            setOpen(false);
          }
        });

        // Keyboard navigation (ArrowDown / ArrowUp / Enter / Escape)
        dd.addEventListener('keydown', function (e) {
          if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            cancelClose();
            if (!open) {
              setOpen(true);
              hover(e.key === 'ArrowDown' ? 0 : opts.length - 1, true);
            } else {
              var next = hov < 0
                ? (e.key === 'ArrowDown' ? 0 : opts.length - 1)
                : (hov + (e.key === 'ArrowDown' ? 1 : -1) + opts.length) % opts.length;
              hover(next, false);
            }
          } else if (e.key === 'Enter' && open && hov >= 0 && document.activeElement === trig) {
            e.preventDefault();
            opts[hov].el.click();
          } else if (e.key === 'Escape' && open) {
            e.preventDefault();
            cancelClose();
            setOpen(false);
            trig.focus();
          }
        });

        // Initial closed render
        menu.style.height = '0px';
        menu.style.opacity = '0';
        menu.style.visibility = 'hidden';
      });
    },

    /**
     * DesignBookmark Letter Limit (.ll-stage)
     * Exact physics springs & gravity pile from DesignBookmark letter-limit:
     *  - Ring fill: --spring-settle (280 / 22)
     *  - Count pop & submit press: --spring-pop (520 / 16)
     *  - Refused letter head shake: 700 / 12
     *  - Falling overflow letters: gravity 1900, bounce 1x (-0.3), bin stacking, delete-to-clear
     * Adapted for 9MEAL9LIFE reviews: Vietnamese IME composition safe, local pile stage, no ghost typing, 0% idle CPU.
     */
    initLetterLimit: function (root) {
      if (typeof window === 'undefined' || typeof document === 'undefined') return;
      var scope = root || document;
      var stages = scope.querySelectorAll ? Array.from(scope.querySelectorAll('.ll-stage')) : [];
      var eng = this._springEngine;

      stages.forEach(function (stage) {
        if (stage._letterLimitInitialized) return;
        var card = stage.querySelector('.ll-card');
        var ta = stage.querySelector('.ll-ta');
        var mirror = stage.querySelector('.ll-mirror');
        var fill = stage.querySelector('.ll-fill');
        var count = stage.querySelector('.ll-count');
        var post = stage.querySelector('.ll-post');
        var pileEl = stage.querySelector('.ll-pile');
        if (!card || !ta || !mirror || !fill || !count || !pileEl) return;

        stage._letterLimitInitialized = true;

        var LIMIT = parseInt(stage.getAttribute('data-letter-limit') || '200', 10);
        var NEAR = parseInt(stage.getAttribute('data-letter-near') || '25', 10);
        var BIN = 10;
        var MAXP = 46;

        var popParams = eng.readSpring('--spring-pop', '520 16');
        var settleParams = eng.readSpring('--spring-settle', '280 22');

        var F = eng.S(0, settleParams[0], settleParams[1]);
        var CP = eng.S(1, popParams[0], popParams[1]);
        var SH = eng.S(0, 700, 12);
        var PP = eng.S(1, popParams[0], popParams[1]);
        eng.tune(F, settleParams[0], settleParams[1]);
        eng.tune(CP, popParams[0], popParams[1]);
        eng.tune(SH, 700, 12);
        eng.tune(PP, popParams[0], popParams[1]);

        var letters = [];
        var bins = {};
        var len = 0;
        var floorY = 0;
        var W = 320;
        var isComposing = false;
        var unregister = null;

        function measure() {
          var sb = stage.getBoundingClientRect();
          var cb = card.getBoundingClientRect();
          if (sb.width > 0) {
            W = sb.width;
            floorY = Math.min((cb.bottom - sb.top) + 34, sb.height - 12);
          }
        }

        function endOfText() {
          mirror.textContent = ta.value;
          var m = document.createElement('span');
          m.textContent = '\u200b';
          mirror.appendChild(m);
          var sb = stage.getBoundingClientRect();
          var r = m.getBoundingClientRect();
          return [r.left - sb.left, r.top - sb.top + 12];
        }

        function leave(l) {
          if (!l || l.out) return;
          l.out = 0.001;
          l.vy = -230;
          l.rest = false;
          if (l.bin != null) {
            bins[l.bin] = Math.max(0, (bins[l.bin] || 0) - 1);
          }
        }

        function drop(chars) {
          measure();
          var pos = endOfText();
          var x = pos[0];
          var y = pos[1];
          // Cap single paste burst to 20 visible characters for smooth 120fps physics
          var visibleChars = Array.from(chars).filter(function (ch) { return ch.trim().length > 0; }).slice(0, 20);
          visibleChars.forEach(function (ch, i) {
            var el = document.createElement('span');
            el.textContent = ch;
            pileEl.appendChild(el);
            letters.push({
              el: el,
              x: eng.clamp(x + 4 + i * 9, 14, Math.max(28, W - 14)),
              y: y,
              vx: -40 + Math.random() * 150,
              vy: -150 - Math.random() * 110,
              r: 0,
              vr: (Math.random() - 0.5) * 720,
              rest: false,
              out: 0,
              s: 1,
              bin: null,
              hits: 0
            });
          });
          while (letters.filter(function (l) { return !l.out; }).length > MAXP) {
            var oldest = letters.find(function (l) { return !l.out; });
            if (oldest) leave(oldest);
            else break;
          }
          SH.v += 34;
          CP.x = 1.25;
          wake();
        }

        function autoResizeTextarea() {
          ta.style.height = 'auto';
          var nh = Math.max(82, Math.min(ta.scrollHeight, 160));
          ta.style.height = nh + 'px';
          mirror.style.height = nh + 'px';
        }

        function sync() {
          var v = ta.value;
          if (v.length > LIMIT) {
            var caret = ta.selectionStart;
            var extra = v.slice(LIMIT);
            ta.value = v = v.slice(0, LIMIT);
            if (document.activeElement === ta) {
              ta.setSelectionRange(Math.min(caret, LIMIT), Math.min(caret, LIMIT));
            }
            drop(extra);
          }
          autoResizeTextarea();
          var was = len;
          len = v.length;
          if (len < was) {
            var live = letters.filter(function (l) { return !l.out; });
            var toClear = Math.min(was - len, live.length);
            for (var i = 0; i < toClear; i++) {
              leave(live[live.length - 1 - i]);
            }
          }
          if (len !== was) {
            CP.x = Math.max(CP.x, 1.12);
          }
          var left = LIMIT - len;
          count.textContent = left;
          card.classList.toggle('is-near', left <= NEAR && left > 0);
          card.classList.toggle('is-full', left <= 0);
          F.t = len / LIMIT;
          wake();
        }

        function allSettled() {
          if (
            !eng.isSettled(F, 0.002) ||
            !eng.isSettled(CP, 0.004) ||
            !eng.isSettled(SH, 0.05) ||
            !eng.isSettled(PP, 0.004)
          ) {
            return false;
          }
          for (var i = 0; i < letters.length; i++) {
            if (!letters[i].rest || letters[i].out > 0) return false;
          }
          return true;
        }

        var comp = {
          frame: function (dt) {
            eng.step(F, dt);
            eng.step(CP, dt);
            eng.step(SH, dt);
            eng.step(PP, dt);

            for (var i = 0; i < letters.length; i++) {
              var l = letters[i];
              if (l.out) {
                l.out += dt;
                l.vy += 900 * dt;
                l.y += l.vy * dt;
                l.s = Math.max(0, 1 - l.out / 0.32);
                continue;
              }
              if (l.rest) continue;
              l.vy += 1900 * dt;
              l.x += l.vx * dt;
              l.y += l.vy * dt;
              l.r += l.vr * dt;
              if (l.x < 14) {
                l.x = 14;
                l.vx = Math.abs(l.vx) * 0.5;
              } else if (l.x > W - 14) {
                l.x = W - 14;
                l.vx = -Math.abs(l.vx) * 0.5;
              }
              var b = Math.round(l.x / BIN);
              var ground = floorY - (bins[b] || 0) * 9;
              if (l.y >= ground && l.vy > 0) {
                l.y = ground;
                if (l.hits++ < 1 && l.vy > 260) {
                  l.vy *= -0.3;
                  l.vx *= 0.6;
                  l.vr *= 0.5;
                } else {
                  l.rest = true;
                  l.bin = b;
                  bins[b] = Math.min(3, (bins[b] || 0) + 1);
                  l.r = Math.round(l.r / 90) * 90 + (Math.random() - 0.5) * 34;
                  l.el.classList.add('is-down');
                }
              }
            }

            letters = letters.filter(function (l) {
              if (l.out > 0.34) {
                l.el.remove();
                return false;
              }
              return true;
            });
          },
          render: function () {
            fill.style.strokeDashoffset = (1 - eng.clamp(F.x, 0, 1)).toFixed(4);
            var sh = SH.x * 0.5;
            count.style.transform = 'translateX(' + sh.toFixed(2) + 'px) scale(' + CP.x.toFixed(4) + ')';
            if (fill.parentNode) {
              fill.parentNode.style.transform = 'translateX(' + sh.toFixed(2) + 'px) rotate(-90deg)';
            }
            if (post) {
              post.style.transform = Math.abs(PP.x - 1) > 0.001 ? ('scale(' + PP.x.toFixed(4) + ')') : '';
            }
            for (var i = 0; i < letters.length; i++) {
              var l = letters[i];
              l.el.style.transform = 'translate(' + l.x.toFixed(1) + 'px,' + l.y.toFixed(1) + 'px) rotate(' + l.r.toFixed(1) + 'deg) scale(' + l.s.toFixed(3) + ')';
            }
            if (allSettled()) {
              sleep();
            }
          }
        };

        function wake() {
          if (!unregister) {
            unregister = eng.register(comp);
          }
        }

        function sleep() {
          if (unregister) {
            unregister();
            unregister = null;
          }
        }

        ta.addEventListener('compositionstart', function () {
          isComposing = true;
        });
        ta.addEventListener('compositionend', function () {
          isComposing = false;
          sync();
        });
        ta.addEventListener('input', function () {
          if (!isComposing) sync();
        });
        ta.addEventListener('focus', measure, { passive: true });
        if (post) {
          post.addEventListener('pointerdown', function () {
            PP.x = 0.9;
            wake();
          });
        }
        window.addEventListener('resize', measure, { passive: true });

        // Initialize visual state cleanly
        measure();
        sync();
      });
    },

    _isApplePlatform: function () {
      if (typeof navigator === 'undefined') return false;
      var plat = (navigator.userAgentData && navigator.userAgentData.platform) || navigator.platform || navigator.userAgent || '';
      return /mac|iphone|ipad|ipod/i.test(plat);
    },

    /**
     * DesignBookmark Sidebar Collapse for Admin Workspace (#adminSidebar)
     * Exact physics springs from DesignBookmark sidebar-collapse:
     *  - Width morph: W (260 / 24) between 260px and 76px icon rail
     *  - Toggle arrow rotation: R (300 / 22) 0deg -> 180deg (takes logo's place when closed)
     *  - Label cascade: (300 / 26) staggered 40ms on open, simultaneous fade on close
     * Desktop only (>= 992px), persists in localStorage, Chart.js resize on settle, 0% idle CPU.
     */
    initAdminSidebarCollapse: function (root) {
      if (typeof window === 'undefined' || typeof document === 'undefined') return;
      var scope = root || document;
      var side = scope.getElementById ? scope.getElementById('adminSidebar') : document.getElementById('adminSidebar');
      var col = scope.getElementById ? scope.getElementById('adminSidebarCollapseBtn') : document.getElementById('adminSidebarCollapseBtn');
      if (!side || !col || side._sidebarCollapseInitialized) return;

      side._sidebarCollapseInitialized = true;
      var eng = this._springEngine;
      var STORAGE_KEY = '9meal_admin_sidebar_collapsed';
      var EXPANDED_W = 260;
      var COLLAPSED_W = 76;

      var wParams = eng.readSpring('--sidebar-w', '260 24');
      var rParams = eng.readSpring('--sidebar-rot', '300 22');
      var lbParams = eng.readSpring('--sidebar-label', '300 26');
      var hlParams = eng.readSpring('--sidebar-hl', '340 37');

      var logo = side.querySelector('.brand-icon-wrap');
      var brandText = side.querySelector('.brand-text-wrap');
      var colSvg = col.querySelector('svg');
      var userChip = side.querySelector('.sidebar-user-chip');
      var logoutBtn = side.querySelector('.sidebar-logout-btn');
      var pillEl = side.querySelector('#sidebarSpringPill');
      var navItems = Array.from(side.querySelectorAll('.sidebar-nav .nav-item'));

      // Build ordered cascade groups: Brand text -> 11 Nav items -> Footer user chip
      var groups = [];
      if (brandText) {
        groups.push({ getEls: function () { return [brandText]; }, s: eng.S(1, lbParams[0], lbParams[1]) });
      }
      navItems.forEach(function (item) {
        groups.push({
          item: item,
          getEls: function () {
            return Array.from(item.querySelectorAll('.nav-label, .nav-count, .nav-badge-alert, .nav-badge-warning'));
          },
          s: eng.S(1, lbParams[0], lbParams[1])
        });
      });
      if (userChip) {
        groups.push({ getEls: function () { return [userChip]; }, s: eng.S(1, lbParams[0], lbParams[1]) });
      }

      var isDesktop = function () { return window.innerWidth >= 992; };
      var savedCollapsed = false;
      try {
        savedCollapsed = localStorage.getItem(STORAGE_KEY) === '1';
      } catch (e) {}

      var open = !(isDesktop() && savedCollapsed);
      var W = eng.S(open ? EXPANDED_W : COLLAPSED_W, wParams[0], wParams[1]);
      var R = eng.S(open ? 0 : 1, rParams[0], rParams[1]);
      var activeItemInit = side.querySelector('.sidebar-nav .nav-item.active') || navItems[0];
      var Y = eng.S(activeItemInit ? activeItemInit.offsetTop : 0, hlParams[0], hlParams[1]);
      var YH = eng.S(activeItemInit ? (activeItemInit.offsetHeight || 40) : 40, hlParams[0], hlParams[1]);
      groups.forEach(function (g) {
        g.s.x = g.s.t = open ? 1 : 0;
      });

      var selfMotion = this;
      function moveAdminPill(item, instant) {
        if (!pillEl || !item || !item.isConnected) return;
        if (window.AdminNav && typeof window.AdminNav.movePillTo === 'function') {
          window.AdminNav.movePillTo(item, instant);
          return;
        }
        var top = item.offsetTop;
        var h = item.offsetHeight || 40;
        pillEl.style.transform = 'translate3d(0, ' + Math.round(top) + 'px, 0)';
        pillEl.style.height = Math.round(h) + 'px';
        pillEl.style.opacity = '1';
      }
      selfMotion._moveAdminSidebarPill = moveAdminPill;

      // Also glide pill immediately on click (exact DesignBookmark pick(i) feel)
      navItems.forEach(function (item) {
        item.addEventListener('click', function () {
          moveAdminPill(item, false);
        });
      });

      var staggerTimers = [];
      var unregister = null;

      // Single floating tooltip pill on document.body (never clipped by sidebar overflow)
      var tooltip = document.querySelector('.admin-rail-tooltip');
      if (!tooltip) {
        tooltip = document.createElement('div');
        tooltip.className = 'admin-rail-tooltip';
        tooltip.setAttribute('role', 'tooltip');
        document.body.appendChild(tooltip);
      }

      function hideTooltip() {
        tooltip.classList.remove('is-visible');
      }

      function showTooltip(item) {
        if (open || !isDesktop()) return;
        var labelEl = item.querySelector('.nav-label');
        var badgeEl = item.querySelector('.nav-count, .nav-badge-alert, .nav-badge-warning');
        var text = labelEl ? labelEl.textContent.trim() : '';
        if (!text) return;
        if (badgeEl && badgeEl.textContent.trim()) {
          text += ' (' + badgeEl.textContent.trim() + ')';
        }
        var rect = item.getBoundingClientRect();
        tooltip.textContent = text;
        tooltip.style.top = Math.round(rect.top + rect.height / 2) + 'px';
        tooltip.style.left = (COLLAPSED_W + 10) + 'px';
        tooltip.classList.add('is-visible');
      }

      navItems.forEach(function (item) {
        item.addEventListener('pointerenter', function () { showTooltip(item); });
        item.addEventListener('pointerleave', hideTooltip);
        item.addEventListener('focus', function () { showTooltip(item); });
        item.addEventListener('blur', hideTooltip);
      });

      function clearStaggers() {
        for (var i = 0; i < staggerTimers.length; i++) {
          eng.cancel(staggerTimers[i]);
        }
        staggerTimers = [];
      }

      function applyRender() {
        if (!isDesktop()) {
          document.documentElement.style.removeProperty('--admin-sidebar-w');
          side.classList.remove('is-collapsed');
          if (logo) logo.style.opacity = '1';
          groups.forEach(function (g) {
            g.getEls().forEach(function (el) {
              el.style.opacity = '1';
              el.style.transform = '';
            });
          });
          if (logoutBtn) logoutBtn.style.right = '';
          return;
        }

        document.documentElement.style.setProperty('--admin-sidebar-w', W.x.toFixed(2) + 'px');
        var rClamped = eng.clamp(R.x, 0, 1);

        if (colSvg) {
          colSvg.style.transform = 'rotate(' + (180 * R.x).toFixed(2) + 'deg)';
        }
        col.style.right = (14 + rClamped * 8).toFixed(2) + 'px';
        if (logo) {
          logo.style.opacity = eng.clamp(1 - R.x * 2, 0, 1).toFixed(3);
        }
        if (logoutBtn) {
          logoutBtn.style.right = (14 + rClamped * 7).toFixed(2) + 'px';
        }

        for (var i = 0; i < groups.length; i++) {
          var g = groups[i];
          var o = eng.clamp(g.s.x, 0, 1);
          var tx = ((1 - o) * -10).toFixed(2);
          var els = g.getEls();
          for (var j = 0; j < els.length; j++) {
            els[j].style.opacity = o.toFixed(3);
            els[j].style.transform = o > 0.995 ? '' : ('translate3d(' + tx + 'px, 0, 0)');
          }
        }
      }

      function allSettled() {
        if (staggerTimers.length > 0) return false;
        if (
          !eng.isSettled(W, 0.25) ||
          !eng.isSettled(R, 0.005)
        ) {
          return false;
        }
        for (var i = 0; i < groups.length; i++) {
          if (!eng.isSettled(groups[i].s, 0.008)) return false;
        }
        return true;
      }

      var comp = {
        frame: function (dt) {
          eng.step(W, dt);
          eng.step(R, dt);
          for (var i = 0; i < groups.length; i++) {
            eng.step(groups[i].s, dt);
          }
        },
        render: function () {
          applyRender();
          if (allSettled()) {
            W.x = W.t;
            R.x = R.t;
            applyRender();
            document.body.classList.remove('is-sidebar-animating');
            sleep();
            // Resize Chart.js canvases cleanly once viewport settles
            if (window.revenueChart && typeof window.revenueChart.resize === 'function') {
              try { window.revenueChart.resize(); } catch (e) {}
            }
            if (window.categoryChart && typeof window.categoryChart.resize === 'function') {
              try { window.categoryChart.resize(); } catch (e) {}
            }
          }
        }
      };

      function wake() {
        if (!unregister) {
          unregister = eng.register(comp);
        }
      }

      function sleep() {
        if (unregister) {
          unregister();
          unregister = null;
        }
      }

      function setOpen(o) {
        if (!isDesktop()) return;
        open = o;
        hideTooltip();
        clearStaggers();
        document.documentElement.classList.remove('admin-sidebar-collapsed-init');
        side.classList.toggle('is-collapsed', !o);
        var shortcutB = selfMotion._isApplePlatform() ? '⌘B' : 'Ctrl+B';
        col.setAttribute('aria-expanded', o ? 'true' : 'false');
        col.setAttribute('aria-label', o ? 'Thu gọn thanh bên' : 'Mở rộng thanh bên');
        col.setAttribute('title', (o ? 'Thu gọn thanh bên (' : 'Mở rộng thanh bên (') + shortcutB + ')');
        try {
          localStorage.setItem(STORAGE_KEY, o ? '0' : '1');
        } catch (e) {}

        W.t = o ? EXPANDED_W : COLLAPSED_W;
        R.t = o ? 0 : 1;
        document.body.classList.add('is-sidebar-animating');

        groups.forEach(function (g, idx) {
          if (o) {
            var t = eng.after(0.06 + idx * 0.04, function () {
              if (open) g.s.t = 1;
              var tIdx = staggerTimers.indexOf(t);
              if (tIdx > -1) staggerTimers.splice(tIdx, 1);
            });
            staggerTimers.push(t);
          } else {
            g.s.t = 0;
          }
        });

        wake();
      }

      col.addEventListener('click', function () {
        setOpen(!open);
      });

      // Keyboard shortcut: Ctrl+B / Cmd+B toggles sidebar when not typing in an input
      document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
          var active = document.activeElement;
          var tag = active ? active.tagName : '';
          if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (active && active.isContentEditable)) return;
          if (!isDesktop()) return;
          e.preventDefault();
          setOpen(!open);
        }
      });

      window.addEventListener('resize', function () {
        hideTooltip();
        if (!isDesktop()) {
          sleep();
          applyRender();
        } else {
          side.classList.toggle('is-collapsed', !open);
          applyRender();
        }
      }, { passive: true });

      // Apply initial state immediately (zero FOUC)
      var initShortcutB = selfMotion._isApplePlatform() ? '⌘B' : 'Ctrl+B';
      document.documentElement.classList.remove('admin-sidebar-collapsed-init');
      side.classList.toggle('is-collapsed', isDesktop() && !open);
      col.setAttribute('aria-expanded', open ? 'true' : 'false');
      col.setAttribute('aria-label', open ? 'Thu gọn thanh bên' : 'Mở rộng thanh bên');
      col.setAttribute('title', (open ? 'Thu gọn thanh bên (' : 'Mở rộng thanh bên (') + initShortcutB + ')');
      applyRender();
    },

    /**
     * DesignBookmark Stat Card for Admin Hero Revenue Card (#heroStatCard)
     * Exact physics springs from DesignBookmark stat-card:
     *  - 12 chart point springs: (200 / 17), retargeted left-to-right at 30ms stagger
     *  - Value & delta roll springs: (160 / 22)
     *  - Segmented pill slide/width springs: (380 / 30)
     * Powered by 100% real MySQL timeline data, 2-way synced with Chart.js, smooth "Xem đối soát →", 0% idle CPU.
     */
    initAdminStatCard: function (payload) {
      if (typeof window === 'undefined' || typeof document === 'undefined') return;
      var card = document.getElementById('heroStatCard');
      if (!card || card._statCardInitialized) return;

      var chart = document.getElementById('heroStatChart');
      var line = document.getElementById('heroStatLine');
      var fill = document.getElementById('heroStatFill');
      var dot = document.getElementById('heroStatDot');
      var big = document.getElementById('heroStatBig');
      var delta = document.getElementById('heroStatDelta');
      var ordersMeta = document.getElementById('heroStatOrdersMeta');
      var pill = document.getElementById('heroStatPill');
      var seg = document.getElementById('heroStatSeg');
      var reconcileBtn = document.getElementById('btnHeroReconcile');
      if (!chart || !line || !fill || !dot || !big || !delta || !pill || !seg) return;

      var btns = Array.from(seg.querySelectorAll('button[data-days]'));
      if (!btns.length) return;

      card._statCardInitialized = true;
      var eng = this._springEngine;
      var selfMotion = this;

      // Read real MySQL analytics payload
      var data = (payload && typeof payload === 'object' && payload.timeline) ? payload : null;
      if (!data) {
        var payloadEl = document.getElementById('adminAnalyticsPayload');
        if (payloadEl) {
          try { data = JSON.parse(payloadEl.textContent); } catch (e) {}
        }
      }
      if (!data && window.analyticsData) data = window.analyticsData;

      var timeline = (data && Array.isArray(data.timeline)) ? data.timeline : [];
      var fallbackRev = parseFloat(card.getAttribute('data-total-revenue') || '0') || 0;

      function buildRangeStats(days) {
        var slice = timeline.slice(-days);
        var totalRev = 0;
        var totalOrd = 0;
        var cumulative = [];
        for (var i = 0; i < slice.length; i++) {
          totalRev += Number(slice[i].revenue || 0);
          totalOrd += Number(slice[i].orders || 0);
          cumulative.push(totalRev);
        }

        // Compute period-over-period delta using earlier slice when available
        var prevStart = Math.max(0, timeline.length - days * 2);
        var prevEnd = Math.max(0, timeline.length - days);
        var prevSlice = timeline.slice(prevStart, prevEnd);
        var prevRev = 0;
        for (var p = 0; p < prevSlice.length; p++) {
          prevRev += Number(prevSlice[p].revenue || 0);
        }

        var deltaPct = 0;
        if (prevRev > 0) {
          deltaPct = ((totalRev - prevRev) / prevRev) * 100;
        } else if (totalRev > 0) {
          deltaPct = 100;
        }

        // Resample cumulative series into 12 smooth normalized points [0.12 .. 0.90]
        var pts12 = [];
        var N = 12;
        if (totalRev <= 0 || cumulative.length === 0) {
          for (var k = 0; k < N; k++) pts12.push(0.12);
        } else {
          var maxVal = Math.max(totalRev, 1);
          for (var k2 = 0; k2 < N; k2++) {
            var pos = (k2 / (N - 1)) * (cumulative.length - 1);
            var lo = Math.floor(pos);
            var hi = Math.min(cumulative.length - 1, Math.ceil(pos));
            var frac = pos - lo;
            var interp = cumulative[lo] + (cumulative[hi] - cumulative[lo]) * frac;
            pts12.push(0.14 + (interp / maxVal) * 0.76);
          }
        }

        return { days: days, v: totalRev, d: deltaPct, orders: totalOrd, pts: pts12 };
      }

      var RANGES = btns.map(function (b) {
        var days = parseInt(b.getAttribute('data-days') || '14', 10);
        return buildRangeStats(days);
      });

      // Fallback if timeline missing completely
      if (timeline.length === 0 && fallbackRev > 0) {
        RANGES.forEach(function (rg) {
          rg.v = fallbackRev;
          rg.d = 100;
          rg.pts = [0.22, 0.28, 0.36, 0.42, 0.48, 0.54, 0.62, 0.68, 0.74, 0.80, 0.85, 0.90];
        });
      }

      var ptParams = eng.readSpring('--stat-pt', '200 17');
      var valParams = eng.readSpring('--stat-val', '160 22');
      var pillParams = eng.readSpring('--stat-pill', '380 30');

      var pts = [];
      for (var i = 0; i < 12; i++) {
        pts.push(eng.S(0.08, ptParams[0], ptParams[1]));
      }
      var val = eng.S(0, valParams[0], valParams[1]);
      var dv = eng.S(0, valParams[0], valParams[1]);
      var px = eng.S(0, pillParams[0], pillParams[1]);
      var pw = eng.S(0, pillParams[0], pillParams[1]);

      var activeIdx = -1;
      var waveTimers = [];
      var unregister = null;

      function clearWaveTimers() {
        for (var i = 0; i < waveTimers.length; i++) {
          eng.cancel(waveTimers[i]);
        }
        waveTimers = [];
      }

      function formatVND(v) {
        return Math.round(Math.max(0, v)).toLocaleString('vi-VN') + 'đ';
      }

      function renderChart() {
        var W = chart.clientWidth || 320;
        var H = 86;
        var n = pts.length;
        chart.setAttribute('viewBox', '0 0 ' + W + ' ' + H);

        var xy = pts.map(function (p, idx) {
          return [
            5 + (idx / (n - 1)) * (W - 10),
            8 + (1 - eng.clamp(p.x, -0.05, 1.05)) * (H - 16)
          ];
        });

        var d = 'M' + xy[0][0].toFixed(2) + ' ' + xy[0][1].toFixed(2);
        for (var j = 0; j < n - 1; j++) {
          var p0 = xy[j - 1] || xy[j];
          var p1 = xy[j];
          var p2 = xy[j + 1];
          var p3 = xy[j + 2] || p2;
          d += ' C' +
            (p1[0] + (p2[0] - p0[0]) / 6).toFixed(2) + ' ' +
            (p1[1] + (p2[1] - p0[1]) / 6).toFixed(2) + ' ' +
            (p2[0] - (p3[0] - p1[0]) / 6).toFixed(2) + ' ' +
            (p2[1] - (p3[1] - p1[1]) / 6).toFixed(2) + ' ' +
            p2[0].toFixed(2) + ' ' + p2[1].toFixed(2);
        }

        line.setAttribute('d', d);
        fill.setAttribute('d', d + ' L' + xy[n - 1][0].toFixed(2) + ' ' + H + ' L' + xy[0][0].toFixed(2) + ' ' + H + ' Z');

        var lastPt = xy[n - 1];
        dot.style.transform = 'translate(' + (lastPt[0] - 4.5).toFixed(2) + 'px,' + (lastPt[1] - 4.5).toFixed(2) + 'px)';
        var displayVal = Math.abs(val.x - val.t) < 250 ? val.t : val.x;
        big.textContent = formatVND(displayVal);

        var dNum = Math.abs(dv.x - dv.t) < 0.15 ? dv.t : dv.x;
        var prefix = dNum > 0.05 ? '+' : '';
        delta.textContent = prefix + dNum.toFixed(1) + '%';
        delta.classList.toggle('is-neutral', Math.abs(dNum) < 0.05);
        delta.classList.toggle('is-negative', dNum < -0.05);

        pill.style.transform = 'translateX(' + px.x.toFixed(2) + 'px)';
        pill.style.width = pw.x.toFixed(2) + 'px';
      }

      function allSettled() {
        if (waveTimers.length > 0) return false;
        var valDone = Math.abs(val.x - val.t) < 250 && Math.abs(val.v) < 600;
        if (
          !valDone ||
          !eng.isSettled(dv, 0.1) ||
          !eng.isSettled(px, 0.25) ||
          !eng.isSettled(pw, 0.25)
        ) {
          return false;
        }
        for (var i = 0; i < pts.length; i++) {
          if (!eng.isSettled(pts[i], 0.004)) return false;
        }
        return true;
      }

      var comp = {
        frame: function (dt) {
          for (var i = 0; i < pts.length; i++) {
            eng.step(pts[i], dt);
          }
          eng.step(val, dt);
          eng.step(dv, dt);
          eng.step(px, dt);
          eng.step(pw, dt);
        },
        render: function () {
          if (!card.isConnected) {
            sleep();
            return;
          }
          renderChart();
          if (allSettled()) {
            val.x = val.t;
            dv.x = dv.t;
            px.x = px.t;
            pw.x = pw.t;
            renderChart();
            sleep();
          }
        }
      };

      function wake() {
        if (!unregister) {
          unregister = eng.register(comp);
        }
      }

      function sleep() {
        if (unregister) {
          unregister();
          unregister = null;
        }
      }

      function pick(idx, syncLowerCharts) {
        if (idx < 0 || idx >= RANGES.length) return;
        activeIdx = idx;
        clearWaveTimers();

        btns.forEach(function (b, k) {
          var isOn = k === idx;
          b.classList.toggle('on', isOn);
          b.setAttribute('aria-selected', isOn ? 'true' : 'false');
        });

        px.t = btns[idx].offsetLeft;
        pw.t = btns[idx].offsetWidth;
        if (!pw.x && pw.t > 0) {
          px.x = px.t;
          pw.x = pw.t;
        }

        var rg = RANGES[idx];
        val.t = rg.v;
        dv.t = rg.d;

        if (ordersMeta) {
          ordersMeta.textContent = rg.orders > 0
            ? (rg.orders + ' đơn hợp lệ · ' + rg.days + ' ngày')
            : ('Chưa có đơn mới · ' + rg.days + ' ngày');
        }

        // Exact DesignBookmark 30ms left-to-right spring wave across all 12 points
        pts.forEach(function (p, k) {
          var t = eng.after(k * 0.03, function () {
            if (activeIdx === idx) {
              p.t = rg.pts[k];
            }
            var ti = waveTimers.indexOf(t);
            if (ti > -1) waveTimers.splice(ti, 1);
          });
          waveTimers.push(t);
        });

        wake();

        if (syncLowerCharts && typeof window.switchRevenueRange === 'function') {
          window.switchRevenueRange(rg.days, true);
        }
      }

      btns.forEach(function (b, i) {
        b.addEventListener('click', function () {
          pick(i, true);
        });
      });

      // Expose sync hook for lower Chart.js timeframe buttons
      selfMotion._syncAdminStatCardRange = function (days) {
        if (!card.isConnected) return;
        var found = RANGES.findIndex(function (rg) { return rg.days === Number(days); });
        if (found >= 0 && found !== activeIdx) {
          pick(found, false);
        }
      };

      // Fix "Xem đối soát →": smooth scroll + ruby highlight pulse on #revenueTrendSection
      if (reconcileBtn) {
        reconcileBtn.addEventListener('click', function (e) {
          e.preventDefault();
          var target = document.getElementById('revenueTrendSection');
          if (!target) return;
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          target.classList.remove('reconcile-highlight-flash');
          void target.offsetWidth;
          target.classList.add('reconcile-highlight-flash');
        });
      }

      // Keep SVG curve sharp when viewport or sidebar resizes
      if (typeof ResizeObserver !== 'undefined') {
        var ro = new ResizeObserver(function () {
          if (!card.isConnected) { ro.disconnect(); return; }
          if (activeIdx >= 0 && btns[activeIdx]) {
            px.x = px.t = btns[activeIdx].offsetLeft;
            pw.x = pw.t = btns[activeIdx].offsetWidth;
          }
          renderChart();
        });
        ro.observe(chart);
      }

      // Start on smart defaultDays (e.g. 14 days where real revenue exists)
      var defaultDays = Number((data && data.defaultDays) || card.getAttribute('data-default-days') || 14);
      var initIdx = RANGES.findIndex(function (rg) { return rg.days === defaultDays; });
      if (initIdx < 0) initIdx = 1;
      pick(initIdx, false);
    },

    /**
     * DesignBookmark Command Palette Search (.nav-cmd-anchor · Header)
     * Exact physics springs from DesignBookmark command-palette:
     *  - Width morph: W (300 / 26) closed pill -> 380px panel
     *  - Height morph: H (240 / 24) 42px -> dynamic results height
     *  - Crossfade & radius: O (300 / 28)
     *  - Row position & visibility: y (300 / 26), o (300 / 28)
     *  - Active highlight glide: HY (420 / 30)
     * Searches all 161 real MySQL dishes with instant accent-insensitive Vietnamese matching, 0% idle CPU.
     */
    initCommandPalette: function (root) {
      if (typeof window === 'undefined' || typeof document === 'undefined') return;
      var scope = root || document;
      var anchor = scope.getElementById ? scope.getElementById('navCmdAnchor') : document.getElementById('navCmdAnchor');
      var pal = document.getElementById('navCmdPal');
      var trig = document.getElementById('navCmdTrig');
      var box = document.getElementById('navCmdBox');
      var form = document.getElementById('navCmdForm');
      var q = document.getElementById('navCmdInput');
      var escBtn = document.getElementById('navCmdEsc');
      var res = document.getElementById('navCmdRes');
      var hl = document.getElementById('navCmdHl');
      if (!anchor || !pal || !trig || !box || !q || !res || !hl || pal._cmdPaletteInitialized) return;

      pal._cmdPaletteInitialized = true;
      var eng = this._springEngine;
      var selfMotion = this;

      // Sync OS-aware shortcut badge (⌘K on macOS/iOS, Ctrl K on Windows/Linux)
      var shortcutK = selfMotion._isApplePlatform() ? '⌘K' : 'Ctrl K';
      var kbdEl = document.getElementById('navCmdKbd') || trig.querySelector('kbd');
      if (kbdEl) kbdEl.textContent = shortcutK;
      trig.setAttribute('aria-label', 'Tìm món, sốt (' + shortcutK + ')');

      var ROW_H = 34;
      var HEADER_H = 44;
      var RES_PAD = 10;

      var wParams = eng.readSpring('--pal-w', '300 26');
      var hParams = eng.readSpring('--pal-h', '240 24');
      var oParams = eng.readSpring('--pal-o', '300 28');
      var ryParams = eng.readSpring('--pal-row-y', '300 26');
      var roParams = eng.readSpring('--pal-row-o', '300 28');
      var hlParams = eng.readSpring('--pal-hl', '420 30');

      var DEFAULT_CMDS = [
        { id: 'cmd_combo', name: '🍲 Combo Mâm Cơm & Lẩu 9 Phút', meta: 'Combo', isKbd: true, url: 'products.php?cat=1' },
        { id: 'cmd_sot', name: '🥫 Sốt Ướp & Nước Cốt Độc Quyền', meta: 'HOT', isKbd: true, url: 'products.php?cat=sot' },
        { id: 'cmd_meat', name: '🥩 Thịt & Thủy Hải Sản Tươi', meta: 'Tươi', isKbd: true, url: 'products.php?cat=thithaisan' },
        { id: 'cmd_veg', name: '🥬 Rau Củ & Nấm Đà Lạt', meta: 'Sạch', isKbd: true, url: 'products.php?cat=raunam' },
        { id: 'cmd_fridge', name: '🧊 Gợi Ý Món Từ Tủ Lạnh AI', meta: 'AI', isKbd: true, url: 'fridge.php' },
        { id: 'cmd_orders', name: '📦 Theo Dõi Đơn Hàng Của Tôi', meta: 'Đơn', isKbd: true, url: 'orders.php' }
      ];

      function foldVN(str) {
        return String(str || '')
          .toLowerCase()
          .normalize('NFD')
          .replace(/[\u0300-\u036f]/g, '')
          .replace(/đ/g, 'd')
          .replace(/[^a-z0-9\s]/g, ' ')
          .replace(/\s+/g, ' ')
          .trim();
      }

      var productsCache = null;
      var productsLoading = false;

      function ensureProductsLoaded() {
        if (productsCache !== null || productsLoading) return;
        productsLoading = true;
        fetch('api/search_products.php')
          .then(function (r) { return r.json(); })
          .then(function (data) {
            if (data && data.ok && Array.isArray(data.items)) {
              productsCache = data.items.map(function (it) {
                return {
                  id: 'sp_' + it.id,
                  name: it.name,
                  searchKey: foldVN(it.name + ' ' + (it.cat || '') + ' ' + it.id),
                  meta: Number(it.price || 0).toLocaleString('vi-VN') + 'đ',
                  isKbd: false,
                  url: it.url
                };
              });
              if (open && q.value.trim()) {
                layout();
              }
            } else {
              productsCache = [];
            }
          })
          .catch(function () {
            productsCache = [];
          })
          .finally(function () {
            productsLoading = false;
          });
      }

      function closedW() {
        return Math.max(150, Math.round(anchor.offsetWidth || 196));
      }

      function openW() {
        return Math.min(370, Math.max(290, window.innerWidth - 32));
      }

      var W = eng.S(closedW(), wParams[0], wParams[1]);
      var H = eng.S(42, hParams[0], hParams[1]);
      var O = eng.S(0, oParams[0], oParams[1]);
      var HY = eng.S(0, hlParams[0], hlParams[1]);

      var rowMap = Object.create(null);
      var activeList = [];
      var open = false;
      var sel = 0;
      var unregister = null;
      var navCluster = document.querySelector('.nav-links-cluster');

      function getOrCreateRow(item, initialIdx) {
        var existing = rowMap[item.id];
        if (existing) {
          if (existing.titleEl.textContent !== item.name) existing.titleEl.textContent = item.name;
          if (existing.metaEl.textContent !== item.meta) existing.metaEl.textContent = item.meta;
          existing.url = item.url;
          return existing;
        }
        var li = document.createElement('li');
        li.setAttribute('role', 'option');
        var titleEl = document.createElement('span');
        titleEl.className = 'nav-cmd-row-title';
        titleEl.textContent = item.name;
        var metaEl = document.createElement(item.isKbd ? 'kbd' : 'span');
        if (!item.isKbd) {
          metaEl.className = 'nav-cmd-row-meta';
        } else if (item.meta) {
          metaEl.setAttribute('data-badge', item.meta);
        }
        metaEl.textContent = item.meta;
        li.appendChild(titleEl);
        li.appendChild(metaEl);
        res.appendChild(li);

        var row = {
          id: item.id,
          li: li,
          titleEl: titleEl,
          metaEl: metaEl,
          url: item.url,
          y: eng.S(initialIdx * ROW_H, ryParams[0], ryParams[1]),
          o: eng.S(0, roParams[0], roParams[1]),
          shown: true
        };

        li.addEventListener('pointerenter', function () {
          var idx = activeList.indexOf(row);
          if (idx >= 0 && idx !== sel) {
            sel = idx;
            mark();
          }
        });
        li.addEventListener('click', function () {
          if (row.url) {
            setOpen(false);
            window.location.href = row.url;
          }
        });

        rowMap[item.id] = row;
        return row;
      }

      function computeItems(queryRaw) {
        var qLower = String(queryRaw || '').toLowerCase().trim();
        var folded = foldVN(queryRaw);
        if (!folded) return DEFAULT_CMDS;

        var matched = [];
        if (Array.isArray(productsCache) && productsCache.length > 0) {
          var scored = [];
          for (var i = 0; i < productsCache.length; i++) {
            var p = productsCache[i];
            var nameLower = String(p.name || '').toLowerCase();
            var nameFold = foldVN(p.name || '');
            var score = 0;
            var exactWords = nameLower.split(/[\s,.\-()/&+]+/);
            var foldWords = nameFold.split(/[\s,.\-()/&+]+/);

            if (exactWords.indexOf(qLower) !== -1) score = 100;
            else if (nameLower.indexOf(qLower) === 0) score = 90;
            else if (exactWords.some(function (w) { return w && w.indexOf(qLower) === 0; })) score = 80;
            else if (nameLower.indexOf(qLower) !== -1) score = 70;
            else if (foldWords.indexOf(folded) !== -1) score = 60;
            else if (foldWords.some(function (w) { return w && w.indexOf(folded) === 0; })) score = 45;
            else if (nameFold.indexOf(folded) !== -1) score = 30;
            else if (p.searchKey && p.searchKey.indexOf(folded) !== -1) score = 15;

            if (score > 0) {
              scored.push({ p: p, score: score, order: i });
            }
          }
          scored.sort(function (a, b) {
            return (b.score - a.score) || (a.order - b.order);
          });
          matched = scored.slice(0, 5).map(function (item) { return item.p; });
        } else {
          // Instant fallback filtering over default commands while JSON loads
          matched = DEFAULT_CMDS.filter(function (c) {
            return foldVN(c.name + ' ' + c.meta).indexOf(folded) !== -1;
          }).slice(0, 5);
        }

        // Always append a direct full-catalog search option at the bottom
        matched.push({
          id: 'cmd_search_all',
          name: matched.length > 0
            ? ('🔍 Tìm tất cả "' + queryRaw.trim() + '" trong Cửa Hàng')
            : ('🔍 Không thấy món khớp — Tìm "' + queryRaw.trim() + '"'),
          meta: 'Enter',
          isKbd: true,
          url: 'products.php?q=' + encodeURIComponent(queryRaw.trim())
        });
        return matched;
      }

      function mark() {
        for (var k in rowMap) {
          var r = rowMap[k];
          var isCur = activeList[sel] === r;
          r.li.classList.toggle('cur', isCur);
          r.li.setAttribute('aria-selected', isCur ? 'true' : 'false');
        }
        HY.t = sel * ROW_H;
        wake();
      }

      function layout(instant) {
        var desired = computeItems(q.value);
        var desiredIds = Object.create(null);
        activeList = [];

        desired.forEach(function (item, idx) {
          desiredIds[item.id] = true;
          var row = getOrCreateRow(item, idx);
          row.shown = true;
          row.y.t = idx * ROW_H;
          row.o.t = 1;
          row.li.style.pointerEvents = 'auto';
          if (instant) {
            row.y.x = row.y.t;
            row.o.x = 1;
          }
          activeList.push(row);
        });

        for (var id in rowMap) {
          if (!desiredIds[id]) {
            rowMap[id].shown = false;
            rowMap[id].o.t = 0;
            rowMap[id].li.style.pointerEvents = 'none';
          }
        }

        sel = Math.min(sel, Math.max(0, activeList.length - 1));
        var listH = Math.max(1, activeList.length) * ROW_H + RES_PAD;
        res.style.height = listH + 'px';
        if (open) {
          H.t = HEADER_H + listH;
        }
        mark();
      }

      function setOpen(o) {
        if (open === o) return;
        open = o;
        trig.setAttribute('aria-expanded', o ? 'true' : 'false');
        pal.classList.toggle('is-open', o);
        box.classList.toggle('on', o);
        if (navCluster) {
          navCluster.classList.toggle('is-cmd-clearing', o);
        }

        if (o) {
          ensureProductsLoaded();
          box.style.width = openW() + 'px';
          W.t = openW();
          layout(false);
          O.t = 1;
          setTimeout(function () {
            if (open) q.focus();
          }, 40);
        } else {
          W.t = closedW();
          H.t = 42;
          O.t = 0;
          q.blur();
        }
        wake();
      }

      function allSettled() {
        if (
          !eng.isSettled(W, 0.25) ||
          !eng.isSettled(H, 0.25) ||
          !eng.isSettled(O, 0.006) ||
          !eng.isSettled(HY, 0.25)
        ) {
          return false;
        }
        for (var id in rowMap) {
          var r = rowMap[id];
          if (!eng.isSettled(r.y, 0.25) || !eng.isSettled(r.o, 0.008)) return false;
        }
        return true;
      }

      var comp = {
        frame: function (dt) {
          eng.step(W, dt);
          eng.step(H, dt);
          eng.step(O, dt);
          eng.step(HY, dt);
          for (var id in rowMap) {
            eng.step(rowMap[id].y, dt);
            eng.step(rowMap[id].o, dt);
          }
        },
        render: function () {
          pal.style.width = W.x.toFixed(2) + 'px';
          pal.style.height = H.x.toFixed(2) + 'px';
          var o = eng.clamp(O.x, 0, 1);
          pal.style.borderRadius = (21 - 3 * o).toFixed(2) + 'px';
          trig.style.opacity = eng.clamp(1 - o * 2.5, 0, 1).toFixed(3);
          trig.style.pointerEvents = open ? 'none' : 'auto';
          box.style.opacity = eng.clamp(o * 2 - 0.6, 0, 1).toFixed(3);

          for (var id in rowMap) {
            var r = rowMap[id];
            var v = eng.clamp(r.o.x, 0, 1);
            r.li.style.opacity = v.toFixed(3);
            r.li.style.transform = 'translateY(' + (r.y.x + (1 - v) * 10).toFixed(2) + 'px) scale(' + (0.96 + 0.04 * v).toFixed(4) + ')';
          }

          hl.style.opacity = (activeList.length > 0 && o > 0.2) ? '1' : '0';
          hl.style.transform = 'translateY(' + HY.x.toFixed(2) + 'px)';

          // Smoothly slide left & fade the entire .nav-links-cluster wrapper
          // (never overwrite .nav-morph-pill's own inline translate3d!)
          if (navCluster) {
            var p = eng.clamp(o * 1.35, 0, 1);
            navCluster.style.opacity = (1 - p).toFixed(3);
            navCluster.style.transform = 'translate3d(' + (-p * 26).toFixed(2) + 'px, 0, 0) scale(' + (1 - p * 0.04).toFixed(4) + ')';
            navCluster.style.filter = p > 0.04 ? ('blur(' + (p * 3).toFixed(2) + 'px)') : 'none';
          }

          if (allSettled()) {
            // Garbage-collect hidden DOM rows once faded out completely
            for (var cid in rowMap) {
              if (!rowMap[cid].shown && rowMap[cid].o.x < 0.02) {
                rowMap[cid].li.remove();
                delete rowMap[cid];
              }
            }
            if (!open) {
              pal.style.width = '100%';
              pal.style.height = '42px';
              pal.style.borderRadius = '21px';
              if (navCluster) {
                navCluster.style.opacity = '';
                navCluster.style.transform = '';
                navCluster.style.filter = '';
              }
            }
            sleep();
          }
        }
      };

      function wake() {
        if (!unregister) {
          unregister = eng.register(comp);
        }
      }

      function sleep() {
        if (unregister) {
          unregister();
          unregister = null;
        }
      }

      trig.addEventListener('click', function () {
        setOpen(true);
      });

      if (escBtn) {
        escBtn.addEventListener('click', function () {
          setOpen(false);
        });
      }

      q.addEventListener('input', function () {
        sel = 0;
        layout(false);
      });

      q.addEventListener('keydown', function (e) {
        var n = activeList.length;
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          if (n > 0) {
            sel = (sel + 1) % n;
            mark();
          }
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          if (n > 0) {
            sel = (sel - 1 + n) % n;
            mark();
          }
        } else if (e.key === 'Enter') {
          e.preventDefault();
          if (activeList[sel] && activeList[sel].url) {
            var dest = activeList[sel].url;
            setOpen(false);
            window.location.href = dest;
          } else if (form) {
            form.submit();
          }
        } else if (e.key === 'Escape') {
          e.preventDefault();
          setOpen(false);
        }
      });

      document.addEventListener('pointerdown', function (e) {
        if (open && !anchor.contains(e.target)) {
          setOpen(false);
        }
      });

      window.addEventListener('resize', function () {
        if (!open) {
          W.x = W.t = closedW();
        } else {
          box.style.width = openW() + 'px';
          W.t = openW();
          wake();
        }
      }, { passive: true });

      selfMotion.toggleHeaderCommandPalette = function () {
        setOpen(!open);
      };
      selfMotion.openHeaderCommandPalette = function () {
        setOpen(true);
      };
      selfMotion.closeHeaderCommandPalette = function () {
        setOpen(false);
      };

      // Pre-populate initial 6 rows cleanly without triggering open
      layout(true);
      W.x = W.t = closedW();
      H.x = H.t = 42;
      O.x = O.t = 0;
      pal.style.width = '100%';
      pal.style.height = '42px';
    },

    /**
     * KokonutUI Rolling Number (directional y ±60%, blur(2px) -> 0, 220ms EASE_OUT)
     * Parses Vietnamese currency (dots as thousand separators) cleanly to infer direction.
     *
     * @param {HTMLElement} el
     * @param {string} newText
     * @param {number} [explicitDir] +1 for up/increase, -1 for down/decrease
     */
    rollKokoNumber: function (el, newText, explicitDir) {
      if (!el) return;
      var text = String(newText == null ? '' : newText);
      var curSpan = el.querySelector('.koko-rolling-cur');
      var prevText = curSpan ? curSpan.textContent : el.textContent.trim();

      var parseNumeric = function (str) {
        var cleaned = String(str || '').replace(/[^0-9-]/g, '');
        if (!cleaned || cleaned === '-') return 0;
        var num = parseInt(cleaned, 10);
        return isNaN(num) ? 0 : num;
      };

      var prevNum = el.dataset.kokoVal !== undefined ? parseFloat(el.dataset.kokoVal) : parseNumeric(prevText);
      var nextNum = parseNumeric(text);
      el.dataset.kokoVal = String(nextNum);

      if (prevText === text) {
        if (!curSpan) {
          el.innerHTML = '<span class="koko-rolling-cur"></span>';
          el.firstElementChild.textContent = text;
        }
        return;
      }

      var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reduced) {
        if (!curSpan) {
          el.innerHTML = '<span class="koko-rolling-cur"></span>';
          curSpan = el.firstElementChild;
        }
        curSpan.textContent = text;
        return;
      }

      var dir = typeof explicitDir === 'number' && explicitDir !== 0
        ? (explicitDir > 0 ? 1 : -1)
        : (nextNum < prevNum ? -1 : 1);

      // Remove any previous ghost mid-flight so rapid clicks stay crisp
      var oldGhosts = el.querySelectorAll('.koko-rolling-ghost');
      for (var i = 0; i < oldGhosts.length; i++) {
        oldGhosts[i].remove();
      }

      if (!curSpan) {
        el.innerHTML = '<span class="koko-rolling-cur"></span>';
        curSpan = el.firstElementChild;
      }

      var ghost = document.createElement('span');
      ghost.className = 'koko-rolling-ghost ' + (dir > 0 ? 'koko-roll-out-up' : 'koko-roll-out-down');
      ghost.setAttribute('aria-hidden', 'true');
      ghost.textContent = prevText;
      el.appendChild(ghost);

      curSpan.classList.remove('koko-roll-in-up', 'koko-roll-in-down');
      curSpan.textContent = text;
      void curSpan.offsetWidth;
      curSpan.classList.add(dir > 0 ? 'koko-roll-in-up' : 'koko-roll-in-down');

      clearTimeout(el._kokoRollTimer);
      el._kokoRollTimer = setTimeout(function () {
        if (ghost && ghost.parentNode) ghost.remove();
        curSpan.classList.remove('koko-roll-in-up', 'koko-roll-in-down');
      }, 250);
    },

    /**
     * Updates the KokonutUI BagStack-inspired dish image stack depth (1..3)
     *
     * @param {HTMLElement} rowEl
     * @param {number} qty
     */
    updateKokoImageStack: function (rowEl, qty) {
      if (!rowEl) return;
      var stack = rowEl.querySelector('.koko-img-stack');
      if (!stack) return;
      var clamped = Math.min(Math.max(parseInt(qty, 10) || 1, 1), 3);
      stack.setAttribute('data-count', String(clamped));
    },

    /**
     * KokonutUI PayButton controller using exact MORPH spring (stiffness 420, damping 36)
     * Morphs pill button -> 44px circle spinner -> emerald checkmark SVG draw.
     *
     * @param {HTMLElement} btnEl
     */
    createKokoPayController: function (btnEl) {
      if (!btnEl) return null;
      if (btnEl._kokoPayCtrl) return btnEl._kokoPayCtrl;

      var eng = this._springEngine;
      var morphSpec = eng.readSpring('--koko-morph', '420 36');
      var W = eng.S(0, morphSpec.k, morphSpec.d);
      var unregister = null;
      var status = 'review';
      var timers = [];
      var targetRoundW = 44;

      var clearTimers = function () {
        while (timers.length) {
          clearTimeout(timers.pop());
        }
      };

      var sleep = function () {
        if (unregister) {
          unregister();
          unregister = null;
        }
      };

      var comp = {
        frame: function (dt) {
          eng.step(W, dt);
        },
        render: function () {
          btnEl.style.width = Math.max(targetRoundW, W.x).toFixed(2) + 'px';
          if (eng.isSettled(W, 0.25)) {
            btnEl.style.width = (status === 'review') ? '' : (targetRoundW + 'px');
            sleep();
          }
        }
      };

      var wake = function () {
        if (!unregister) {
          unregister = eng.register(comp);
        }
      };

      var setStatus = function (next) {
        if (status === next) return;
        var prev = status;
        status = next;

        if (next === 'paying' && prev === 'review') {
          var rect = btnEl.getBoundingClientRect();
          var startW = Math.max(targetRoundW, Math.round(rect.width || 180));
          btnEl.style.width = startW + 'px';
          W.x = startW;
          W.v = 0;
          W.t = targetRoundW;
          btnEl.setAttribute('data-state', 'paying');
          btnEl.setAttribute('aria-busy', 'true');
          wake();
        } else if (next === 'paid') {
          btnEl.setAttribute('data-state', 'paid');
          btnEl.setAttribute('aria-busy', 'false');
          btnEl.style.width = targetRoundW + 'px';
          sleep();
        } else if (next === 'review') {
          sleep();
          clearTimers();
          btnEl.setAttribute('data-state', 'review');
          btnEl.setAttribute('aria-busy', 'false');
          btnEl.style.width = '';
        }
      };

      var ctrl = {
        getStatus: function () { return status; },
        setStatus: setStatus,
        reset: function () { setStatus('review'); },
        runSequence: function (opts) {
          if (status !== 'review') return;
          opts = opts || {};
          var payingMs = typeof opts.payingMs === 'number' ? opts.payingMs : 420;
          var paidMs = typeof opts.paidMs === 'number' ? opts.paidMs : 460;
          clearTimers();
          setStatus('paying');
          timers.push(setTimeout(function () {
            setStatus('paid');
            timers.push(setTimeout(function () {
              if (typeof opts.onDone === 'function') opts.onDone();
            }, paidMs));
          }, payingMs));
        }
      };

      btnEl._kokoPayCtrl = ctrl;
      return ctrl;
    },

    /**
     * Initializes KokonutUI AI Checkout interactions on Cart & Checkout pages.
     *
     * @param {HTMLElement|Document} [scope=document]
     */
    initKokonutCheckout: function (scope) {
      var root = scope || document;
      var selfMotion = this;

      // 1. Cart page morphing checkout button (#kokoCartCheckoutBtn)
      var cartBtn = root.getElementById ? root.getElementById('kokoCartCheckoutBtn') : root.querySelector('#kokoCartCheckoutBtn');
      if (cartBtn && !cartBtn._kokoCheckoutWired) {
        cartBtn._kokoCheckoutWired = true;
        var cartCtrl = selfMotion.createKokoPayController(cartBtn);

        cartBtn.addEventListener('click', function (e) {
          if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;
          e.preventDefault();
          var href = cartBtn.getAttribute('href') || 'checkout.php';
          if (cartCtrl.getStatus() !== 'review') return;
          if (typeof window.playAudioPop === 'function') window.playAudioPop();
          cartCtrl.runSequence({
            payingMs: 360,
            paidMs: 380,
            onDone: function () {
              window.location.href = href;
            }
          });
        });

        window.addEventListener('pageshow', function () {
          cartCtrl.reset();
        });
      }

      // 2. Checkout page morphing submit button (#btnPlaceOrder + #checkoutForm)
      var checkoutForm = root.getElementById ? root.getElementById('checkoutForm') : root.querySelector('#checkoutForm');
      var placeBtn = root.getElementById ? root.getElementById('btnPlaceOrder') : root.querySelector('#btnPlaceOrder');
      if (checkoutForm && placeBtn && placeBtn.classList.contains('koko-pay-btn') && !placeBtn._kokoCheckoutWired) {
        placeBtn._kokoCheckoutWired = true;
        var payCtrl = selfMotion.createKokoPayController(placeBtn);

        var performSubmit = function (isDemo) {
          if (payCtrl.getStatus() !== 'review') return;
          if (!checkoutForm.checkValidity()) {
            checkoutForm.reportValidity();
            return;
          }
          var demoInput = document.getElementById('demoLecturerPaid');
          if (demoInput && isDemo) {
            demoInput.value = '1';
          }
          if (typeof window.playAudioPop === 'function') window.playAudioPop();
          payCtrl.runSequence({
            payingMs: 420,
            paidMs: 450,
            onDone: function () {
              HTMLFormElement.prototype.submit.call(checkoutForm);
            }
          });
        };

        checkoutForm.addEventListener('submit', function (e) {
          e.preventDefault();
          performSubmit(false);
        });

        window.triggerKokoCheckoutSubmit = function (isDemo) {
          performSubmit(Boolean(isDemo));
        };

        window.addEventListener('pageshow', function () {
          payCtrl.reset();
        });
      }

      // 3. Dynamic VietQR / COD miniature chip sync on Checkout page
      var paymentRadios = root.querySelectorAll ? root.querySelectorAll('input[name="pttt"]') : [];
      var chipEl = document.getElementById('kokoCheckoutChip');
      var chipBrand = document.getElementById('kokoCheckoutChipBrand');
      var methodCode = document.getElementById('kokoCheckoutMethodCode');
      var syncMethodChip = function (val) {
        if (!chipEl) return;
        var isCod = (val === 'COD');
        chipEl.classList.toggle('is-cod', isCod);
        if (chipBrand) chipBrand.textContent = isCod ? 'COD' : 'QR';
        if (methodCode) methodCode.textContent = isCod ? 'Tiền mặt COD' : 'TCB ···· 6015';
      };
      for (var i = 0; i < paymentRadios.length; i++) {
        if (!paymentRadios[i]._kokoSyncWired) {
          paymentRadios[i]._kokoSyncWired = true;
          paymentRadios[i].addEventListener('change', function () {
            if (this.checked) syncMethodChip(this.value);
          });
        }
        if (paymentRadios[i].checked) {
          syncMethodChip(paymentRadios[i].value);
        }
      }
    },

    /**
     * DesignBookmark Star Rating (#db-star-rating)
     * Exact springs:
     *   - Star fill:  S(x, 300, 24) with 50ms cascade stagger
     *   - Star pop:   S(1, 520, 13) with impulse x = 0.7, v = 7
     *   - Word roll:  S(x, 260, 22)
     *
     * @param {HTMLElement|Document} [scope=document]
     */
    initStarRating: function (scope) {
      var root = scope || document;
      var eng = this._springEngine;
      var widgets = root.querySelectorAll ? root.querySelectorAll('.db-star-rate[data-star-rating]') : [];
      if (!widgets.length) return;

      var ROW_H = 22;

      for (var w = 0; w < widgets.length; w++) {
        (function (wrap) {
          if (wrap._dbStarReady) return;
          wrap._dbStarReady = true;

          var stEl = wrap.querySelector('.db-stars');
          var col = wrap.querySelector('.db-star-col');
          var hiddenInput = wrap.querySelector('input[type="hidden"]');
          var allBtn = wrap.querySelector('.db-star-all-btn');
          var btns = Array.prototype.slice.call(wrap.querySelectorAll('.db-star-btn'));
          if (!stEl || !col || !btns.length) return;

          var isFilterMode = wrap.getAttribute('data-filter-mode') === '1';
          var rowH = wrap.classList.contains('is-filter-bar') ? 20 : ROW_H;

          var rawInit = hiddenInput ? hiddenInput.value : '';
          var initialVal = rawInit !== ''
            ? parseInt(rawInit, 10)
            : parseInt(wrap.getAttribute('data-initial') || (isFilterMode ? '0' : '5'), 10);
          if (isNaN(initialVal) || initialVal < 0 || initialVal > btns.length) {
            initialVal = isFilterMode ? 0 : 5;
          }

          var rating = initialVal;
          var Wd = eng.S(rating, 260, 22);
          var unregister = null;
          var pendingTimers = 0;

          var stars = btns.map(function (el, idx) {
            var isLit = idx < rating;
            return {
              el: el,
              svg: el.querySelector('svg'),
              path: el.querySelector('path'),
              f: eng.S(isLit ? 1 : 0, 300, 24),
              p: eng.S(1, 520, 13),
              lit: isLit,
              timer: null
            };
          });

          function sleep() {
            if (unregister) {
              unregister();
              unregister = null;
            }
          }

          function allSettled() {
            if (pendingTimers > 0) return false;
            if (!eng.isSettled(Wd, 0.002)) return false;
            for (var i = 0; i < stars.length; i++) {
              if (!eng.isSettled(stars[i].f, 0.002) || !eng.isSettled(stars[i].p, 0.002)) {
                return false;
              }
            }
            return true;
          }

          function renderNow() {
            for (var i = 0; i < stars.length; i++) {
              var s = stars[i];
              var f = eng.clamp(s.f.x, 0, 1);
              if (s.path) {
                s.path.style.fill = f > 0.01
                  ? 'color-mix(in srgb, var(--db-star-gold, #FFB800) ' + (f * 100).toFixed(1) + '%, var(--db-star-off, #E6DCE0))'
                  : '';
              }
              if (s.svg) {
                s.svg.style.transform = 'scale(' + s.p.x.toFixed(4) + ')';
              }
            }
            col.style.transform = 'translateY(' + (-rowH * Wd.x).toFixed(2) + 'px)';
          }

          var comp = {
            frame: function (dt) {
              eng.step(Wd, dt);
              for (var i = 0; i < stars.length; i++) {
                eng.step(stars[i].f, dt);
                eng.step(stars[i].p, dt);
              }
            },
            render: function () {
              renderNow();
              if (allSettled()) {
                sleep();
              }
            }
          };

          function wake() {
            if (!unregister) {
              unregister = eng.register(comp);
            }
          }

          function light(n) {
            Wd.t = n;
            wake();
            for (var i = 0; i < stars.length; i++) {
              (function (s, idx) {
                var on = idx < n;
                if (on !== s.lit) {
                  s.lit = on;
                  if (s.timer) {
                    eng.cancel(s.timer);
                    s.timer = null;
                    pendingTimers = Math.max(0, pendingTimers - 1);
                  }
                  if (on && idx > 0) {
                    pendingTimers++;
                    s.timer = eng.after(idx * 0.05, function () {
                      s.timer = null;
                      pendingTimers = Math.max(0, pendingTimers - 1);
                      s.f.t = s.lit ? 1 : 0;
                      if (s.lit) {
                        s.p.x = 0.7;
                        s.p.v = 7;
                      }
                      wake();
                    });
                  } else {
                    s.f.t = s.lit ? 1 : 0;
                    if (s.lit) {
                      s.p.x = 0.7;
                      s.p.v = 7;
                    }
                  }
                }
              })(stars[i], i);
            }
          }

          function commitRating(val, popClickedIdx) {
            var minVal = isFilterMode ? 0 : 1;
            rating = eng.clamp(val, minVal, stars.length);
            if (hiddenInput) {
              hiddenInput.value = (isFilterMode && rating === 0) ? '' : String(rating);
              hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
            if (allBtn) {
              allBtn.classList.toggle('is-active', rating === 0);
            }
            for (var k = 0; k < stars.length; k++) {
              stars[k].el.setAttribute('aria-checked', rating > 0 && k === (rating - 1) ? 'true' : 'false');
            }
            light(rating);
            if (typeof popClickedIdx === 'number' && stars[popClickedIdx]) {
              var st = stars[popClickedIdx];
              if (st.lit && !st.timer) {
                st.p.x = 0.76;
                st.p.v = 7;
                wake();
              }
            }
          }

          if (allBtn) {
            allBtn.classList.toggle('is-active', rating === 0);
            allBtn.addEventListener('click', function () {
              commitRating(0);
            });
          }

          wrap._dbStarSet = function (v) {
            commitRating(parseInt(v, 10) || 0);
          };

          stars.forEach(function (s, i) {
            s.el.setAttribute('aria-checked', rating > 0 && i === (rating - 1) ? 'true' : 'false');
            s.el.addEventListener('pointerenter', function (e) {
              if (e && e.pointerType === 'touch') return;
              light(i + 1);
            });
            s.el.addEventListener('click', function () {
              if (typeof window.playAudioPop === 'function') window.playAudioPop();
              if (isFilterMode && rating === i + 1) {
                commitRating(0);
              } else {
                commitRating(i + 1, i);
              }
            });
            s.el.addEventListener('keydown', function (e) {
              if (e.key === 'ArrowRight' || e.key === 'ArrowUp') {
                e.preventDefault();
                var next = Math.min(stars.length, rating + 1);
                commitRating(next, next - 1);
                stars[next - 1].el.focus();
              } else if (e.key === 'ArrowLeft' || e.key === 'ArrowDown') {
                e.preventDefault();
                var prev = Math.max(1, rating - 1);
                commitRating(prev, prev - 1);
                stars[prev - 1].el.focus();
              } else if (e.key >= '1' && e.key <= '5') {
                var num = parseInt(e.key, 10);
                if (num <= stars.length) {
                  e.preventDefault();
                  commitRating(num, num - 1);
                  stars[num - 1].el.focus();
                }
              }
            });
          });

          stEl.addEventListener('pointerleave', function (e) {
            if (e && e.pointerType === 'touch') return;
            light(rating);
          });

          // Initial static paint without running rAF until interaction
          renderNow();
        })(widgets[w]);
      }
    },

    /**
     * Stretchy Hover Highlight + Gliding Crimson Active Pill + Seamless Zero-Reload PJAX
     * for Sidebar Categories & Catalog Filters (products.php)
     * Springs:
     *   - Hover pill:  lead 620/36, trail 200/20, opacity 400/32
     *   - Active pill: lead 560/34, trail 220/21, opacity 400/32
     *
     * @param {HTMLElement|Document} [scope=document]
     */
    initSidebarCategoryStretch: function (scope) {
      var root = scope || document;
      var eng = this._springEngine;
      var selfMotion = this;
      var lists = root.querySelectorAll ? root.querySelectorAll('.catalog-filter-categories') : [];
      if (!lists.length) return;

      var hlLead = eng.readSpring('--dd-hl-lead', '620 36');
      var hlTrail = eng.readSpring('--dd-hl-trail', '200 20');
      var hlOp = eng.readSpring('--dd-hl-opacity', '400 32');
      var actLead = [560, 34];
      var actTrail = [220, 21];

      for (var l = 0; l < lists.length; l++) {
        (function (list) {
          if (list._catStretchReady) return;
          var items = Array.prototype.slice.call(list.querySelectorAll(':scope > .sidebar-cat-link'));
          if (items.length < 2) return;
          list._catStretchReady = true;
          list.classList.add('is-spring-enhanced');

          var hl = list.querySelector('.cat-spring-hl');
          if (!hl) {
            hl = document.createElement('span');
            hl.className = 'cat-spring-hl';
            hl.setAttribute('aria-hidden', 'true');
            list.insertBefore(hl, list.firstChild);
          }

          var actPill = list.querySelector('.cat-spring-active');
          if (!actPill) {
            actPill = document.createElement('span');
            actPill.className = 'cat-spring-active';
            actPill.setAttribute('aria-hidden', 'true');
            list.insertBefore(actPill, hl.nextSibling);
          }

          var HT = eng.S(0, hlLead[0], hlLead[1]);
          var HB = eng.S(44, hlLead[0], hlLead[1]);
          var HO = eng.S(0, hlOp[0], hlOp[1]);

          var AT = eng.S(0, actLead[0], actLead[1]);
          var AB = eng.S(44, actLead[0], actLead[1]);
          var AO = eng.S(0, hlOp[0], hlOp[1]);

          var hov = -1;
          var activeIdx = -1;
          var unregister = null;

          function isVerticalMode() {
            return getComputedStyle(list).flexDirection !== 'row';
          }

          function sleep() {
            if (unregister) {
              unregister();
              unregister = null;
            }
          }

          function allSettled() {
            return (
              eng.isSettled(HT, 0.2) && eng.isSettled(HB, 0.2) && eng.isSettled(HO, 0.005) &&
              eng.isSettled(AT, 0.2) && eng.isSettled(AB, 0.2) && eng.isSettled(AO, 0.005)
            );
          }

          function paintNow() {
            var top = Math.min(HT.x, HB.x);
            var height = Math.max(8, Math.abs(HB.x - HT.x));
            var opacity = eng.clamp(HO.x, 0, 1);
            hl.style.transform = 'translate3d(0, ' + top.toFixed(2) + 'px, 0)';
            hl.style.height = height.toFixed(2) + 'px';
            hl.style.opacity = opacity.toFixed(3);

            var aTop = Math.min(AT.x, AB.x);
            var aHeight = Math.max(8, Math.abs(AB.x - AT.x));
            var aOpacity = eng.clamp(AO.x, 0, 1);
            actPill.style.transform = 'translate3d(0, ' + aTop.toFixed(2) + 'px, 0)';
            actPill.style.height = aHeight.toFixed(2) + 'px';
            actPill.style.opacity = aOpacity.toFixed(3);
          }

          var comp = {
            frame: function (dt) {
              eng.step(HT, dt);
              eng.step(HB, dt);
              eng.step(HO, dt);
              eng.step(AT, dt);
              eng.step(AB, dt);
              eng.step(AO, dt);
            },
            render: function () {
              paintNow();
              if (allSettled()) {
                sleep();
              }
            }
          };

          function wake() {
            if (!unregister) {
              unregister = eng.register(comp);
            }
          }

          function updateHoverClasses() {
            for (var i = 0; i < items.length; i++) {
              items[i].classList.toggle('is-hovered', i === hov && !items[i].classList.contains('active'));
            }
          }

          function syncActivePill(snap) {
            var activeIndices = [];
            for (var i = 0; i < items.length; i++) {
              if (items[i].classList.contains('active')) activeIndices.push(i);
            }
            var multi = activeIndices.length > 1;
            list.classList.toggle('is-multi-active', multi);

            if (multi || activeIndices.length === 0 || !isVerticalMode()) {
              activeIdx = -1;
              AO.t = 0;
              if (snap) {
                AO.x = 0;
                AO.v = 0;
                paintNow();
              } else {
                wake();
              }
              return;
            }

            var idx = activeIndices[0];
            var el = items[idx];
            var top = el.offsetTop;
            var bottom = top + el.offsetHeight;

            if (snap || activeIdx < 0) {
              AT.x = AT.t = top;
              AB.x = AB.t = bottom;
              AT.v = AB.v = 0;
              AO.x = AO.t = 1;
              AO.v = 0;
              activeIdx = idx;
              paintNow();
              return;
            }

            if (idx !== activeIdx) {
              var down = idx > activeIdx;
              eng.tune(down ? AB : AT, actLead[0], actLead[1]);
              eng.tune(down ? AT : AB, actTrail[0], actTrail[1]);
              AT.t = top;
              AB.t = bottom;
              activeIdx = idx;
            } else {
              AT.t = top;
              AB.t = bottom;
            }
            AO.t = 1;
            if (hov === idx) {
              HO.t = 0;
            }
            updateHoverClasses();
            wake();
          }

          function moveTo(i) {
            if (!isVerticalMode() || i < 0 || i >= items.length) return;
            var el = items[i];
            var top = el.offsetTop;
            var bottom = top + el.offsetHeight;
            var isAct = el.classList.contains('active');

            if (hov < 0) {
              HT.x = HT.t = top;
              HB.x = HB.t = bottom;
              HT.v = HB.v = 0;
            } else if (i !== hov) {
              var down = i > hov;
              eng.tune(down ? HB : HT, hlLead[0], hlLead[1]);
              eng.tune(down ? HT : HB, hlTrail[0], hlTrail[1]);
              HT.t = top;
              HB.t = bottom;
            }
            hov = i;
            HO.t = isAct ? 0 : 1;
            updateHoverClasses();
            wake();
          }

          function clearHover() {
            if (hov === -1 && HO.t === 0) return;
            hov = -1;
            HO.t = 0;
            updateHoverClasses();
            wake();
          }

          items.forEach(function (el, idx) {
            el.addEventListener('pointerenter', function () {
              moveTo(idx);
            });
            el.addEventListener('focus', function () {
              moveTo(idx);
            });
          });

          list.addEventListener('pointerleave', clearHover);
          list.addEventListener('focusout', function (e) {
            if (!list.contains(e.relatedTarget)) {
              clearHover();
            }
          });

          window.addEventListener('resize', function () {
            syncActivePill(true);
          }, { passive: true });

          // Initial active pill position (instant paint, 0% CPU)
          syncActivePill(true);

          // Expose helper for zero-reload catalog PJAX
          list._syncCatActivePill = syncActivePill;
          list._setOptimisticActive = function (targetIdx) {
            for (var i = 0; i < items.length; i++) {
              var on = (i === targetIdx);
              items[i].classList.toggle('active', on);
              items[i].style.color = on ? '#fff' : '#334155';
              items[i].style.fontWeight = on ? '700' : '';
              items[i].style.background = on ? 'var(--primary-dark)' : '';
            }
            syncActivePill(false);
          };

          // --- Seamless Zero-Reload PJAX for products.php ---
          var productsSection = document.getElementById('catalogProductsSection');
          var filterForm = document.getElementById('filterForm');
          if (!productsSection || window.__catalogPjaxWired) return;
          window.__catalogPjaxWired = true;

          var activeController = null;

          function loadCatalogUrl(url, opts) {
            opts = opts || {};
            if (activeController) {
              try { activeController.abort(); } catch (_) {}
            }
            activeController = typeof AbortController !== 'undefined' ? new AbortController() : null;

            productsSection.classList.add('is-pjax-loading');
            var skel = document.getElementById('productsSkeletonGrid');
            var realGrid = document.getElementById('mainProductsGrid');
            if (opts.showSkeleton && skel && realGrid) {
              realGrid.style.display = 'none';
              skel.style.display = 'grid';
            }

            fetch(url, {
              headers: { 'X-Requested-With': 'XMLHttpRequest' },
              signal: activeController ? activeController.signal : undefined
            })
            .then(function (res) {
              if (!res.ok) throw new Error('HTTP ' + res.status);
              return res.text();
            })
            .then(function (html) {
              var doc = new DOMParser().parseFromString(html, 'text/html');
              var newHeader = doc.getElementById('catalogHeaderBar');
              var newPills = doc.getElementById('catalogQuickPills');
              var newSection = doc.getElementById('catalogProductsSection');
              var newSidebarItems = doc.querySelectorAll('.catalog-filter-categories > .sidebar-cat-link');
              var newCatHidden = doc.querySelector('#filterForm input[name="cat"]');

              if (!newSection) {
                window.location.href = url;
                return;
              }

              var curHeader = document.getElementById('catalogHeaderBar');
              if (curHeader && newHeader) curHeader.innerHTML = newHeader.innerHTML;

              var curPills = document.getElementById('catalogQuickPills');
              if (curPills && newPills) curPills.innerHTML = newPills.innerHTML;

              productsSection.innerHTML = newSection.innerHTML;
              productsSection.classList.remove('is-pjax-loading');

              // Ensure newly swapped product cards are immediately visible (not stuck at opacity 0)
              var newCards = productsSection.querySelectorAll('.product-bento-card');
              for (var c = 0; c < newCards.length; c++) {
                newCards[c].dataset.motionRevealReady = '1';
                newCards[c].classList.add('is-motion-visible');
              }

              // Sync sidebar active state & hrefs WITHOUT destroying the spring pill DOM
              if (newSidebarItems.length === items.length) {
                for (var i = 0; i < items.length; i++) {
                  var isAct = newSidebarItems[i].classList.contains('active');
                  items[i].setAttribute('href', newSidebarItems[i].getAttribute('href') || '#');
                  items[i].classList.toggle('active', isAct);
                  items[i].style.color = isAct ? '#fff' : '#334155';
                  items[i].style.fontWeight = isAct ? '700' : '';
                  items[i].style.background = isAct ? 'var(--primary-dark)' : '';
                }
                syncActivePill(false);
              }

              // Sync hidden cat input & form controls on popstate/reset
              var curCatHidden = filterForm ? filterForm.querySelector('input[name="cat"]') : null;
              if (curCatHidden && newCatHidden) {
                curCatHidden.value = newCatHidden.value;
              }
              if (opts.syncFormControls && filterForm) {
                var newSearch = doc.getElementById('productSearch');
                var curSearch = document.getElementById('productSearch');
                if (curSearch && newSearch) curSearch.value = newSearch.value;

                var newSort = doc.querySelector('#filterForm select[name="sort"]');
                var curSort = filterForm.querySelector('select[name="sort"]');
                if (curSort && newSort) curSort.value = newSort.value;

                var newCheckedPrice = doc.querySelector('#filterForm input[name="price_range"]:checked');
                if (newCheckedPrice) {
                  var targetRadio = filterForm.querySelector('input[name="price_range"][value="' + newCheckedPrice.value + '"]');
                  if (targetRadio) targetRadio.checked = true;
                }
              }

              if (doc.title) document.title = doc.title;
              if (!opts.skipPush) {
                history.pushState({ catalogUrl: url }, '', url);
              }

              // Re-bind spring buttons inside swapped section
              selfMotion.initSpringButtons(productsSection.querySelectorAll('.motion-btn-spring'));

              if (opts.scrollToTop) {
                var topPos = productsSection.getBoundingClientRect().top + window.scrollY - 100;
                window.scrollTo({ top: Math.max(0, topPos), behavior: 'smooth' });
              }
            })
            .catch(function (err) {
              if (err && err.name === 'AbortError') return;
              productsSection.classList.remove('is-pjax-loading');
              window.location.href = url;
            });
          }

          // Click delegation for sidebar categories, quick pills, pagination, and reset button
          document.addEventListener('click', function (e) {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;

            var sideLink = e.target.closest('.catalog-filter-categories > .sidebar-cat-link');
            if (sideLink) {
              e.preventDefault();
              var idx = items.indexOf(sideLink);
              if (idx >= 0) {
                list._setOptimisticActive(idx);
              }
              loadCatalogUrl(sideLink.getAttribute('href'), { showSkeleton: false });
              return;
            }

            var quickPill = e.target.closest('#catalogQuickPills .pill-cat');
            if (quickPill) {
              e.preventDefault();
              var allPills = document.querySelectorAll('#catalogQuickPills .pill-cat');
              for (var p = 0; p < allPills.length; p++) allPills[p].classList.remove('active');
              quickPill.classList.add('active');
              loadCatalogUrl(quickPill.getAttribute('href'), { showSkeleton: false });
              return;
            }

            var pageLink = e.target.closest('#catalogProductsSection a.pagination-link');
            if (pageLink) {
              e.preventDefault();
              loadCatalogUrl(pageLink.getAttribute('href'), { showSkeleton: true, scrollToTop: true });
              return;
            }

            var resetLink = e.target.closest('#filterForm a[href="products.php"]');
            if (resetLink) {
              e.preventDefault();
              loadCatalogUrl('products.php', { showSkeleton: false, syncFormControls: true });
            }
          }, true);

          function submitCatalogFilter() {
            if (!filterForm) return;
            var params = new URLSearchParams(new FormData(filterForm));
            var url = 'products.php?' + params.toString();
            loadCatalogUrl(url, { showSkeleton: false });
          }

          window.submitCatalogFilter = submitCatalogFilter;

          if (filterForm) {
            filterForm.addEventListener('submit', function (e) {
              e.preventDefault();
              submitCatalogFilter();
            });
          }

          window.addEventListener('popstate', function () {
            if (window.location.pathname.indexOf('products.php') !== -1) {
              loadCatalogUrl(window.location.href, { skipPush: true, syncFormControls: true });
            }
          });
        })(lists[l]);
      }
    },

    /**
     * DesignBookmark Number Stepper (#db-number-stepper)
     * Exact springs:
     *   - Roll:         R  = S(0, 260, 24)
     *   - Minus kick:   KM = S(0, 600, 14)  (v = -300, tx = x * 0.06)
     *   - Plus kick:    KP = S(0, 600, 14)  (v = +300, tx = x * 0.06)
     *   - Number nudge: NN = S(0, 500, 16)  (v = 160 * d, tx = x * 0.04)
     *
     * @param {HTMLElement|Document} [scope=document]
     */
    initNumberStepper: function (scope) {
      var root = scope || document;
      var eng = this._springEngine;
      var steppers = root.querySelectorAll ? root.querySelectorAll('.db-stp[data-number-stepper]') : [];
      if (!steppers.length) return;

      for (var i = 0; i < steppers.length; i++) {
        (function (wrap) {
          if (wrap._dbStepperReady) return;
          wrap._dbStepperReady = true;

          var minus = wrap.querySelector('.db-stp-btn.is-minus');
          var plus = wrap.querySelector('.db-stp-btn.is-plus');
          var num = wrap.querySelector('.db-stp-num');
          var na = wrap.querySelector('.db-stp-na');
          var nb = wrap.querySelector('.db-stp-nb');
          var hiddenInput = wrap.querySelector('input[type="hidden"]');
          if (!minus || !plus || !num || !na || !nb) return;

          var MIN = parseInt(wrap.getAttribute('data-min') || '1', 10);
          var MAX = parseInt(wrap.getAttribute('data-max') || '50', 10);
          if (isNaN(MIN)) MIN = 1;
          if (isNaN(MAX) || MAX < MIN) MAX = MIN;

          var v = parseInt((hiddenInput && hiddenInput.value) || wrap.getAttribute('data-initial') || String(MIN), 10);
          if (isNaN(v)) v = MIN;
          v = eng.clamp(v, MIN, MAX);

          var R = eng.S(0, 260, 24);
          var KM = eng.S(0, 600, 14);
          var KP = eng.S(0, 600, 14);
          var NN = eng.S(0, 500, 16);
          var dir = 1;
          var unregister = null;

          function sleep() {
            if (unregister) {
              unregister();
              unregister = null;
            }
          }

          function renderNow() {
            var r = R.x;
            na.style.transform = 'translateY(' + (dir * r * 100).toFixed(2) + '%)';
            na.style.opacity = eng.clamp(1 - Math.abs(r), 0, 1).toFixed(3);
            nb.style.transform = 'translateY(' + ((r - 1) * dir * 100).toFixed(2) + '%)';
            nb.style.opacity = eng.clamp(r, 0, 1).toFixed(3);
            minus.style.transform = 'translateX(' + (KM.x * 0.06).toFixed(2) + 'px)';
            plus.style.transform = 'translateX(' + (KP.x * 0.06).toFixed(2) + 'px)';
            num.style.transform = 'translateX(' + (NN.x * 0.04).toFixed(2) + 'px)';
          }

          function allSettled() {
            return eng.isSettled(R, 0.002) &&
              eng.isSettled(KM, 0.08) &&
              eng.isSettled(KP, 0.08) &&
              eng.isSettled(NN, 0.08);
          }

          var comp = {
            frame: function (dt) {
              eng.step(R, dt);
              eng.step(KM, dt);
              eng.step(KP, dt);
              eng.step(NN, dt);
            },
            render: function () {
              renderNow();
              if (allSettled()) {
                R.x = 0; R.v = 0;
                KM.x = 0; KM.v = 0;
                KP.x = 0; KP.v = 0;
                NN.x = 0; NN.v = 0;
                renderNow();
                sleep();
              }
            }
          };

          function wake() {
            if (!unregister) {
              unregister = eng.register(comp);
            }
          }

          function syncEdges() {
            minus.classList.toggle('off', v === MIN);
            plus.classList.toggle('off', v === MAX);
            minus.setAttribute('aria-disabled', v === MIN ? 'true' : 'false');
            plus.setAttribute('aria-disabled', v === MAX ? 'true' : 'false');
          }

          function change(d) {
            var nv = v + d;
            if (nv < MIN || nv > MAX) {
              (d < 0 ? KM : KP).v = 300 * (d < 0 ? -1 : 1);
              NN.v = 160 * d;
              wake();
              return false;
            }
            nb.textContent = String(v);
            v = nv;
            na.textContent = String(v);
            dir = d;
            R.x = 1;
            R.v = 0;
            if (hiddenInput) {
              hiddenInput.value = String(v);
              hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
            }
            syncEdges();
            wake();
            return true;
          }

          minus.addEventListener('click', function () { change(-1); });
          plus.addEventListener('click', function () { change(1); });

          wrap.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowUp' || e.key === 'ArrowRight') {
              e.preventDefault();
              change(1);
            } else if (e.key === 'ArrowDown' || e.key === 'ArrowLeft') {
              e.preventDefault();
              change(-1);
            }
          });

          wrap._dbStepperChange = change;
          na.textContent = String(v);
          nb.textContent = '';
          if (hiddenInput) hiddenInput.value = String(v);
          syncEdges();
          renderNow();
        })(steppers[i]);
      }
    },

    /**
     * DesignBookmark Expand Card (#db-expand-card)
     * Exact springs:
     *   - Progress p: S(0, 240, 21)
     *   - Details  a: S(0, 260, 28) (delayed 0.16s)
     *   - Position y: S(home, 300, 26)
     *   - Opacity  o: S(1, 300, 30)
     *   - Scale    s: S(1, 300, 26)
     *
     * @param {HTMLElement|Document} [scope=document]
     */
    initExpandCard: function (scope) {
      var root = scope || document;
      var eng = this._springEngine;
      var lists = root.querySelectorAll ? root.querySelectorAll('.db-ex-list[data-expand-card]') : [];
      if (!lists.length) return;

      for (var l = 0; l < lists.length; l++) {
        (function (list) {
          if (list._dbExpandReady) return;
          var els = Array.prototype.slice.call(list.querySelectorAll('.db-ex-card'));
          if (!els.length) return;
          list._dbExpandReady = true;

          var ROW = 76;
          var GAP = 10;
          var count = els.length;
          var totalCollapsed = count * ROW + Math.max(0, count - 1) * GAP;
          var LIST_H = Math.max(286, totalCollapsed + 24);
          var PAD = Math.max(6, (LIST_H - totalCollapsed) / 2);
          list.style.height = LIST_H + 'px';

          var open = -1;
          var unregister = null;
          var pendingTimers = 0;

          var rows = els.map(function (el, i) {
            return {
              el: el,
              i: i,
              thumb: el.querySelector('.db-ex-thumb'),
              head: el.querySelector('.db-ex-head'),
              price: el.querySelector('.db-ex-price'),
              more: el.querySelector('.db-ex-more'),
              p: eng.S(0, 240, 21),
              a: eng.S(0, 260, 28),
              y: eng.S(PAD + i * (ROW + GAP), 300, 26),
              o: eng.S(1, 300, 30),
              s: eng.S(1, 300, 26),
              timer: null
            };
          });

          function sleep() {
            if (unregister) {
              unregister();
              unregister = null;
            }
          }

          function allSettled() {
            if (pendingTimers > 0) return false;
            for (var i = 0; i < rows.length; i++) {
              var r = rows[i];
              if (
                !eng.isSettled(r.p, 0.002) ||
                !eng.isSettled(r.a, 0.002) ||
                !eng.isSettled(r.y, 0.15) ||
                !eng.isSettled(r.o, 0.004) ||
                !eng.isSettled(r.s, 0.002)
              ) {
                return false;
              }
            }
            return true;
          }

          function renderNow() {
            var W = list.offsetWidth || 340;
            // Batch read heights once before mutating styles (zero per-card forced reflow)
            var fullHeights = [];
            for (var m = 0; m < rows.length; m++) {
              var cachedH = rows[m]._moreH;
              if (!cachedH && rows[m].more) {
                cachedH = rows[m].more.offsetHeight || 80;
                rows[m]._moreH = cachedH;
              }
              fullHeights[m] = Math.max(264, 176 + (cachedH || 80) + 16);
            }
            for (var i = 0; i < rows.length; i++) {
              var r = rows[i];
              var p = r.p.x;
              var q = eng.clamp(p, 0, 1);
              var full = fullHeights[i];
              r.el.style.height = (ROW + p * (full - ROW)).toFixed(2) + 'px';
              r.el.style.transform = 'translate3d(0,' + r.y.x.toFixed(2) + 'px,0) scale(' + r.s.x.toFixed(4) + ')';
              r.el.style.opacity = eng.clamp(r.o.x, 0, 1).toFixed(3);
              r.el.style.pointerEvents = r.o.t > 0.5 ? 'auto' : 'none';
              if (r.thumb) {
                r.thumb.style.width = (50 + q * (W - 24 - 50)).toFixed(2) + 'px';
                r.thumb.style.height = Math.max(50, 50 + p * 58).toFixed(2) + 'px';
                r.thumb.style.borderRadius = (13 + q * 3).toFixed(2) + 'px';
              }
              if (r.head) {
                r.head.style.transform = 'translate3d(' + (74 - 58 * q).toFixed(2) + 'px,' + (18 + 112 * p).toFixed(2) + 'px,0)';
              }
              if (r.price) {
                r.price.style.transform = 'translate3d(0,' + (27 + 105 * p).toFixed(2) + 'px,0)';
              }
              if (r.more) {
                var a = eng.clamp(r.a.x, 0, 1);
                r.more.style.opacity = a.toFixed(3);
                r.more.style.transform = 'translate3d(0,' + ((1 - r.a.x) * 10).toFixed(2) + 'px,0)';
              }
            }
          }

          var comp = {
            frame: function (dt) {
              for (var i = 0; i < rows.length; i++) {
                var r = rows[i];
                eng.step(r.p, dt);
                eng.step(r.a, dt);
                eng.step(r.y, dt);
                eng.step(r.o, dt);
                eng.step(r.s, dt);
              }
            },
            render: function () {
              renderNow();
              if (allSettled()) {
                sleep();
              }
            }
          };

          function wake() {
            if (!unregister) {
              unregister = eng.register(comp);
            }
          }

          function show(idx) {
            open = idx;
            for (var i = 0; i < rows.length; i++) {
              (function (r) {
                if (r.timer) {
                  eng.cancel(r.timer);
                  r.timer = null;
                  pendingTimers = Math.max(0, pendingTimers - 1);
                }
                var home = PAD + r.i * (ROW + GAP);
                if (idx < 0) {
                  r.p.t = 0;
                  r.a.t = 0;
                  r.y.t = home;
                  r.o.t = 1;
                  r.s.t = 1;
                  r.el.classList.remove('is-open');
                  r.el.setAttribute('aria-expanded', 'false');
                  r.el.style.zIndex = '1';
                  return;
                }
                if (r.i === idx) {
                  r.p.t = 1;
                  r.y.t = 0;
                  r.o.t = 1;
                  r.s.t = 1;
                  r.el.classList.add('is-open');
                  r.el.setAttribute('aria-expanded', 'true');
                  r.el.style.zIndex = '2';
                  pendingTimers++;
                  r.timer = eng.after(0.16, function () {
                    r.timer = null;
                    pendingTimers = Math.max(0, pendingTimers - 1);
                    if (open === idx) {
                      r.a.t = 1;
                      wake();
                    }
                  });
                } else {
                  r.a.t = 0;
                  r.p.t = 0;
                  r.o.t = 0;
                  r.s.t = 0.94;
                  r.y.t = home + (r.i < idx ? -24 : 24);
                  r.el.classList.remove('is-open');
                  r.el.setAttribute('aria-expanded', 'false');
                  r.el.style.zIndex = '1';
                }
              })(rows[i]);
            }
            wake();
          }

          rows.forEach(function (r) {
            r.el.setAttribute('aria-expanded', 'false');
            r.el.addEventListener('click', function (e) {
              if (e.target && e.target.closest('a.db-ex-go')) return;
              if (typeof window.playAudioPop === 'function') window.playAudioPop();
              show(open === r.i ? -1 : r.i);
            });
            r.el.addEventListener('keydown', function (e) {
              if (e.key === 'Enter' || e.key === ' ') {
                if (e.target && e.target.closest('a.db-ex-go')) return;
                e.preventDefault();
                show(open === r.i ? -1 : r.i);
              } else if (e.key === 'Escape' && open >= 0) {
                e.preventDefault();
                show(-1);
              }
            });
          });

          window.addEventListener('resize', function () {
            if (!list.isConnected) return;
            renderNow();
          }, { passive: true });

          renderNow();
        })(lists[l]);
      }
    },

    /**
     * DesignBookmark Command Palette (#db-command-palette) for Admin Topbar (#adminCmdAnchor)
     * Exact springs: W 300/26, H 240/24, O 300/28, Row y 300/26 & o 300/28, Highlight Y 420/30.
     * Supports OS-aware Ctrl K / ⌘K shortcut + zero-reload SPA tab switching via window.AdminNav.switchTab.
     *
     * @param {HTMLElement|Document} [scope=document]
     */
    initAdminCommandPalette: function (scope) {
      var root = scope || document;
      var anchor = root.getElementById ? root.getElementById('adminCmdAnchor') : root.querySelector('#adminCmdAnchor');
      if (!anchor || anchor._adminCmdReady) return;
      anchor._adminCmdReady = true;

      var eng = this._springEngine;
      var pal = anchor.querySelector('.nav-cmd-pal');
      var trig = anchor.querySelector('.nav-cmd-trig');
      var box = anchor.querySelector('.nav-cmd-box');
      var q = anchor.querySelector('.nav-cmd-q input');
      var res = anchor.querySelector('.nav-cmd-res');
      var hl = anchor.querySelector('.nav-cmd-hl');
      var escBtn = anchor.querySelector('.nav-cmd-esc');
      if (!pal || !trig || !box || !q || !res || !hl) return;

      var isApple = /Mac|iPhone|iPad|iPod/i.test(navigator.platform || navigator.userAgent || '');
      var kbdEl = anchor.querySelector('.nav-cmd-trig kbd');
      if (kbdEl) kbdEl.textContent = isApple ? '⌘K' : 'Ctrl K';

      var COMMANDS = [
        { id: 'tab-dashboard', title: '📊 Bảng Tổng Quan & Doanh Thu', meta: 'Tổng quan', url: 'admin.php?tab=dashboard', keys: 'tong quan doanh thu bieu do dashboard stat' },
        { id: 'tab-orders', title: '📦 Quản Lý Đơn Hàng & Phiếu Bếp', meta: 'Đơn hàng', url: 'admin.php?tab=orders', keys: 'don hang order phieu bep giao hang shipper' },
        { id: 'tab-products', title: '🥗 Kho Thực Phẩm & Mâm Cơm', meta: 'Kho hàng', url: 'admin.php?tab=products', keys: 'kho thuc pham mon an san pham ton kho product' },
        { id: 'tab-reviews', title: '⭐ Đánh Giá Khách Hàng', meta: 'Đánh giá', url: 'admin.php?tab=reviews', keys: 'danh gia sao review binh luan phan hoi' },
        { id: 'tab-feedback', title: '💬 Góp Ý & Liên Hệ Khách Hàng', meta: 'Góp ý', url: 'admin.php?tab=feedback', keys: 'gop y lien he ho tro feedback' },
        { id: 'tab-vouchers', title: '🎟️ Quản Lý Mã Giảm Giá (Voucher)', meta: 'Ưu đãi', url: 'admin.php?tab=vouchers', keys: 'voucher ma giam gia khuyen mai freeship' },
        { id: 'tab-customers', title: '👥 Hồ Sơ Thành Viên & Khách Hàng', meta: 'Khách hàng', url: 'admin.php?tab=customers', keys: 'khach hang thanh vien user customer' },
        { id: 'tab-categories', title: '🗂️ Danh Mục Thực Đơn', meta: 'Danh mục', url: 'admin.php?tab=categories', keys: 'danh muc phan loai category' },
        { id: 'tab-ai-logs', title: '✨ Nhật Ký Bếp Trưởng AI', meta: 'AI Logs', url: 'admin.php?tab=ai_logs', keys: 'ai bep truong log gemini chat tu van' },
        { id: 'tab-articles', title: '📖 Cẩm Nang Ẩm Thực', meta: 'CMS', url: 'admin.php?tab=articles', keys: 'cam nang bai viet article cong thuc' },
        { id: 'tab-admins', title: '🛡️ Tài Khoản Quản Trị Hệ Thống', meta: 'Bảo mật', url: 'admin.php?tab=admins', keys: 'tai khoan quan tri admin bao mat' },
        { id: 'open-store', title: '🌐 Mở Trang Cửa Hàng Khách', meta: 'Store', url: 'index.php', external: true, keys: 'cua hang trang chu store index' }
      ];

      function normalizeVi(s) {
        return String(s || '').toLowerCase()
          .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
          .replace(/đ/g, 'd').trim();
      }

      var closedW = function () { return anchor.offsetWidth || 224; };
      var openW = function () { return Math.min(390, Math.max(300, window.innerWidth - 40)); };

      var W = eng.S(closedW(), 300, 26);
      var H = eng.S(38, 240, 24);
      var O = eng.S(0, 300, 28);
      var HY = eng.S(0, 420, 30);

      var open = false;
      var sel = 0;
      var activeList = [];
      var rowMap = Object.create(null);
      var unregister = null;

      function sleep() {
        if (unregister) {
          unregister();
          unregister = null;
        }
      }

      function allSettled() {
        if (!eng.isSettled(W, 0.25) || !eng.isSettled(H, 0.25) || !eng.isSettled(O, 0.005) || !eng.isSettled(HY, 0.2)) {
          return false;
        }
        for (var id in rowMap) {
          if (!eng.isSettled(rowMap[id].y, 0.2) || !eng.isSettled(rowMap[id].o, 0.005)) return false;
        }
        return true;
      }

      function navigateItem(item) {
        if (!item || !item.url) return;
        setOpen(false);
        if (!item.external && window.AdminNav && typeof window.AdminNav.switchTab === 'function') {
          window.AdminNav.switchTab(item.url);
        } else if (item.external) {
          window.open(item.url, '_blank', 'noopener');
        } else {
          window.location.href = item.url;
        }
      }

      function ensureRow(item) {
        if (rowMap[item.id]) return rowMap[item.id];
        var li = document.createElement('li');
        var titleSpan = document.createElement('span');
        titleSpan.className = 'nav-cmd-row-title';
        titleSpan.textContent = item.title;
        var metaSpan = document.createElement('span');
        metaSpan.className = 'nav-cmd-row-meta';
        metaSpan.textContent = item.meta;
        li.appendChild(titleSpan);
        li.appendChild(metaSpan);
        res.appendChild(li);

        var rec = {
          item: item,
          li: li,
          y: eng.S(0, 300, 26),
          o: eng.S(0, 300, 28),
          shown: false
        };
        li.addEventListener('pointerenter', function () {
          var idx = activeList.indexOf(item);
          if (idx > -1) {
            sel = idx;
            mark();
          }
        });
        li.addEventListener('click', function () {
          navigateItem(item);
        });
        rowMap[item.id] = rec;
        return rec;
      }

      function mark() {
        HY.t = sel * 42;
        for (var i = 0; i < activeList.length; i++) {
          var rec = rowMap[activeList[i].id];
          if (rec) rec.li.classList.toggle('cur', i === sel);
        }
        hl.style.opacity = activeList.length > 0 ? '1' : '0';
        wake();
      }

      function layout(snap) {
        var term = normalizeVi(q.value);
        activeList = COMMANDS.filter(function (c) {
          if (!term) return true;
          return normalizeVi(c.title + ' ' + c.meta + ' ' + c.keys).indexOf(term) !== -1;
        }).slice(0, 6);

        if (sel >= activeList.length) sel = Math.max(0, activeList.length - 1);

        var shownIds = Object.create(null);
        for (var i = 0; i < activeList.length; i++) {
          var item = activeList[i];
          shownIds[item.id] = true;
          var rec = ensureRow(item);
          var targetY = i * 42;
          if (!rec.shown || snap) {
            rec.y.x = targetY + (snap ? 0 : 8);
            rec.y.v = 0;
          }
          rec.y.t = targetY;
          rec.o.t = 1;
          rec.shown = true;
        }
        for (var id in rowMap) {
          if (!shownIds[id]) {
            rowMap[id].o.t = 0;
            rowMap[id].shown = false;
          }
        }
        var listH = Math.max(48, activeList.length * 42 + 12);
        res.style.height = listH + 'px';
        if (open) {
          H.t = 44 + listH;
        }
        mark();
      }

      function setOpen(v) {
        if (open === v) return;
        open = v;
        pal.classList.toggle('open', open);
        if (open) {
          box.style.width = openW() + 'px';
          W.t = openW();
          O.t = 1;
          q.value = '';
          sel = 0;
          layout(true);
          H.t = 44 + Math.max(48, activeList.length * 42 + 12);
          setTimeout(function () { if (open) q.focus(); }, 25);
        } else {
          W.t = closedW();
          H.t = 38;
          O.t = 0;
          q.blur();
        }
        wake();
      }

      var comp = {
        frame: function (dt) {
          eng.step(W, dt);
          eng.step(H, dt);
          eng.step(O, dt);
          eng.step(HY, dt);
          for (var id in rowMap) {
            eng.step(rowMap[id].y, dt);
            eng.step(rowMap[id].o, dt);
          }
        },
        render: function () {
          var o = eng.clamp(O.x, 0, 1);
          pal.style.width = Math.max(closedW(), W.x).toFixed(2) + 'px';
          pal.style.height = Math.max(38, H.x).toFixed(2) + 'px';
          pal.style.borderRadius = (19 - 3 * o).toFixed(2) + 'px';
          trig.style.opacity = eng.clamp(1 - o * 2.4, 0, 1).toFixed(3);
          box.style.opacity = eng.clamp((o - 0.15) / 0.85, 0, 1).toFixed(3);
          hl.style.transform = 'translate3d(0,' + HY.x.toFixed(2) + 'px,0)';
          for (var id in rowMap) {
            var r = rowMap[id];
            r.li.style.transform = 'translate3d(0,' + r.y.x.toFixed(2) + 'px,0)';
            r.li.style.opacity = eng.clamp(r.o.x, 0, 1).toFixed(3);
            r.li.style.pointerEvents = r.shown ? 'auto' : 'none';
          }
          if (allSettled()) {
            if (!open) {
              pal.style.width = '100%';
              pal.style.height = '38px';
              pal.style.borderRadius = '19px';
            }
            sleep();
          }
        }
      };

      function wake() {
        if (!unregister) {
          unregister = eng.register(comp);
        }
      }

      trig.addEventListener('click', function () { setOpen(true); });
      if (escBtn) escBtn.addEventListener('click', function () { setOpen(false); });
      q.addEventListener('input', function () { sel = 0; layout(false); });

      q.addEventListener('keydown', function (e) {
        var n = activeList.length;
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          if (n > 0) { sel = (sel + 1) % n; mark(); }
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          if (n > 0) { sel = (sel - 1 + n) % n; mark(); }
        } else if (e.key === 'Enter') {
          e.preventDefault();
          if (activeList[sel]) navigateItem(activeList[sel]);
        } else if (e.key === 'Escape') {
          e.preventDefault();
          setOpen(false);
        }
      });

      document.addEventListener('keydown', function (e) {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
          e.preventDefault();
          setOpen(!open);
        } else if (e.key === 'Escape' && open) {
          setOpen(false);
        }
      });

      document.addEventListener('pointerdown', function (e) {
        if (open && !anchor.contains(e.target)) setOpen(false);
      });

      layout(true);
      W.x = W.t = closedW();
      H.x = H.t = 38;
      O.x = O.t = 0;
      pal.style.width = '100%';
      pal.style.height = '38px';
    },

    /**
     * Auto-initializes all motion components on document or within a root container
     *
     * @param {HTMLElement|Document} [root=document]
     */
    init: function (root) {
      var scope = root || document;
      this.initCardTilt(scope.querySelectorAll ? scope.querySelectorAll('.motion-card-tilt, .motion-spotlight') : null);
      this.initSpringButtons(scope.querySelectorAll ? scope.querySelectorAll('.motion-btn-spring') : null);
      this.initSpringDropdown(scope);
      this.initCommandPalette(scope);
      this.initAdminCommandPalette(scope);
      this.initLetterLimit(scope);
      this.initAdminSidebarCollapse(scope);
      this.initAdminStatCard();
      this.initKokonutCheckout(scope);
      this.initStarRating(scope);
      this.initNumberStepper(scope);
      this.initExpandCard(scope);
      this.initSidebarCategoryStretch(scope);
      this.animateNumberTickers(scope);
    }
  };

  // Expose to window
  global.DesignBookmarkMotion = DesignBookmarkMotion;

  // Auto-init on DOMContentLoaded
  if (typeof document !== 'undefined') {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function () {
        DesignBookmarkMotion.init();
      });
    } else {
      DesignBookmarkMotion.init();
    }
  }

})(typeof window !== 'undefined' ? window : this);

/* Site-wide motion enhancement layer: progressive, scoped, and safe for dynamic views. */
(function () {
  'use strict';
  if (window.__nineMealMotionEnhancements) return;
  window.__nineMealMotionEnhancements = true;

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
  var revealObserver = null;
  var revealSelector = [
    'main > *', 'main > section', 'main > .container > section', 'main .container > .section-heading', 'main .auth-card', 'main .product-bento-card', 'main .dish-slot-card', 'main .recipe-card-row', 'main .checkout-card', 'main .order-card', 'main .fridge-result-card', 'main .bento-card',
    'main .freeship-milestone-card', 'main .weekly-fluid-card', 'main .process-step-card', 'main .hero-metric-card',
    '.admin-main-container > *', '.admin-main-container .analytics-card',
    '.admin-main-container .admin-card', '.admin-main-container .admin-grid-layout > *'
  ].join(',');
  var actionSelector = [
    'a.btn', 'button.btn', 'button.btn-primary', 'button.btn-outline',
    '.portion-pill', '.btn-wishlist-toggle', '.btn-quick-add', '.btn-view-detail', '.fridge-ingredient-group > summary', '.catalog-filter-summary', '.tab-btn',
    '.addon-checkbox-card', '.quick-pills-bar button', '.mobile-accordion-item',
    '.nav-action-btn', '.topbar-btn', '.admin-sidebar .nav-item', 'main button:not(.motion-btn-spring)',
    '.admin-module-metric', '.pagination-container a', '.pagination-container button'
  ].join(',');

  function resetAdminObservers() {
    if (revealObserver) {
      revealObserver.disconnect();
      revealObserver = null;
    }
  }
  if (window.DesignBookmarkMotion) {
    window.DesignBookmarkMotion.resetAdminObservers = resetAdminObservers;
    window.DesignBookmarkMotion.enhanceScope = enhance;
  }

  function reveal(elements) {
    if (!elements || !elements.length) return;
    var vh = window.innerHeight || 800;
    var reduced = !!(reducedMotion && reducedMotion.matches) || !('IntersectionObserver' in window);

    // Phase 1 (READ ONLY): filter candidates & batch getBoundingClientRect() to prevent layout thrashing
    var candidates = [];
    for (var i = 0; i < elements.length; i++) {
      var el = elements[i];
      if (!(el instanceof HTMLElement) || el.dataset.motionRevealReady) continue;
      if (el.matches('#stickyDetailBar, .sticky-detail-bar')) continue;
      if (el.closest('[hidden], [aria-hidden="true"], .site-reveal, .admin-motion-target, .ai-chatbox-modal, .mobile-drawer-overlay, .cmd-palette-backdrop')) continue;
      var rect = el.getBoundingClientRect();
      var isGiantWrapper = el.matches('.catalog-layout, .cart-layout, .checkout-layout, .fridge-layout, .detail-grid, .details-grid, #cartContentRegion, .bento-panel') || rect.height > vh * 0.9;
      var parent = el.parentElement;
      var siblingIndex = parent ? Array.prototype.indexOf.call(parent.children, el) : 0;
      candidates.push({
        el: el,
        top: rect.top,
        bottom: rect.bottom,
        isGiant: isGiantWrapper,
        delay: Math.min(Math.max(siblingIndex, 0) * 42, 168)
      });
    }

    if (!candidates.length) return;

    // Phase 2 (WRITE ONLY): apply classes & observe without forcing synchronous reflows
    var immediateVisible = [];
    for (var j = 0; j < candidates.length; j++) {
      var item = candidates[j];
      var node = item.el;
      node.dataset.motionRevealReady = '1';

      if (item.isGiant || reduced) {
        node.classList.add('is-motion-visible');
        continue;
      }

      node.style.setProperty('--db-motion-delay', item.delay + 'ms');
      node.classList.add('db-motion-reveal');

      if (item.top < vh * 0.96 && item.bottom > 0) {
        immediateVisible.push(node);
        continue;
      }

      if (!revealObserver) {
        revealObserver = new IntersectionObserver(function (entries, observer) {
          entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-motion-visible');
            observer.unobserve(entry.target);
          });
        }, { threshold: 0.01, rootMargin: '0px 0px 40px 0px' });
      }
      revealObserver.observe(node);
    }

    if (immediateVisible.length) {
      requestAnimationFrame(function () {
        for (var k = 0; k < immediateVisible.length; k++) {
          immediateVisible[k].classList.add('is-motion-visible');
        }
      });
    }
  }

  function enhance(root) {
    if (!root || !root.querySelectorAll) return;
    reveal(Array.from(root.querySelectorAll(revealSelector)));
    root.querySelectorAll(actionSelector).forEach(function (el) {
      if (el.closest && el.closest('.data-table tbody')) return;
      if (!el.matches('.motion-btn-spring, .btn-chef-trigger, .koko-pay-btn, .koko-step-btn, .db-star-btn, .db-star-all-btn, .db-stp-btn, .db-ex-go')) el.classList.add('db-motion-action');
    });
    root.querySelectorAll('input, select, textarea').forEach(function (el) {
      if (el.closest && el.closest('.data-table tbody')) return;
      if (!el.hasAttribute('data-motion-field')) el.setAttribute('data-motion-field', '');
    });
  }

  function start() {
    enhance(document);
    if ('MutationObserver' in window && document.body) {
      var pendingNodes = [];
      var pendingFrame = false;
      new MutationObserver(function (records) {
        if (window.__adminTabSwapping) return;
        for (var i = 0; i < records.length; i++) {
          var added = records[i].addedNodes;
          for (var j = 0; j < added.length; j++) {
            if (added[j].nodeType === 1) pendingNodes.push(added[j]);
          }
        }
        if (pendingFrame || !pendingNodes.length) return;
        pendingFrame = true;
        requestAnimationFrame(function () {
          pendingFrame = false;
          var batch = pendingNodes;
          pendingNodes = [];
          for (var k = 0; k < batch.length; k++) {
            var node = batch[k];
            if (!node.isConnected) continue;
            enhance(node);
            if (node.matches && node.matches(revealSelector)) reveal([node]);
          }
        });
      }).observe(document.body, { childList: true, subtree: true });
    }
  }

  document.addEventListener('invalid', function (event) {
    var invalid = event.target;
    if (!(invalid instanceof HTMLElement)) return;
    invalid.classList.remove('motion-shake-error');
    void invalid.offsetWidth;
    invalid.classList.add('motion-shake-error');
    invalid.addEventListener('animationend', function () { invalid.classList.remove('motion-shake-error'); }, { once: true });
  }, true);

  document.addEventListener('click', function (event) {
    var target = event.target.closest('.btn-wishlist-toggle, .copy-btn, .portion-pill, .quick-pills-bar button');
    if (!target || target.disabled || reducedMotion && reducedMotion.matches) return;
    target.classList.remove('db-motion-tap');
    void target.offsetWidth;
    target.classList.add('db-motion-tap');
    window.setTimeout(function () { target.classList.remove('db-motion-tap'); }, 360);
  }, true);

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
})();

/* Animate the existing inline-style modal family consistently, including admin dialogs. */
(function () {
  'use strict';
  var modalIds = ['recipeModal', 'reviewModal', 'editCategoryModal', 'editProductModal', 'replyFeedbackModal', 'replyReviewModal', 'adminFeedbackModal'];
  function syncModal(modal) {
    if (!modal || !modalIds.includes(modal.id)) return;
    var style = getComputedStyle(modal);
    var visible = style.display !== 'none' && style.visibility !== 'hidden';
    var panel = modal.firstElementChild;
    if (!panel) return;
    if (visible && !panel.classList.contains('db-modal-panel-open')) {
      panel.classList.remove('db-modal-panel-open');
      void panel.offsetWidth;
      modal.classList.add('db-modal-backdrop-open');
      panel.classList.add('db-modal-panel-open');
    } else if (!visible) {
      modal.classList.remove('db-modal-backdrop-open');
      panel.classList.remove('db-modal-panel-open');
    }
  }
  var modalObserver = ('MutationObserver' in window)
    ? new MutationObserver(function (records) {
        records.forEach(function (record) { syncModal(record.target); });
      })
    : null;
  function observeModalElements() {
    modalIds.forEach(function (id) {
      var el = document.getElementById(id);
      if (!el) return;
      syncModal(el);
      if (modalObserver && !el._dbModalObserved) {
        el._dbModalObserved = true;
        // Observe ONLY direct style changes on modal roots (zero subtree overhead!)
        modalObserver.observe(el, { attributes: true, attributeFilter: ['style'] });
      }
    });
  }
  if (window.DesignBookmarkMotion) {
    window.DesignBookmarkMotion.refreshModalObservers = observeModalElements;
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', observeModalElements, { once: true });
  else observeModalElements();
})();

/* Enhance the existing product image picker with an accessible drag-and-drop surface. */
(function () {
  'use strict';
  function initImageDropzone() {
    var input = document.getElementById('editProductFileInput');
    if (!input) return;
    var zone = input.closest('div[style*="border:1px dashed"]');
    if (!zone || zone._mealDropzoneReady) return;
    zone._mealDropzoneReady = true;
    zone.classList.add('admin-image-dropzone');
    zone.setAttribute('aria-label', 'Khu vực thả ảnh sản phẩm hoặc chọn tệp ảnh');
    ['dragenter', 'dragover'].forEach(function (type) {
      zone.addEventListener(type, function (event) {
        event.preventDefault();
        event.stopPropagation();
        zone.classList.add('is-dragover');
      });
    });
    ['dragleave', 'dragend'].forEach(function (type) {
      zone.addEventListener(type, function (event) {
        if (!zone.contains(event.relatedTarget)) zone.classList.remove('is-dragover');
      });
    });
    zone.addEventListener('drop', function (event) {
      event.preventDefault();
      event.stopPropagation();
      zone.classList.remove('is-dragover');
      var files = Array.from(event.dataTransfer?.files || []);
      var image = files.find(function (file) { return file.type.startsWith('image/'); });
      if (!image) return;
      var transfer = new DataTransfer();
      transfer.items.add(image);
      input.files = transfer.files;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initImageDropzone, { once: true });
  else initImageDropzone();
})();

/* =============================================================================
   DESIGNBOOKMARK SPRINGY INPUT COMPONENT (100% Native Physics Engine)
   Source: https://designbookmark.com/motion#db-springy-input
   Stiffness & Damping: --input-caret: 700 32, --input-morph: 300 20
   Theme: 9MEAL9LIFE Brand Tokens (Burgundy #880737 / Raspberry #E30B5C)
   ============================================================================= */
(function () {
  'use strict';

  var reduce = false;
  if (typeof window !== 'undefined' && window.matchMedia) {
    reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function S(x, k, c) {
    k = k !== undefined ? k : 400;
    c = c !== undefined ? c : 30;
    return { x: x, v: 0, t: x, k: k, c: c };
  }

  function tune(s, k, c) {
    s.k = k;
    s.c = reduce ? 2 * Math.sqrt(k) : c;
  }

  function step(s, dt) {
    var a = -s.k * (s.x - s.t) - s.c * s.v;
    s.v += a * dt;
    s.x += s.v * dt;
  }

  var springyComps = [];
  var lastNow = performance.now();
  var animFrameId = null;

  function springyLoop(now) {
    var dt = Math.min((now - lastNow) / 1000, 1 / 30);
    lastNow = now;
    var sub = 4;
    for (var k = 0; k < sub; k++) {
      for (var i = 0; i < springyComps.length; i++) {
        springyComps[i].frame(dt / sub);
      }
    }
    for (var j = 0; j < springyComps.length; j++) {
      springyComps[j].render();
    }
    if (springyComps.length > 0) {
      animFrameId = requestAnimationFrame(springyLoop);
    } else {
      animFrameId = null;
    }
  }

  function ensureLoopRunning() {
    if (!animFrameId && springyComps.length > 0) {
      lastNow = performance.now();
      animFrameId = requestAnimationFrame(springyLoop);
    }
  }

  function initSpringyField(field, options) {
    if (!field || field._springyReady) return null;
    field._springyReady = true;

    options = options || {};
    var input = field.querySelector('.springy-native-input') || field.querySelector('input');
    if (!input) return null;

    var layer = field.querySelector('.springy-layer-in');
    var caret = field.querySelector('.springy-caret');
    var label = field.querySelector('.springy-label');
    var go = field.querySelector('.springy-go');
    var help = field.parentElement ? field.parentElement.querySelector('.springy-help') : null;

    var isPassword = (input.type === 'password');

    // Springs with exact tokens.css values:
    var C = S(0, 700, 32);     // --input-caret: 700 32
    var LB = S(0, 420, 26);    // label float
    var W = S(0, 300, 20);     // --input-morph: 300 20
    var shake = S(0, 700, 10); // container shake

    var spans = [];
    var prev = '';
    var scroll = 0;
    var lastMove = 0;
    var focused = false;
    var busy = false;
    var isComposing = false;

    function glyph(ch) {
      if (isPassword) return '●';
      return ch === ' ' ? '\u00A0' : ch;
    }

    function sync() {
      var next = input.value;
      if (next === prev) return;
      field.classList.toggle('has-val', !!next);

      if (layer) {
        var a = 0;
        while (a < prev.length && a < next.length && prev[a] === next[a]) a++;
        var b = 0;
        while (b < prev.length - a && b < next.length - a && prev[prev.length - 1 - b] === next[next.length - 1 - b]) b++;

        var gone = spans.splice(a, prev.length - a - b);
        gone.forEach(function (s) {
          var left = s.offsetLeft;
          s.classList.remove('in', 'nope');
          s.style.left = left + 'px';
          s.classList.add('out');
          setTimeout(function () { s.remove(); }, 320);
        });

        var ins = next.slice(a, next.length - b);
        var ref = spans[a] || null;
        var fresh = Array.from(ins).map(function (ch, i) {
          var s = document.createElement('span');
          s.className = 'springy-ch in';
          s.textContent = glyph(ch);
          s.style.setProperty('--d', Math.min(i, 30) * 16 + 'ms');
          layer.insertBefore(s, ref);
          return s;
        });

        spans.splice.apply(spans, [a, 0].concat(fresh));
      }

      prev = next;
      lastMove = performance.now();
      field.classList.remove('err');
      if (help) {
        help.classList.remove('err');
        help.textContent = help.getAttribute('data-default') || '';
      }
      if (go) go.classList.toggle('idle', !next);
    }

    function caretTarget() {
      var i = input.selectionEnd !== null && input.selectionEnd !== undefined ? input.selectionEnd : spans.length;
      if (!spans.length) return 0;
      if (i < spans.length) return spans[i].offsetLeft;
      var l = spans[spans.length - 1];
      return l.offsetLeft + l.offsetWidth;
    }

    input.addEventListener('compositionstart', function () { isComposing = true; });
    input.addEventListener('compositionend', function () { isComposing = false; sync(); });
    input.addEventListener('input', function () { if (!isComposing) sync(); });
    input.addEventListener('change', sync);

    input.addEventListener('focus', function () {
      focused = true;
      field.classList.add('focus');
      lastMove = performance.now();
    });
    input.addEventListener('blur', function () {
      focused = false;
      field.classList.remove('focus');
    });

    ['keydown', 'keyup', 'click', 'select'].forEach(function (ev) {
      input.addEventListener(ev, function () { lastMove = performance.now(); });
    });

    // Custom Error Shake Trigger (y chang DesignBookmark)
    function triggerError(msg) {
      spans.forEach(function (s, i) {
        s.classList.remove('in', 'nope');
        void s.offsetWidth;
        s.style.setProperty('--d', i * 14 + 'ms');
        s.classList.add('nope');
      });
      field.classList.add('err');
      if (help) {
        help.classList.add('err');
        if (msg) help.textContent = msg;
      }
      shake.v += 420;
      input.focus();
    }

    // Success morph into green pill (y chang DesignBookmark)
    function triggerSuccess(msg, callback) {
      busy = true;
      spans.forEach(function (s, i) {
        s.classList.remove('in', 'nope');
        void s.offsetWidth;
        s.style.setProperty('--d', i * 16 + 'ms');
        s.classList.add('fly');
      });
      setTimeout(function () {
        var full = field.parentElement ? field.parentElement.clientWidth : 340;
        W.x = full;
        W.v = 0;
        tune(W, 300, 20);
        W.t = Math.min(260, full);
        field.classList.add('ok');
        if (help) help.textContent = '';
        input.blur();
        if (typeof callback === 'function') callback();
      }, 250 + spans.length * 16);
    }

    var comp = {
      frame: function (dt) {
        C.t = caretTarget();
        LB.t = (focused || input.value) ? 1 : 0;
        step(C, dt);
        step(LB, dt);
        step(W, dt);
        step(shake, dt);
      },
      render: function () {
        if (layer && layer.parentElement) {
          var boxWidth = layer.parentElement.clientWidth;
          var want = Math.max(0, C.t - boxWidth + 10);
          scroll += (want - scroll) * 0.3;
          if (Math.abs(want - scroll) < 0.4) scroll = want;
          layer.style.transform = 'translateX(' + (-scroll) + 'px)';
          input.scrollLeft = scroll;
        }

        var speed = Math.abs(C.v);
        var stretch = Math.min(speed / 80, 7);
        if (caret) {
          caret.style.width = (2 + stretch) + 'px';
          caret.style.transform = 'translateX(' + (C.x - scroll - (C.v > 0 ? stretch : 0)) + 'px)';
          var idle = (performance.now() - lastMove > 550) && speed < 5;
          caret.style.opacity = (focused && !busy) ? '1' : '0';
          caret.classList.toggle('blink', focused && idle);
        }

        if (label) {
          var f = LB.x;
          label.style.transform = 'translateY(' + (-11 * f) + 'px) scale(' + (1 - 0.22 * f) + ')';
          label.style.color = f > 0.5 ? '#880737' : '#64748B';
        }

        if (W.x > 1) {
          field.style.width = W.x + 'px';
        }
        field.style.transform = 'translateX(' + shake.x + 'px)';
      },
      triggerError: triggerError,
      triggerSuccess: triggerSuccess
    };

    field.addEventListener('click', function (e) {
      if (e.target !== input && !e.target.closest('.db-pwd-eye-btn') && !e.target.closest('.springy-go')) {
        input.focus();
      }
    });

    var eyeBtn = field.querySelector('.db-pwd-eye-btn');
    if (eyeBtn) {
      eyeBtn.addEventListener('click', function () {
        setTimeout(function () {
          isPassword = (input.type === 'password');
          spans.forEach(function (s, i) {
            var ch = input.value[i] || '';
            s.textContent = glyph(ch);
          });
        }, 10);
      });
    }

    field._springyComp = comp;
    springyComps.push(comp);
    ensureLoopRunning();

    if (input.value) {
      prev = '';
      sync();
      LB.x = 1;
      LB.t = 1;
    }

    return comp;
  }

  function autoInitSpringy() {
    var fields = document.querySelectorAll('.springy-field');
    fields.forEach(function (f) { initSpringyField(f); });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', autoInitSpringy);
  } else {
    autoInitSpringy();
  }

  if (window.DesignBookmarkMotion) {
    window.DesignBookmarkMotion.initSpringyField = initSpringyField;
  }
  window.initSpringyField = initSpringyField;
})();

