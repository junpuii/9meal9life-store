/**
 * 9MEAL9LIFE - Master Liquid Bento Motion Engine 2026
 * Ultra-optimized 60fps/120fps IntersectionObserver Counter Ticker
 * Bento Spotlight Hover via requestAnimationFrame & CSS Custom Properties
 * 100% Zero-Lag, Off-screen Throttling & Passive Listeners
 */

(function() {
  'use strict';

  // Natural exponential easing curve (Smooth deceleration)
  function easeOutExpo(x) {
    return x === 1 ? 1 : 1 - Math.pow(2, -10 * x);
  }

  function formatMoneyVN(num) {
    return Math.round(num).toLocaleString('vi-VN') + ' đ';
  }

  function formatNumberVN(num) {
    return Math.round(num).toLocaleString('vi-VN');
  }

  function animateCounter(el) {
    if (el._bentoAnimated) return;
    el._bentoAnimated = true;

    const targetStr = el.getAttribute('data-counter-target') || '0';
    const target = parseFloat(targetStr);
    if (isNaN(target) || target <= 0) return;

    const isCurrency = el.getAttribute('data-counter-type') === 'currency';

    // Nếu có Mechanical Odometer và là thẻ doanh thu Hero, lăn số cơ học 100% GPU
    if (typeof window.animateOdometer === 'function' && (el.classList.contains('bento-counter-huge') || el.hasAttribute('data-odometer'))) {
      window.animateOdometer(el, target, { isCurrency: isCurrency, formatVN: true, suffix: isCurrency ? 'đ' : '' });
      return;
    }

    const duration = 1100; // ms - snappy, natural, lightweight
    const startTime = performance.now();

    function tick(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const easedProgress = easeOutExpo(progress);
      const currentVal = easedProgress * target;

      if (isCurrency) {
        el.textContent = formatMoneyVN(currentVal);
      } else {
        el.textContent = formatNumberVN(currentVal);
      }

      if (progress < 1) {
        requestAnimationFrame(tick);
      } else {
        el.textContent = isCurrency ? formatMoneyVN(target) : formatNumberVN(target);
      }
    }

    requestAnimationFrame(tick);
  }

  let _counterObserver = null;
  function initBentoCounters(force = false) {
    if (_counterObserver) {
      _counterObserver.disconnect();
      _counterObserver = null;
    }
    if (force) {
      document.querySelectorAll('.stat-counter-val').forEach(el => { el._bentoAnimated = false; });
    }
    const counterEls = document.querySelectorAll('.stat-counter-val');
    if (!counterEls.length) return;

    if ('IntersectionObserver' in window) {
      _counterObserver = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.15 });

      counterEls.forEach(el => {
        if (!el._bentoAnimated) {
          _counterObserver.observe(el);
        }
      });
    } else {
      counterEls.forEach(el => animateCounter(el));
    }
  }

  // =========================================================================
  // PURE CSS HOVER TRANSITIONS (0% CPU, 0 MouseMove Listeners)
  // =========================================================================
  function initBentoSpotlight() {
    // Pure CSS :hover transitions replace JavaScript mousemove spotlight completely.
  }

  // =========================================================================
  // CHART.JS ADVANCED DATA VISUALIZATION ENGINE (GLOBAL, TAB-PERSISTENT)
  // =========================================================================
  function destroyAdminDashboardCharts() {
    if (window.revenueChart && typeof window.revenueChart.destroy === 'function') {
      try { window.revenueChart.destroy(); } catch (e) {}
      window.revenueChart = null;
    }
    if (window.categoryChart && typeof window.categoryChart.destroy === 'function') {
      try { window.categoryChart.destroy(); } catch (e) {}
      window.categoryChart = null;
    }
    const canvasRev = document.getElementById('revenueTrendChart');
    if (canvasRev && typeof Chart !== 'undefined' && typeof Chart.getChart === 'function') {
      const c = Chart.getChart(canvasRev);
      if (c) try { c.destroy(); } catch (e) {}
    }
    const canvasDonut = document.getElementById('categoryDonutChart');
    if (canvasDonut && typeof Chart !== 'undefined' && typeof Chart.getChart === 'function') {
      const c = Chart.getChart(canvasDonut);
      if (c) try { c.destroy(); } catch (e) {}
    }
  }

  let _chartInitDebounce = null;
  function initAdminDashboardCharts(payload) {
    if (payload && typeof payload === 'object') {
      window.analyticsData = payload;
    } else {
      const payloadEl = document.getElementById('adminAnalyticsPayload');
      if (payloadEl) {
        try {
          window.analyticsData = JSON.parse(payloadEl.textContent);
        } catch (e) {}
      }
    }

    if (_chartInitDebounce) clearTimeout(_chartInitDebounce);
    _chartInitDebounce = setTimeout(() => {
      _doInitAdminDashboardCharts(payload);
    }, 20);
  }

  function _doInitAdminDashboardCharts(payload) {
    const canvasRevenue = document.getElementById('revenueTrendChart');
    const canvasDonut = document.getElementById('categoryDonutChart');

    // Nếu không có canvas (đang ở tab khác), thoát an toàn
    if (!canvasRevenue && !canvasDonut) return;

    // Tự động tải thư viện Chart.js nếu chưa có
    if (typeof Chart === 'undefined') {
      if (!window._chartJsLoading) {
        window._chartJsLoading = true;
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
        script.onload = () => {
          window._chartJsLoading = false;
          initAdminDashboardCharts(payload);
        };
        script.onerror = () => {
          window._chartJsLoading = false;
          console.error('Không thể tải thư viện Chart.js từ CDN');
        };
        document.head.appendChild(script);
      }
      return;
    }

    const analyticsData = window.analyticsData;
    if (!analyticsData || !analyticsData.timeline) return;

    destroyAdminDashboardCharts();

    // Smart Date Range Fallback: Tự động chọn mốc có dữ liệu (14 hoặc 30 ngày) nếu 7 ngày không có đơn
    let initialDays = 7;
    if (analyticsData.defaultDays) {
      initialDays = Number(analyticsData.defaultDays);
    } else if (analyticsData.soldByRange) {
      const sold7 = Number(analyticsData.soldByRange['7'] ?? analyticsData.soldByRange[7] ?? 0);
      const sold14 = Number(analyticsData.soldByRange['14'] ?? analyticsData.soldByRange[14] ?? 0);
      const sold30 = Number(analyticsData.soldByRange['30'] ?? analyticsData.soldByRange[30] ?? 0);
      if (sold7 === 0) {
        if (sold14 > 0) {
          initialDays = 14;
        } else if (sold30 > 0) {
          initialDays = 30;
        }
      }
    }

    const compactChartRendering =
      window.innerWidth <= 768 ||
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. REVENUE & ORDERS SPLINE AREA CHART
    if (canvasRevenue) {
      const ctx = canvasRevenue.getContext('2d');
      let gradientFill = ctx.createLinearGradient(0, 0, 0, 310);
      gradientFill.addColorStop(0, 'rgba(227, 11, 92, 0.22)');
      gradientFill.addColorStop(0.65, 'rgba(227, 11, 92, 0.04)');
      gradientFill.addColorStop(1, 'rgba(227, 11, 92, 0.0)');

      const initialData = analyticsData.timeline.slice(-initialDays);

      window.revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: initialData.map(d => d.date),
          datasets: [
            {
              label: 'Doanh Thu (VNĐ)',
              data: initialData.map(d => d.revenue),
              borderColor: '#E30B5C',
              backgroundColor: gradientFill,
              fill: true,
              tension: 0.42,
              borderWidth: 3,
              pointRadius: 4,
              pointHoverRadius: 8,
              pointBackgroundColor: '#FFFFFF',
              pointBorderColor: '#E30B5C',
              pointBorderWidth: 2.5,
              yAxisID: 'y'
            },
            {
              label: 'Số Đơn Hàng',
              data: initialData.map(d => d.orders),
              borderColor: '#0BE392',
              backgroundColor: 'transparent',
              borderDash: [5, 5],
              tension: 0.3,
              borderWidth: 2,
              pointRadius: 2,
              pointHoverRadius: 6,
              pointBackgroundColor: '#0BE392',
              yAxisID: 'y1'
            }
          ]
        },
        options: {
          responsive: true,
          resizeDelay: 120,
          maintainAspectRatio: false,
          animation: compactChartRendering ? false : undefined,
          devicePixelRatio: Math.min(window.devicePixelRatio || 1, 1.5),
          interaction: {
            mode: 'index',
            intersect: false
          },
          plugins: {
            legend: {
              display: true,
              position: 'top',
              align: 'end',
              labels: {
                boxWidth: 12,
                boxHeight: 12,
                usePointStyle: true,
                pointStyle: 'circle',
                font: {
                  family: "'Plus Jakarta Sans', sans-serif",
                  size: 12,
                  weight: '600'
                },
                color: '#475569'
              }
            },
            tooltip: {
              backgroundColor: '#2D0212',
              titleColor: '#FFFFFF',
              bodyColor: '#F8FAFC',
              padding: 12,
              cornerRadius: 10,
              displayColors: true,
              boxPadding: 4,
              callbacks: {
                label: function(context) {
                  if (context.datasetIndex === 0) {
                    return ' Doanh Thu: ' + new Intl.NumberFormat('vi-VN').format(context.raw) + ' ₫';
                  } else {
                    return ' Số Đơn Hàng: ' + context.raw + ' đơn';
                  }
                }
              }
            }
          },
          scales: {
            x: {
              grid: { display: false },
              ticks: {
                font: {
                  family: "'Plus Jakarta Sans', sans-serif",
                  size: 11.5,
                  weight: '600'
                },
                color: '#94A3B8'
              }
            },
            y: {
              type: 'linear',
              display: true,
              position: 'left',
              grid: { color: 'rgba(226, 232, 240, 0.6)' },
              ticks: {
                font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                color: '#94A3B8',
                callback: function(value) {
                  if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                  if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                  return value;
                }
              }
            },
            y1: {
              type: 'linear',
              display: false,
              position: 'right',
              grid: { drawOnChartArea: false }
            }
          }
        }
      });
    }

    // 2. CATEGORY SHARE DONUT CHART
    if (canvasDonut && analyticsData.categories && analyticsData.categories.length > 0) {
      const donutCtx = canvasDonut.getContext('2d');
      const categories = analyticsData.categories;
      const catLabels = categories.map(c => c.TenDM);
      const catData = categories.map(c => c.TongSoLuong);
      const catColors = ['#880737', '#E30B5C', '#0BE392', '#F59E0B', '#3B82F6'];

      window.categoryChart = new Chart(donutCtx, {
        type: 'doughnut',
        data: {
          labels: catLabels,
          datasets: [{
            data: catData,
            backgroundColor: catColors.slice(0, catLabels.length),
            borderWidth: 2,
            borderColor: '#FFFFFF',
            hoverOffset: 6
          }]
        },
        options: {
          responsive: true,
          resizeDelay: 120,
          maintainAspectRatio: false,
          animation: compactChartRendering ? false : undefined,
          devicePixelRatio: Math.min(window.devicePixelRatio || 1, 1.5),
          cutout: '76%',
          plugins: {
            legend: { display: false },
            tooltip: { enabled: false }
          }
        }
      });

      window._renderDonutLegend = function(catRows) {
        const legendContainer = document.getElementById('categoryLegendContainer');
        if (!legendContainer) return;
        if (!catRows || !catRows.length) {
          legendContainer.innerHTML = '<div style="text-align:center;color:#94A3B8;font-size:12.5px;padding:14px">Chưa có đơn hàng trong khung thời gian này</div>';
          return;
        }
        const totalItems = catRows.reduce((a, c) => a + Number(c.TongSoLuong), 0) || 1;
        legendContainer.innerHTML = catRows.map((cat, idx) => {
          const pct = Math.round((Number(cat.TongSoLuong) / totalItems) * 100);
          const color = catColors[idx % catColors.length];
          return `
            <div class="donut-legend-item" onmouseenter="highlightDonutSlice(${idx})" onmouseleave="unhighlightDonutSlice()">
              <div class="donut-legend-left">
                <span class="donut-legend-dot" style="background:${color}"></span>
                <span style="font-weight:600">${cat.TenDM}</span>
              </div>
              <span class="donut-legend-pct">${pct}% · ${Number(cat.TongSoLuong).toLocaleString('vi-VN')} phần</span>
            </div>
          `;
        }).join('');
      };

      window._updateDonutChart = function(days) {
        const catsByRange = (window.analyticsData && window.analyticsData.categoriesByRange) || {};
        let catRows = catsByRange[days] || [];
        const soldByRange = (window.analyticsData && window.analyticsData.soldByRange) || {};
        let totalSold = soldByRange[days] !== undefined ? soldByRange[days] : catRows.reduce((a, c) => a + Number(c.TongSoLuong), 0);

        // Fallback thông minh nếu dải ngày hiện tại không có dữ liệu nhưng dải khác có
        if ((!catRows || catRows.length === 0) && Number(totalSold) === 0) {
          if (catsByRange[14] && catsByRange[14].length > 0) {
            catRows = catsByRange[14];
            totalSold = soldByRange[14] !== undefined ? soldByRange[14] : catRows.reduce((a, c) => a + Number(c.TongSoLuong), 0);
          } else if (catsByRange[30] && catsByRange[30].length > 0) {
            catRows = catsByRange[30];
            totalSold = soldByRange[30] !== undefined ? soldByRange[30] : catRows.reduce((a, c) => a + Number(c.TongSoLuong), 0);
          }
        }

        const centerNum = document.getElementById('donutCenterNum');
        const centerLabel = document.getElementById('donutCenterLabel');
        if (centerNum) centerNum.textContent = new Intl.NumberFormat('vi-VN').format(totalSold);
        if (centerLabel) centerLabel.textContent = days + ' NGÀY';

        if (!window.categoryChart) return;

        if (!catRows.length) {
          window.categoryChart.data.labels = ['Chưa có đơn'];
          window.categoryChart.data.datasets[0].data = [1];
          window.categoryChart.data.datasets[0].backgroundColor = ['#E2E8F0'];
          window.categoryChart.update('active');
          window._renderDonutLegend([]);
          return;
        }

        window.categoryChart.data.labels = catRows.map(c => c.TenDM);
        window.categoryChart.data.datasets[0].data = catRows.map(c => Number(c.TongSoLuong));
        window.categoryChart.data.datasets[0].backgroundColor = catColors.slice(0, catRows.length);
        window.categoryChart.update('active');

        window._renderDonutLegend(catRows);
      };

      window._updateDonutChart(initialDays);

      // Cập nhật trạng thái nút bấm dải ngày ban đầu
      document.querySelectorAll('.btn-time').forEach(b => b.classList.remove('active'));
      const activePill = document.getElementById('btnRange' + initialDays);
      if (activePill) activePill.classList.add('active');
    }

    if (window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion.initAdminStatCard === 'function') {
      window.DesignBookmarkMotion.initAdminStatCard(window.analyticsData);
    }
  }

  // SWITCH TIMEFRAME CHO BIỂU ĐỒ (7, 14, 30 NGÀY)
  window.switchRevenueRange = function(days, fromStatCard) {
    if (!window.revenueChart) return;
    const rawTimeline = (window.analyticsData && window.analyticsData.timeline) || [];
    const sliceData = rawTimeline.slice(-days);

    window.revenueChart.data.labels = sliceData.map(d => d.date);
    window.revenueChart.data.datasets[0].data = sliceData.map(d => d.revenue);
    window.revenueChart.data.datasets[1].data = sliceData.map(d => d.orders);
    window.revenueChart.update('active');

    if (typeof window._updateDonutChart === 'function') {
      window._updateDonutChart(days);
    }

    document.querySelectorAll('.btn-time').forEach(b => b.classList.remove('active'));
    const activeBtn = document.getElementById('btnRange' + days);
    if (activeBtn) activeBtn.classList.add('active');

    if (!fromStatCard && window.DesignBookmarkMotion && typeof window.DesignBookmarkMotion._syncAdminStatCardRange === 'function') {
      window.DesignBookmarkMotion._syncAdminStatCardRange(days);
    }
  };

  window.highlightDonutSlice = function(index) {
    if (!window.categoryChart) return;
    window.categoryChart.setActiveElements([{ datasetIndex: 0, index: index }]);
    window.categoryChart.update();
  };

  window.unhighlightDonutSlice = function() {
    if (!window.categoryChart) return;
    window.categoryChart.setActiveElements([]);
    window.categoryChart.update();
  };

  // Khởi động ngay khi DOM sẵn sàng
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      initBentoCounters();
      initAdminDashboardCharts();
    }, { passive: true });
  } else {
    initBentoCounters();
    initAdminDashboardCharts();
  }

  window.initBentoCounters = initBentoCounters;
  window.initBentoSpotlight = initBentoSpotlight;
  window.initAdminDashboardCharts = initAdminDashboardCharts;
  window.destroyAdminDashboardCharts = destroyAdminDashboardCharts;
})();
