/**
 * Aevana — Infinite scroll
 */
(function () {
  'use strict';
  const data = window.aevanaData || {};
  const grid = document.querySelector('[data-products-grid]');
  const sentinel = document.querySelector('[data-infinite-scroll]');
  const spinner = document.querySelector('[data-loading-spinner]');
  const endMsg = document.querySelector('[data-end-message]');

  if (!grid || !sentinel) return;

  let loading = false;

  async function loadMore() {
    if (loading || grid.dataset.hasMore === '0') return;
    loading = true;
    if (spinner) spinner.hidden = false;

    const page = parseInt(grid.dataset.page || '1', 10) + 1;
    const fd = new FormData();
    fd.append('action', 'aevana_filter_products');
    fd.append('nonce', data.nonce);
    fd.append('page', page);
    fd.append('orderby', document.querySelector('[data-shop-sort]')?.value || 'date');

    try {
      const res = await fetch(data.ajaxUrl, { method: 'POST', body: fd });
      const json = await res.json();
      if (json.success && json.data.html) {
        const temp = document.createElement('div');
        temp.innerHTML = json.data.html;
        temp.querySelectorAll('.ae-product-card').forEach(card => {
          card.style.opacity = '0';
          grid.appendChild(card);
          requestAnimationFrame(() => {
            card.style.transition = 'opacity 0.4s';
            card.style.opacity = '1';
          });
        });
        grid.dataset.page = page;
        grid.dataset.hasMore = json.data.has_more ? '1' : '0';
        if (!json.data.has_more && endMsg) endMsg.hidden = false;
      }
    } finally {
      loading = false;
      if (spinner) spinner.hidden = true;
    }
  }

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) loadMore();
    }, { rootMargin: '400px' });
    observer.observe(sentinel);
  }
})();
