/**
 * Aevana — Cart interactions
 */
(function () {
  'use strict';
  const data = window.aevanaData || {};

  document.querySelectorAll('[data-quick-add]').forEach(btn => {
    btn.addEventListener('click', async () => {
      const productId = btn.dataset.productId;
      if (!productId) return;
      btn.disabled = true;
      const fd = new FormData();
      fd.append('action', 'aevana_add_to_cart');
      fd.append('nonce', data.nonce);
      fd.append('product_id', productId);
      fd.append('quantity', '1');
      try {
        const res = await fetch(data.ajaxUrl, { method: 'POST', body: fd });
        const json = await res.json();
        if (json.success) {
          window.aevanaToast?.(json.data.message);
          document.querySelectorAll('[data-cart-count]').forEach(el => {
            el.textContent = json.data.cart_count;
            el.classList.remove('is-hidden');
            el.classList.add('is-pulse');
            setTimeout(() => el.classList.remove('is-pulse'), 300);
          });
        } else {
          window.location.href = data.shopUrl + '?add-to-cart=' + productId;
        }
      } catch (e) {
        window.location.href = data.shopUrl + '?add-to-cart=' + productId;
      }
      btn.disabled = false;
    });
  });
})();
