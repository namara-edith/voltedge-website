/**
 * Voltedge Electronics — main.js
 * Lightweight interactivity: scroll reveals, counter animation, nav effects
 */

/* ── Scroll Reveal ─────────────────────────────────────────── */
function initScrollReveal() {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12 }
  );

  // Mark elements to reveal
  const targets = document.querySelectorAll(
    '.vt-feature-card, .vt-service-card, .vt-pillar, .vt-about__text, .vt-why__left, .vt-cta__inner'
  );

  targets.forEach((el, i) => {
    el.classList.add('vt-reveal');
    // Stagger cards in a group
    const delay = (i % 4) * 0.1;
    el.style.transitionDelay = `${delay}s`;
    observer.observe(el);
  });
}

/* ── Animated Counters ─────────────────────────────────────── */
function animateCounter(el, target, duration = 1600) {
  let start = null;
  const step = (timestamp) => {
    if (!start) start = timestamp;
    const progress = Math.min((timestamp - start) / duration, 1);
    // Ease out cubic
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.floor(eased * target);
    if (progress < 1) requestAnimationFrame(step);
    else el.textContent = target;
  };
  requestAnimationFrame(step);
}

function initCounters() {
  const counters = document.querySelectorAll('.vt-hero__stat-num[data-target]');
  if (!counters.length) return;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseInt(el.dataset.target, 10);
          animateCounter(el, target);
          observer.unobserve(el);
        }
      });
    },
    { threshold: 0.5 }
  );

  counters.forEach((el) => observer.observe(el));
}

/* ── Sticky Header Shadow ──────────────────────────────────── */
function initStickyHeader() {
  const header = document.querySelector('header, .site-header, #masthead');
  if (!header) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      header.style.boxShadow = '0 4px 32px rgba(0,0,0,0.6)';
      header.style.borderBottom = '1px solid rgba(0,123,255,0.2)';
    } else {
      header.style.boxShadow = '';
      header.style.borderBottom = '';
    }
  }, { passive: true });
}

/* ── Smooth Scroll for in-page anchors ─────────────────────── */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
}

/* ── Service Card tilt micro-interaction ───────────────────── */
function initTilt() {
  const cards = document.querySelectorAll('.vt-service-card, .vt-feature-card');

  cards.forEach((card) => {
    card.addEventListener('mousemove', (e) => {
      const rect  = card.getBoundingClientRect();
      const x     = (e.clientX - rect.left) / rect.width  - 0.5;
      const y     = (e.clientY - rect.top)  / rect.height - 0.5;
      card.style.transform = `perspective(600px) rotateY(${x * 6}deg) rotateX(${-y * 6}deg) translateY(-4px)`;
    });

    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });
}

/* ── Boot ──────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  initScrollReveal();
  initCounters();
  initStickyHeader();
  initSmoothScroll();
  initTilt();
  initGalleryDots();
});

/* ── Gallery Dot Sync ───────────────────────────────────────── */
function initGalleryDots() {
  const dots   = document.querySelectorAll('.vt-gallery__dot');
  const slides = document.querySelectorAll('.vt-gallery__slide');
  if (!dots.length || !slides.length) return;

  const CYCLE     = 8000;   // ms per image — matches CSS (24s / 3)
  const TOTAL     = slides.length;
  let   current   = 0;

  setInterval(() => {
    dots[current].classList.remove('vt-gallery__dot--active');
    current = (current + 1) % TOTAL;
    dots[current].classList.add('vt-gallery__dot--active');
  }, CYCLE);
}