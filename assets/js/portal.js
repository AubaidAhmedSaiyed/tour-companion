// portal.js - simple widgets: FAQ, Modal, Slider

document.addEventListener('DOMContentLoaded', () => {
  // FAQ toggle (safe)
  const faqQuestions = document.querySelectorAll('.faq-question');
  if (faqQuestions && faqQuestions.length) {
    faqQuestions.forEach(q => {
      q.addEventListener('click', () => {
        const item = q.closest('.faq-item');
        if (!item) return;
        item.classList.toggle('open');
      });
    });
  }

  // Modal open/close (safe, with keyboard Esc support)
  const modalOpenBtns = document.querySelectorAll('[data-modal-open]') || [];
  const modalCloseBtns = document.querySelectorAll('[data-modal-close]') || [];
  const openModal = (id) => {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('open');
    // focus first focusable element inside modal for accessibility
    const focusable = modal.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
    if (focusable) focusable.focus();
  };
  const closeModal = (id) => {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('open');
  };
  modalOpenBtns.forEach(b => b.addEventListener('click', (e) => {
    const id = b.getAttribute('data-modal-open');
    if (!id) return;
    openModal(id);
  }));
  modalCloseBtns.forEach(b => b.addEventListener('click', (e) => {
    const id = b.getAttribute('data-modal-close');
    if (!id) return;
    closeModal(id);
  }));

  // Close modal on backdrop click and Esc key
  document.querySelectorAll('.modal-backdrop').forEach(back => {
    back.addEventListener('click', (e) => {
      if (e.target === back) back.classList.remove('open');
    });
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' || e.key === 'Esc') {
      document.querySelectorAll('.modal-backdrop.open').forEach(m => m.classList.remove('open'));
    }
  });

  // Slider (robust)
  document.querySelectorAll('.slider').forEach(slider => {
    const slidesEl = slider.querySelector('.slides');
    const slides = slider.querySelectorAll('.slide');
    if (!slidesEl || !slides || slides.length === 0) return;
    let index = 0;
    const total = slides.length;

    // ensure slides container has proper width (CSS should handle, but set transform)
    const go = (i) => {
      index = ((i % total) + total) % total; // safe modulo
      slidesEl.style.transform = `translateX(-${index * 100}%)`;
    };

    // set initial position
    go(0);

    // controls
    const prevBtn = slider.querySelector('[data-slider-prev]');
    const nextBtn = slider.querySelector('[data-slider-next]');
    prevBtn && prevBtn.addEventListener('click', (e) => { go(index - 1); pauseAutoplay(); });
    nextBtn && nextBtn.addEventListener('click', (e) => { go(index + 1); pauseAutoplay(); });

    // keyboard support: left/right
    slider.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') { go(index - 1); pauseAutoplay(); }
      if (e.key === 'ArrowRight') { go(index + 1); pauseAutoplay(); }
    });

    // optional autoplay with pause on interaction
    let autoplayTimer = null;
    const autoplay = slider.getAttribute('data-autoplay');
    const startAutoplay = () => {
      if (!autoplay) return;
      const delay = parseInt(autoplay, 10) || 4000;
      autoplayTimer = setInterval(() => go(index + 1), delay);
    };
    const pauseAutoplay = () => {
      if (autoplayTimer) { clearInterval(autoplayTimer); autoplayTimer = null; }
    };
    // pause when user interacts with slider
    slider.addEventListener('mouseenter', pauseAutoplay);
    slider.addEventListener('focusin', pauseAutoplay);
    slider.addEventListener('mouseleave', startAutoplay);

    startAutoplay();
  });
});
