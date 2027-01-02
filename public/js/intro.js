(() => {
  const root = document.documentElement;
  const intro = document.getElementById('intro');
  if (!intro) return;

  // Skrip ini berjalan: batalkan pengaman bawaan dari <head>
  clearTimeout(window.__introFailsafe);

  // Opening tidak aktif (sudah pernah dilihat, ada tujuan di alamat, atau reduced-motion)
  if (!root.classList.contains('has-intro')) {
    intro.remove();
    return;
  }

  // Selama opening tampil, sisa halaman tidak bisa dijangkau keyboard maupun pembaca layar
  const locked = document.querySelectorAll('.skip-link, .site-header, #main, .site-footer');
  locked.forEach((el) => { el.inert = true; });

  const skip = intro.querySelector('[data-intro-skip]');
  const enter = intro.querySelector('[data-intro-enter]');
  let leaving = false;

  const finish = () => {
    intro.remove();
    root.classList.remove('has-intro');
    locked.forEach((el) => { el.inert = false; });

    const main = document.getElementById('main');
    if (main) {
      main.setAttribute('tabindex', '-1');
      main.focus({ preventScroll: true });
    }
    window.dispatchEvent(new Event('intro:done'));
  };

  const close = (animated) => {
    if (leaving) return;
    leaving = true;

    try { sessionStorage.setItem('intro-seen', '1'); } catch (e) { /* mode privat: abaikan */ }

    if (!animated) { finish(); return; }

    intro.classList.add('is-leaving');

    // Selesai setelah transisi; timer sebagai cadangan kalau transisinya tidak berjalan
    let done = false;
    const once = () => { if (!done) { done = true; finish(); } };
    intro.addEventListener('transitionend', (e) => {
      if (e.target === intro && e.propertyName === 'opacity') once();
    });
    setTimeout(once, 1100);
  };

  skip.addEventListener('click', () => close(false));
  enter.addEventListener('click', () => close(true));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(false); });

  skip.focus({ preventScroll: true });
})();