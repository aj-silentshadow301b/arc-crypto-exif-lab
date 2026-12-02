(() => {
  'use strict';
  const root = document.documentElement;
  const toggle = document.querySelector('.effects-toggle');
  const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
  let enabled = !preference.matches;
  try { enabled = enabled && localStorage.getItem('cryptarc-effects') !== 'off'; } catch {}
  const sync = () => {
    root.dataset.effects = enabled && !document.hidden && !preference.matches ? 'on' : 'off';
    if (toggle) {
      toggle.hidden = false;
      toggle.disabled = preference.matches;
      toggle.textContent = preference.matches ? 'Reduced motion' : enabled ? 'Pause effects' : 'Enable effects';
      toggle.setAttribute('aria-pressed', String(!enabled || preference.matches));
    }
    if (root.dataset.effects === 'off') document.querySelectorAll('.will-reveal').forEach(el => el.classList.add('revealed'));
  };
  sync();
  toggle?.addEventListener('click', () => {
    enabled = !enabled;
    try { localStorage.setItem('cryptarc-effects', enabled ? 'on' : 'off'); } catch {}
    sync();
  });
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
