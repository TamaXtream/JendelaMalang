/* ══════════════════════════════════════════════════
   JendelaMalang — budaya.js
   - Scroll Reveal (Intersection Observer)
   - Stagger children animation
   - Lightbox / Gallery Modal
   ══════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', () => {

  /* ────────────────────────────────────────────────
     1. SCROLL REVEAL
  ──────────────────────────────────────────────── */
  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        revealObserver.unobserve(e.target);
      }
    });
  }, { threshold: 0.10 });

  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  /* ────────────────────────────────────────────────
     2. STAGGER CHILDREN
  ──────────────────────────────────────────────── */
  const staggerTargets = ['.komunitas-grid', '.kat-strip', '.kat-strip-2', '.event-grid'];
  staggerTargets.forEach(sel => {
    const parent = document.querySelector(sel);
    if (!parent) return;
    Array.from(parent.children).forEach((child, i) => {
      child.style.transitionDelay = `${i * 0.08}s`;
      child.classList.add('reveal');
      revealObserver.observe(child);
    });
  });

  /* ────────────────────────────────────────────────
     3. LIGHTBOX
  ──────────────────────────────────────────────── */
  let galleryItems = [];
  let currentIndex = 0;

  const lightbox       = document.getElementById('lightbox');
  const lbImg          = document.getElementById('lb-img');
  const lbCaption      = document.getElementById('lb-caption');
  const lbClose        = document.getElementById('lb-close');
  const lbPrev         = document.getElementById('lb-prev');
  const lbNext         = document.getElementById('lb-next');

  // Collect all gallery images
  function buildGallery() {
    galleryItems = Array.from(document.querySelectorAll('.gal-item')).map(item => ({
      src:     item.querySelector('img').src,
      caption: item.querySelector('.gal-caption')?.textContent || ''
    }));
  }

  function openLightbox(index) {
    currentIndex = index;
    showImage(currentIndex);
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    lightbox.classList.remove('active');
    document.body.style.overflow = '';
  }

  function showImage(index) {
    const item = galleryItems[index];
    if (!item) return;

    // Fade transition
    lbImg.style.opacity = '0';
    setTimeout(() => {
      lbImg.src = item.src;
      lbImg.alt = item.caption;
      lbCaption.textContent = item.caption;
      lbImg.style.opacity = '1';
    }, 160);
  }

  function prevImage() {
    currentIndex = (currentIndex - 1 + galleryItems.length) % galleryItems.length;
    showImage(currentIndex);
  }

  function nextImage() {
    currentIndex = (currentIndex + 1) % galleryItems.length;
    showImage(currentIndex);
  }

  // Init
  buildGallery();

  // Add click listeners to gallery items
  document.querySelectorAll('.gal-item').forEach((item, index) => {
    item.addEventListener('click', () => openLightbox(index));
  });

  // Close button
  lbClose?.addEventListener('click', closeLightbox);

  // Nav buttons
  lbPrev?.addEventListener('click', (e) => { e.stopPropagation(); prevImage(); });
  lbNext?.addEventListener('click', (e) => { e.stopPropagation(); nextImage(); });

  // Click outside image to close
  lightbox?.addEventListener('click', (e) => {
    if (e.target === lightbox) closeLightbox();
  });

  // Keyboard navigation
  document.addEventListener('keydown', (e) => {
    if (!lightbox.classList.contains('active')) return;
    if (e.key === 'Escape')      closeLightbox();
    if (e.key === 'ArrowLeft')   prevImage();
    if (e.key === 'ArrowRight')  nextImage();
  });

  // Image fade-in style
  if (lbImg) {
    lbImg.style.transition = 'opacity .18s ease';
    lbImg.style.opacity = '1';
  }

});