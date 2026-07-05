/**
 * Aevana — Shop filters
 */
(function () {
  'use strict';
  const data = window.aevanaData || {};
  const panel = document.getElementById('ae-filter-panel');
  const grid = document.querySelector('[data-products-grid]');

  if (!panel || !grid) return;

  document.querySelector('[data-filter-toggle]')?.addEventListener('click', () => {
    panel.classList.toggle('is-open');
  });
  panel.querySelectorAll('[data-filter-close]').forEach(el => {
    el.addEventListener('click', () => panel.classList.remove('is-open'));
  });

  function getFilters() {
    const filters = { page: 1 };
    if (panel.querySelector('[data-filter-in-stock]')?.checked) filters.in_stock = 1;
    filters.min_price = panel.querySelector('[data-filter-min-price]')?.value || '';
    filters.max_price = panel.querySelector('[data-filter-max-price]')?.value || '';
    filters.orderby = document.querySelector('[data-shop-sort]')?.value || 'date';
    filters.categories = [];
    panel.querySelectorAll('[data-filter-category]:checked').forEach(c => {
      filters.categories.push(c.value);
    });
    return filters;
  }

  async function applyFilters(page = 1) {
    const filters = getFilters();
    filters.page = page;
    const fd = new FormData();
    fd.append('action', 'aevana_filter_products');
    fd.append('nonce', data.nonce);
    Object.entries(filters).forEach(([k, v]) => {
      if (Array.isArray(v)) v.forEach(item => fd.append(k + '[]', item));
      else if (v) fd.append(k, v);
    });
    const res = await fetch(data.ajaxUrl, { method: 'POST', body: fd });
    const json = await res.json();
    if (json.success) {
      grid.innerHTML = json.data.html;
      grid.dataset.page = page;
      grid.dataset.hasMore = json.data.has_more ? '1' : '0';
      const countEl = document.querySelector('[data-result-count]');
      if (countEl) countEl.textContent = json.data.total + ' products found';
      panel.classList.remove('is-open');
    }
  }

  let priceTimeout;
  panel.querySelector('[data-filter-apply]')?.addEventListener('click', () => applyFilters(1));
  panel.querySelectorAll('[data-filter-clear]').forEach(btn => {
    btn.addEventListener('click', () => {
      panel.querySelectorAll('input, select').forEach(el => {
        if (el.type === 'checkbox') el.checked = false;
        else el.value = '';
      });
      panel.querySelectorAll('.ae-size-pill.is-active, .ae-color-swatch.is-active').forEach(el => el.classList.remove('is-active'));
      applyFilters(1);
    });
  });
  document.querySelector('[data-shop-sort]')?.addEventListener('change', () => applyFilters(1));
  panel.querySelectorAll('[data-filter-min-price], [data-filter-max-price]').forEach(el => {
    el.addEventListener('input', () => {
      clearTimeout(priceTimeout);
      priceTimeout = setTimeout(() => applyFilters(1), 500);
    });
  });
})();
