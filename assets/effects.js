(() => {
  'use strict';
  const root = document.documentElement;
  const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
  const sync = () => {
    root.dataset.effects = !document.hidden && !preference.matches ? 'on' : 'off';
    if (root.dataset.effects === 'off') document.querySelectorAll('.will-reveal').forEach(el => el.classList.add('revealed'));
  };
  sync();
  preference.addEventListener('change', sync);
  document.addEventListener('visibilitychange', sync);
  if (root.dataset.effects === 'on' && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          observer.unobserve(entry.target);
        }
      });
    }, {threshold: 0.08});
    document.querySelectorAll('.card, .field-note').forEach(el => {
      el.classList.add('will-reveal');
      observer.observe(el);
    });
  }
  const success = document.querySelector('.result.correct');
  if (success && root.dataset.effects === 'on') {
    const sparks = document.createElement('span');
    sparks.className = 'capture-sparks';
    sparks.setAttribute('aria-hidden', 'true');
    for (let i = 0; i < 6; i++) sparks.append(document.createElement('i'));
    success.append(sparks);
    setTimeout(() => sparks.remove(), 1600);
  }
})();
