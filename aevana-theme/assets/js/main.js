/**
 * Aevana Theme — Main JavaScript
 */
(function () {
  'use strict';

  const data = window.aevanaData || {};
  const i18n = data.i18n || {};

  /* Toast notifications */
  window.aevanaToast = function (message, type = 'success') {
    const container = document.getElementById('ae-toast-container');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = `ae-toast ae-toast--${type}`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `<span>${message}</span>`;
    container.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(120%)';
      toast.style.transition = 'all 0.25s';
      setTimeout(() => toast.remove(), 250);
    }, type === 'error' ? 4000 : 3200);
  };

  /* Header scroll */
  const header = document.getElementById('ae-header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('is-scrolled', window.scrollY > 100);
    }, { passive: true });
  }

  /* Alert bar */
  const alertBar = document.getElementById('ae-alert-bar');
  if (alertBar && !localStorage.getItem('aevana_alert_closed')) {
    const slides = alertBar.querySelectorAll('[data-alert-slide]');
    let current = 0;
    const interval = parseInt(alertBar.dataset.interval || data.alertInterval || 5, 10) * 1000;

    function showSlide(index) {
      slides.forEach((s, i) => s.classList.toggle('is-active', i === index));
      alertBar.querySelectorAll('[data-alert-dot]').forEach((d, i) => d.classList.toggle('is-active', i === index));
      current = index;
    }

    if (slides.length > 1) {
      setInterval(() => showSlide((current + 1) % slides.length), interval);
      alertBar.querySelector('[data-alert-prev]')?.addEventListener('click', () => showSlide((current - 1 + slides.length) % slides.length));
      alertBar.querySelector('[data-alert-next]')?.addEventListener('click', () => showSlide((current + 1) % slides.length));
    }

    alertBar.querySelector('[data-alert-close]')?.addEventListener('click', () => {
      alertBar.classList.add('is-hidden');
      localStorage.setItem('aevana_alert_closed', '1');
    });
  } else if (alertBar) {
    alertBar.classList.add('is-hidden');
  }

  /* Mobile menu */
  const drawer = document.getElementById('ae-mobile-drawer');
  const overlay = document.querySelector('[data-mobile-menu-overlay]');
  function openMenu() {
    drawer?.removeAttribute('hidden');
    overlay?.removeAttribute('hidden');
    requestAnimationFrame(() => drawer?.classList.add('is-open'));
  }
  function closeMenu() {
    drawer?.classList.remove('is-open');
    setTimeout(() => {
      drawer?.setAttribute('hidden', '');
      overlay?.setAttribute('hidden', '');
    }, 350);
  }
  document.querySelector('[data-mobile-menu-open]')?.addEventListener('click', openMenu);
  document.querySelector('[data-mobile-menu-close]')?.addEventListener('click', closeMenu);
  overlay?.addEventListener('click', closeMenu);

  /* Search drawer */
  const searchDrawer = document.getElementById('ae-search-drawer');
  const searchInput = document.querySelector('[data-search-input]');
  const searchResults = document.querySelector('[data-search-results]');
  document.querySelector('[data-search-open]')?.addEventListener('click', () => {
    searchDrawer?.removeAttribute('hidden');
    searchDrawer?.classList.add('is-open');
    searchInput?.focus();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      searchDrawer?.classList.remove('is-open');
      setTimeout(() => searchDrawer?.setAttribute('hidden', ''), 350);
    }
  });
  let searchTimeout;
  searchInput?.addEventListener('input', () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(async () => {
      const q = searchInput.value.trim();
      if (q.length < 2) {
        searchResults?.setAttribute('hidden', '');
        return;
      }
      const form = new FormData();
      form.append('action', 'aevana_search');
      form.append('nonce', data.nonce);
      form.append('query', q);
      const res = await fetch(data.ajaxUrl, { method: 'POST', body: form });
      const json = await res.json();
      if (json.success && json.data.results.length) {
        searchResults.innerHTML = json.data.results.map(r =>
          `<a href="${r.url}" class="ae-search-result">${r.image ? `<img src="${r.image}" alt="">` : ''}<div><strong>${r.name}</strong><br>${r.price}</div></a>`
        ).join('');
        searchResults.removeAttribute('hidden');
      }
    }, 300);
  });

  /* Newsletter forms */
  document.querySelectorAll('[data-newsletter-form]').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = form.querySelector('[name="email"]')?.value;
      const errorEl = form.querySelector('[data-form-error]');
      if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        if (errorEl) { errorEl.textContent = i18n.invalidEmail; errorEl.hidden = false; }
        return;
      }
      const btn = form.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;
      const fd = new FormData();
      fd.append('action', 'aevana_newsletter');
      fd.append('nonce', data.nonce);
      fd.append('email', email);
      const res = await fetch(data.ajaxUrl, { method: 'POST', body: fd });
      const json = await res.json();
      if (json.success) {
        aevanaToast(json.data.message);
        form.reset();
        if (errorEl) errorEl.hidden = true;
      }
      if (btn) btn.disabled = false;
    });
  });

  /* Hero swiper */
  document.querySelectorAll('[data-hero-swiper]').forEach(el => {
    if (typeof Swiper === 'undefined') return;
    new Swiper(el, {
      loop: el.querySelectorAll('.swiper-slide').length > 1,
      autoplay: { delay: parseInt(el.dataset.interval || 5, 10) * 1000, disableOnInteraction: false },
      pagination: { el: el.querySelector('.swiper-pagination'), clickable: true },
      navigation: {
        nextEl: el.querySelector('.ae-hero__arrow--next'),
        prevEl: el.querySelector('.ae-hero__arrow--prev'),
      },
    });
  });

  /* Product carousel */
  document.querySelectorAll('[data-product-carousel]').forEach(el => {
    if (typeof Swiper === 'undefined') return;
    new Swiper(el, {
      slidesPerView: 1.2,
      spaceBetween: 16,
      navigation: {
        nextEl: el.querySelector('.ae-carousel-arrow--next'),
        prevEl: el.querySelector('.ae-carousel-arrow--prev'),
      },
      breakpoints: {
        640: { slidesPerView: 2.2 },
        900: { slidesPerView: 3.2 },
        1100: { slidesPerView: 4.2 },
      },
    });
  });

  /* Accordion */
  document.querySelectorAll('[data-accordion]').forEach(acc => {
    acc.querySelectorAll('.ae-accordion__header').forEach(btn => {
      btn.addEventListener('click', () => {
        const item = btn.closest('.ae-accordion__item');
        const open = item.classList.contains('is-open');
        acc.querySelectorAll('.ae-accordion__item').forEach(i => i.classList.remove('is-open'));
        if (!open) item.classList.add('is-open');
        btn.setAttribute('aria-expanded', !open);
      });
    });
  });

  /* Product gallery */
  const gallery = document.querySelector('[data-product-gallery]');
  if (gallery) {
    const main = gallery.querySelector('[data-gallery-main]');
    const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');
    thumbs.forEach(thumb => {
      thumb.addEventListener('click', () => {
        const id = thumb.dataset.galleryThumb;
        thumbs.forEach(t => t.classList.remove('is-active'));
        thumb.classList.add('is-active');
        if (main) main.src = thumb.querySelector('img')?.src.replace(/-\d+x\d+/, '') || main.src;
      });
    });
  }

  /* Cart tabs */
  document.querySelectorAll('[data-cart-tab]').forEach(tab => {
    tab.addEventListener('click', () => {
      const name = tab.dataset.cartTab;
      document.querySelectorAll('[data-cart-tab]').forEach(t => t.classList.toggle('is-active', t.dataset.cartTab === name));
      document.querySelectorAll('[data-cart-tab-content]').forEach(c => {
        c.hidden = c.dataset.cartTabContent !== name;
      });
    });
  });

  /* UPI QR Code */
  const qrEl = document.getElementById('ae-upi-qr');
  if (qrEl && typeof QRCode !== 'undefined') {
    new QRCode(qrEl, {
      text: qrEl.dataset.upiLink,
      width: 200,
      height: 200,
    });
  }

  /* Copy buttons */
  document.querySelectorAll('[data-copy-btn]').forEach(btn => {
    btn.addEventListener('click', () => {
      const val = btn.closest('.ae-bank-details__row')?.querySelector('[data-copy]')?.dataset.copy;
      if (val) {
        navigator.clipboard.writeText(val);
        aevanaToast(i18n.copied || 'Copied ✓');
      }
    });
  });

  /* Payment proof form */
  document.querySelector('[data-payment-proof]')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const file = form.querySelector('[data-proof-input]')?.files[0];
    const utr = form.querySelector('[name="utr"]')?.value;
    if (!file && !utr) {
      const err = form.querySelector('[data-form-error]');
      if (err) { err.textContent = 'Upload proof or enter UTR'; err.hidden = false; }
      return;
    }
    const fd = new FormData(form);
    fd.append('action', 'aevana_submit_payment_proof');
    fd.append('nonce', data.nonce);
    const btn = form.querySelector('button[type="submit"]');
    if (btn) { btn.disabled = true; btn.textContent = 'Submitting...'; }
    const res = await fetch(data.ajaxUrl, { method: 'POST', body: fd });
    const json = await res.json();
    if (json.success) {
      aevanaToast(json.data.message);
      if (json.data.redirect_url) window.location.href = json.data.redirect_url;
    } else {
      aevanaToast(json.data?.message || 'Error', 'error');
      if (btn) { btn.disabled = false; btn.textContent = 'Submit Payment Details'; }
    }
  });

  /* Filter groups collapse */
  document.querySelectorAll('[data-filter-group]').forEach(group => {
    group.querySelector('.ae-filter-group__header')?.addEventListener('click', () => {
      group.classList.toggle('is-collapsed');
    });
  });
})();
