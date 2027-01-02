(() => {
  const fine = window.matchMedia('(hover: hover) and (pointer: fine)');
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');

  // Hanya desktop dengan mouse, dan bukan reduced-motion
  if (!fine.matches || reduce.matches) return;

  const root = document.documentElement;

  const ring = document.createElement('div');
  ring.className = 'cursor-ring';
  ring.setAttribute('aria-hidden', 'true');
  ring.innerHTML = '<div class="cursor-body"><span class="cursor-label"></span></div>';

  const dot = document.createElement('div');
  dot.className = 'cursor-dot';
  dot.setAttribute('aria-hidden', 'true');

  document.body.append(ring, dot);
  const labelEl = ring.querySelector('.cursor-label');

  // Label menurut elemen yang disentuh; aturan pertama yang cocok dipakai.
  // Elemen apa pun juga bisa memaksa label sendiri lewat atribut data-cursor="..."
  const LABELS = [
    ['.intro-enter', 'Enter'],
    ['.intro-skip', 'Skip'],
    ['[data-viewer]', 'View'],
    ['.project-card', 'Explore'],
    ['.world-panel .btn', 'Explore'],
    ['.btn, .quick-tile', 'Open'],
  ];
  const LINKS = 'a, button, summary, select, [role="button"]';

  let x = 0, y = 0, rx = 0, ry = 0;
  let raf = 0, last = 0, shown = false, currentLabel = '';

  function enable() {
    if (shown) return;
    shown = true;
    root.classList.add('has-cursor', 'cursor-ready');
  }

  function disable() {
    shown = false;
    root.classList.remove('has-cursor', 'cursor-ready', 'cursor-on-link', 'cursor-on-label', 'cursor-pressed');
  }

  function setState(target) {
    const el = target instanceof Element ? target : null;
    let label = '';
    let link = false;

    if (el) {
      const custom = el.closest('[data-cursor]');
      if (custom) {
        label = custom.dataset.cursor;
      } else {
        for (const [selector, text] of LABELS) {
          if (el.closest(selector)) { label = text; break; }
        }
      }
      link = Boolean(el.closest(LINKS));
    }

    if (label !== currentLabel) {
      currentLabel = label;
      labelEl.textContent = label;
    }
    root.classList.toggle('cursor-on-label', label !== '');
    root.classList.toggle('cursor-on-link', label === '' && link);
  }

  // Cincin menyusul kursor dengan halus; loop berhenti sendiri saat sudah sampai
  function tick(now) {
    const dt = Math.min((now - last) / 1000, 0.05);
    last = now;

    const k = Math.min(1, dt * 14);
    rx += (x - rx) * k;
    ry += (y - ry) * k;
    ring.style.transform = `translate3d(${rx}px, ${ry}px, 0)`;

    if (Math.abs(x - rx) < 0.1 && Math.abs(y - ry) < 0.1) { raf = 0; return; }
    raf = requestAnimationFrame(tick);
  }

  function kick() {
    if (raf) return;
    last = performance.now();
    raf = requestAnimationFrame(tick);
  }

  window.addEventListener('pointermove', (e) => {
    // Disentuh dengan jari atau pena: kembali ke kursor bawaan
    if (e.pointerType !== 'mouse') { disable(); return; }

    x = e.clientX;
    y = e.clientY;

    if (!shown) {
      rx = x;
      ry = y;
      enable();
      setState(e.target);
    }

    dot.style.transform = `translate3d(${x}px, ${y}px, 0)`;
    kick();
  }, { passive: true });

  document.addEventListener('pointerover', (e) => {
    if (shown && e.pointerType === 'mouse') setState(e.target);
  });

  document.addEventListener('pointerdown', () => { if (shown) root.classList.add('cursor-pressed'); });
  document.addEventListener('pointerup', () => root.classList.remove('cursor-pressed'));

  // Mouse keluar dari jendela: sembunyikan; masuk lagi: tampilkan
  root.addEventListener('mouseleave', () => root.classList.remove('cursor-ready'));
  root.addEventListener('mouseenter', () => { if (shown) root.classList.add('cursor-ready'); });

  // Hemat tenaga saat tab tidak terlihat
  document.addEventListener('visibilitychange', () => {
    if (document.hidden && raf) { cancelAnimationFrame(raf); raf = 0; }
  });

  // Reduced-motion diaktifkan saat halaman sudah terbuka
  reduce.addEventListener('change', () => {
    if (!reduce.matches) return;
    disable();
    ring.remove();
    dot.remove();
  });
})();