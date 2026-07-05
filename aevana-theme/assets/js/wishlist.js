/**
 * Aevana — Wishlist
 */
(function () {
  'use strict';
  const data = window.aevanaData || {};

  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-wishlist-toggle]');
    if (!btn) return;
    e.preventDefault();
    const productId = btn.dataset.productId;
    if (!productId) return;

    const fd = new FormData();
    fd.append('action', 'aevana_toggle_wishlist');
    fd.append('nonce', data.nonce);
    fd.append('product_id', productId);

    const res = await fetch(data.ajaxUrl, { method: 'POST', body: fd });
    const json = await res.json();
    if (json.success) {
      btn.classList.toggle('is-active', json.data.added);
      btn.setAttribute('aria-pressed', json.data.added ? 'true' : 'false');
      window.aevanaToast?.(json.data.message);
    }
  });
})();
