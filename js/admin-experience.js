(function () {
  'use strict';

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const compactViewport = window.matchMedia('(max-width: 768px)');
  let observer = null;
  let orderRowsObserver = null;

  function revealImmediately(elements) {
    elements.forEach((element) => {
      element.classList.add('is-visible');
    });
  }

  function refreshDashboardOrderRows(scope) {
    const rows = Array.from(scope.querySelectorAll('.dashboard-orders-table tbody tr'));
    if (!rows.length) return;

    rows.forEach((row) => row.classList.add('admin-table-row-enter'));

    if (reducedMotion.matches || !('IntersectionObserver' in window)) {
      revealImmediately(rows);
      return;
    }

    if (!orderRowsObserver) {
      orderRowsObserver = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          currentObserver.unobserve(entry.target);
        });
      }, { threshold: 0.1, rootMargin: '0px 0px -3% 0px' });
    }

    rows.forEach((row) => {
      if (!row.classList.contains('is-visible')) orderRowsObserver.observe(row);
    });
  }

  function syncResponsiveTableLabels(scope) {
    if (!compactViewport.matches) return;

    scope.querySelectorAll('.admin-main-container .data-table').forEach((table) => {
      const labels = Array.from(table.querySelectorAll('thead th'), (header) => header.textContent.trim());
      if (!labels.length) return;

      table.querySelectorAll('tbody tr').forEach((row) => {
        Array.from(row.cells).forEach((cell, index) => {
          if (!cell.hasAttribute('colspan') && !cell.dataset.label && labels[index]) {
            cell.dataset.label = labels[index];
          }
        });
      });
    });
  }

  function reset() {
    if (observer) {
      observer.disconnect();
      observer = null;
    }
    if (orderRowsObserver) {
      orderRowsObserver.disconnect();
      orderRowsObserver = null;
    }
  }

  function refresh(scope = document) {
    // Release references to detached nodes from previous tab before observing new scope
    reset();
    syncResponsiveTableLabels(scope);
    refreshDashboardOrderRows(scope);
    const targets = Array.from(scope.querySelectorAll(
      '.admin-title-bar, .admin-tab-intro, .stats-grid > *, .dashboard-analytics-bento > *, .admin-module-metrics > *, .admin-main-container > .admin-panel, .admin-main-container > .admin-grid-layout'
    ));

    if (!targets.length) return;

    const vh = window.innerHeight || 800;
    // Batch read heights before writing classes to prevent forced synchronous reflows
    const items = targets.map((el) => ({
      el,
      isTall: el.getBoundingClientRect().height > vh * 0.92
    }));

    if (reducedMotion.matches || !('IntersectionObserver' in window)) {
      revealImmediately(targets);
      revealImmediately(Array.from(scope.querySelectorAll('.admin-motion-target')));
      return;
    }

    const toObserve = [];
    items.forEach(({ el, isTall }) => {
      if (isTall) {
        // Tall data-table grids (e.g. 157-row products) stay crisp without 3D perspective layer overhead
        el.classList.add('is-visible');
        return;
      }
      el.classList.add('admin-motion-target');
      if (!el.classList.contains('is-visible')) {
        toObserve.push(el);
      }
    });

    if (!toObserve.length) return;

    observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        currentObserver.unobserve(entry.target);
      });
    }, {
      threshold: 0,
      rootMargin: compactViewport.matches ? '0px 0px -2% 0px' : '0px 0px -5% 0px'
    });

    toObserve.forEach((element) => observer.observe(element));
  }

  window.AdminExperience = { refresh, reset };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => refresh());
  } else {
    refresh();
  }

  reducedMotion.addEventListener?.('change', (event) => {
    if (event.matches) {
      if (observer) observer.disconnect();
      observer = null;
      revealImmediately(Array.from(document.querySelectorAll('.admin-motion-target')));
      if (orderRowsObserver) orderRowsObserver.disconnect();
      revealImmediately(Array.from(document.querySelectorAll('.admin-table-row-enter')));
    } else {
      refresh();
    }
  });

  compactViewport.addEventListener?.('change', () => {
    if (observer) observer.disconnect();
    observer = null;
    refresh();
    if (orderRowsObserver) orderRowsObserver.disconnect();
  });
})();
