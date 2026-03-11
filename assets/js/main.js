/**
 * Barn Dog Theme — Main JavaScript
 */

(function () {
  'use strict';

  /* ============================================================
     NAVIGATION — scroll state & mobile toggle
     ============================================================ */
  const header = document.getElementById('site-header');
  const navToggle = document.getElementById('nav-toggle');
  const navMenu = document.getElementById('primary-nav');

  function updateNavScroll() {
    if (!header) return;
    const scrolled = window.scrollY > 60;
    header.classList.toggle('at-top', !scrolled);
    header.classList.toggle('scrolled', scrolled);
  }

  window.addEventListener('scroll', updateNavScroll, { passive: true });
  updateNavScroll();

  if (navToggle && navMenu) {
    navToggle.addEventListener('click', function () {
      const open = navMenu.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', String(open));
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!navMenu.contains(e.target) && !navToggle.contains(e.target)) {
        navMenu.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
      }
    });

    // Close on nav link click
    navMenu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        navMenu.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ============================================================
     FADE-UP SCROLL ANIMATIONS
     ============================================================ */
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    document.querySelectorAll('.fade-up').forEach(function (el) {
      observer.observe(el);
    });
  } else {
    // Fallback: show all immediately
    document.querySelectorAll('.fade-up').forEach(function (el) {
      el.classList.add('visible');
    });
  }

  /* ============================================================
     QUANTITY INPUT — prevent invalid values
     ============================================================ */
  document.querySelectorAll('input[type="number"].qty').forEach(function (input) {
    input.addEventListener('change', function () {
      const min = parseInt(this.getAttribute('min') || '1', 10);
      const max = parseInt(this.getAttribute('max') || '999', 10);
      let val = parseInt(this.value, 10);
      if (isNaN(val) || val < min) val = min;
      if (val > max) val = max;
      this.value = val;
    });
  });

  /* ============================================================
     WOOCOMMERCE — update cart count via fragment reload
     ============================================================ */
  document.addEventListener('wc_fragments_refreshed', function () {
    // WooCommerce handles fragment updates; we just ensure counts refresh
  });

  /* ============================================================
     VARIATION / SIZE SELECT — update displayed price preview
     ============================================================ */
  document.querySelectorAll('.variations select').forEach(function (select) {
    select.addEventListener('change', function () {
      // WooCommerce handles the actual price update via its variation scripts
      // This is a hook point for any custom UI updates
    });
  });

  /* ============================================================
     SMOOTH SCROLL for anchor links
     ============================================================ */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const offset = 80; // nav height buffer
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top: top, behavior: 'smooth' });
      }
    });
  });

  /* ============================================================
     GALLERY LIGHTBOX (simple native approach)
     ============================================================ */
  const galleryItems = document.querySelectorAll('.gallery-item img');
  if (galleryItems.length) {
    // Create overlay
    const overlay = document.createElement('div');
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Image lightbox');
    overlay.style.cssText = [
      'position:fixed', 'inset:0', 'background:rgba(0,0,0,0.92)',
      'z-index:9999', 'display:none', 'align-items:center',
      'justify-content:center', 'padding:20px', 'cursor:zoom-out',
    ].join(';');

    const overlayImg = document.createElement('img');
    overlayImg.style.cssText = 'max-width:90vw;max-height:90vh;object-fit:contain;border-radius:4px;';
    overlayImg.setAttribute('alt', '');

    const closeBtn = document.createElement('button');
    closeBtn.textContent = '✕';
    closeBtn.setAttribute('aria-label', 'Close lightbox');
    closeBtn.style.cssText = [
      'position:absolute', 'top:20px', 'right:24px',
      'background:none', 'border:none', 'color:#fff',
      'font-size:2rem', 'cursor:pointer', 'line-height:1',
    ].join(';');

    overlay.appendChild(overlayImg);
    overlay.appendChild(closeBtn);
    document.body.appendChild(overlay);

    function openLightbox(src, alt) {
      overlayImg.src = src;
      overlayImg.alt = alt || '';
      overlay.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      closeBtn.focus();
    }

    function closeLightbox() {
      overlay.style.display = 'none';
      document.body.style.overflow = '';
    }

    galleryItems.forEach(function (img) {
      img.closest('.gallery-item').style.cursor = 'zoom-in';
      img.closest('.gallery-item').addEventListener('click', function () {
        openLightbox(img.src, img.alt);
      });
      img.closest('.gallery-item').addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') openLightbox(img.src, img.alt);
      });
      img.closest('.gallery-item').setAttribute('tabindex', '0');
    });

    overlay.addEventListener('click', function (e) {
      if (e.target === overlay || e.target === closeBtn) closeLightbox();
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeLightbox();
    });
  }

})();
