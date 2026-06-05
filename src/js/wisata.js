/* ══════════════════════════════════════════════════
   JendelaMalang — wisata.js
   - Scroll Reveal
   - Filter Destinasi (vanilla JS)
   - Lightbox Gallery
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
  }, { threshold: 0.09 });

  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  /* ────────────────────────────────────────────────
     2. STAGGER CHILDREN
  ──────────────────────────────────────────────── */
  const staggerSelectors = ['.stats-grid', '.event-list'];
  staggerSelectors.forEach(sel => {
    const parent = document.querySelector(sel);
    if (!parent) return;
    Array.from(parent.children).forEach((child, i) => {
      child.style.transitionDelay = `${i * 0.07}s`;
      child.classList.add('reveal');
      revealObserver.observe(child);
    });
  });

  /* ────────────────────────────────────────────────
     3. FILTER DESTINASI
  ──────────────────────────────────────────────── */
  const filterBtns = document.querySelectorAll('.filter-btn');
  const wisataCards = document.querySelectorAll('.wisata-card');
  const noResults   = document.querySelector('.no-results');

  function filterCards(category) {
    let visibleCount = 0;

    wisataCards.forEach((card, i) => {
      const cats = card.dataset.category || '';
      const match = category === 'semua' || cats.includes(category);

      if (match) {
        card.removeAttribute('data-hidden');
        card.style.display = '';
        card.style.transitionDelay = `${visibleCount * 0.05}s`;
        // reset & re-trigger reveal
        card.classList.remove('visible');
        setTimeout(() => card.classList.add('visible'), 20);
        visibleCount++;
      } else {
        card.setAttribute('data-hidden', 'true');
        card.style.display = 'none';
        card.style.transitionDelay = '0s';
      }
    });

    if (noResults) {
      noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.dataset.filter;
      filterCards(cat);
    });
  });

  // Initial: make all cards visible with stagger
  wisataCards.forEach((card, i) => {
    card.classList.add('reveal');
    card.style.transitionDelay = `${i * 0.04}s`;
    revealObserver.observe(card);
  });

  /* ────────────────────────────────────────────────
     4. LIGHTBOX
  ──────────────────────────────────────────────── */
  let galleryItems = [];
  let currentIndex = 0;

  const lightbox  = document.getElementById('lightbox');
  const lbImg     = document.getElementById('lb-img');
  const lbCaption = document.getElementById('lb-caption');
  const lbClose   = document.getElementById('lb-close');
  const lbPrev    = document.getElementById('lb-prev');
  const lbNext    = document.getElementById('lb-next');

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
    lbImg.style.opacity = '0';
    setTimeout(() => {
      lbImg.src = item.src;
      lbImg.alt = item.caption;
      lbCaption.textContent = item.caption;
      lbImg.style.opacity = '1';
    }, 160);
  }

  buildGallery();

  document.querySelectorAll('.gal-item').forEach((item, i) => {
    item.addEventListener('click', () => openLightbox(i));
  });

  lbClose?.addEventListener('click', closeLightbox);
  lbPrev?.addEventListener('click', e => { e.stopPropagation(); currentIndex = (currentIndex - 1 + galleryItems.length) % galleryItems.length; showImage(currentIndex); });
  lbNext?.addEventListener('click', e => { e.stopPropagation(); currentIndex = (currentIndex + 1) % galleryItems.length; showImage(currentIndex); });
  lightbox?.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });

  document.addEventListener('keydown', e => {
    if (!lightbox?.classList.contains('active')) return;
    if (e.key === 'Escape')     closeLightbox();
    if (e.key === 'ArrowLeft')  { currentIndex = (currentIndex - 1 + galleryItems.length) % galleryItems.length; showImage(currentIndex); }
    if (e.key === 'ArrowRight') { currentIndex = (currentIndex + 1) % galleryItems.length; showImage(currentIndex); }
  });

  if (lbImg) lbImg.style.transition = 'opacity .18s ease';

});