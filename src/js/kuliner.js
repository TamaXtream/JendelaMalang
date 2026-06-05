
  //FILTER 
  const chips   = document.querySelectorAll('.filter-chip');
  const cards   = document.querySelectorAll('.food-card');
  const countEl = document.getElementById('count-num');
  const empty   = document.getElementById('emptyState');

  function applyFilter(filter) {
    let visible = 0;
    cards.forEach(card => {
      const cats = card.dataset.cat || '';
      const match = filter === 'semua' || cats.toLowerCase().includes(filter.toLowerCase());
      if (match) {
        card.classList.remove('hidden');
        card.style.animation = 'none';
        card.offsetHeight; // reflow
        card.style.animation = '';
        visible++;
      } else {
        card.classList.add('hidden');
      }
    });
    countEl.textContent = visible;
    empty.style.display = visible === 0 ? 'block' : 'none';
  }

  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      chips.forEach(c => c.classList.remove('active'));
      chip.classList.add('active');
      applyFilter(chip.dataset.filter);
    });
  });

  //SCROLL REVEAL
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
  }, { threshold: 0.12 });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));