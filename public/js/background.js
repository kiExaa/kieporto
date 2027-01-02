(() => {
  const canvas = document.getElementById('bg-canvas');
  const glow = document.getElementById('bg-mouse');
  const orbs = Array.from(document.querySelectorAll('.orb'));
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  const fine = window.matchMedia('(hover: hover) and (pointer: fine)');
  const small = window.matchMedia('(max-width: 860px)');

  // Reduced-motion: hanya gradient statis dari CSS
  if (!canvas || reduce.matches) return;

  const ctx = canvas.getContext('2d');
  if (!ctx) return;

  let w = 0, h = 0;
  let particles = [];
  let raf = 0;
  let last = 0;
  // x dan y = posisi kursor sebenarnya; cx dan cy = posisi yang dihaluskan
  const mouse = { x: 0, y: 0, cx: 0, cy: 0, active: false };

  const rand = (a, b) => a + Math.random() * (b - a);

  function resize() {
    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    w = window.innerWidth;
    h = window.innerHeight;
    canvas.width = Math.round(w * dpr);
    canvas.height = Math.round(h * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    // Jumlah partikel mengikuti luas layar, dan dibatasi lebih rendah di HP
    const count = Math.min(small.matches ? 24 : 64, Math.round((w * h) / (small.matches ? 42000 : 26000)));
    particles = Array.from({ length: count }, () => ({
      x: rand(0, w), y: rand(0, h),
      vx: rand(-14, 14), vy: rand(-20, -4),
      r: rand(0.6, 1.8), a: rand(0.2, 0.65),
      c: Math.random() < 0.12 ? '255,180,84' : '10,187,207',
    }));

    if (!mouse.active) { mouse.x = mouse.cx = w / 2; mouse.y = mouse.cy = h / 2; }
  }

  function frame(now) {
    raf = requestAnimationFrame(frame);
    const dt = Math.min((now - last) / 1000, 0.05);
    last = now;

    const lines = !small.matches;
    const useMouse = fine.matches && !small.matches;

    ctx.clearRect(0, 0, w, h);

    for (const p of particles) {
      p.x += p.vx * dt;
      p.y += p.vy * dt;

      // Partikel keluar dari sisi layar muncul kembali dari sisi seberang
      if (p.x < -10) p.x = w + 10; else if (p.x > w + 10) p.x = -10;
      if (p.y < -10) p.y = h + 10; else if (p.y > h + 10) p.y = -10;

      // Menjauh lembut dari kursor
      if (useMouse && mouse.active) {
        const dx = p.x - mouse.x, dy = p.y - mouse.y;
        const d2 = dx * dx + dy * dy;
        if (d2 < 14400) {
          const d = Math.sqrt(d2) || 1;
          const f = (120 - d) / 120;
          p.x += (dx / d) * f * 60 * dt;
          p.y += (dy / d) * f * 60 * dt;
        }
      }

      ctx.beginPath();
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(${p.c},${p.a})`;
      ctx.fill();
    }

    // Garis tipis antar partikel yang berdekatan (hanya di layar besar)
    if (lines) {
      ctx.lineWidth = 1;
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const a = particles[i], b = particles[j];
          const dx = a.x - b.x, dy = a.y - b.y;
          const d2 = dx * dx + dy * dy;
          if (d2 < 12100) {
            ctx.strokeStyle = `rgba(10,187,207,${(1 - Math.sqrt(d2) / 110) * 0.18})`;
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.lineTo(b.x, b.y);
            ctx.stroke();
          }
        }
      }
    }

    // Kursor dihaluskan agar gerakan cahaya terasa lembut
    const ease = Math.min(1, dt * 6);
    mouse.cx += (mouse.x - mouse.cx) * ease;
    mouse.cy += (mouse.y - mouse.cy) * ease;

    if (glow && useMouse) {
      glow.style.transform = `translate3d(${mouse.cx}px, ${mouse.cy}px, 0)`;
    }

    // Parallax bola cahaya: mengikuti scroll dan sedikit kursor (tidak dipakai di HP)
    if (!small.matches) {
      const sy = window.scrollY;
      for (const orb of orbs) {
        const depth = parseFloat(orb.dataset.depth) || 0.5;
        const ox = useMouse ? (mouse.cx - w / 2) * depth * -0.04 : 0;
        const oy = useMouse ? (mouse.cy - h / 2) * depth * -0.04 : 0;
        orb.style.transform = `translate3d(${ox}px, ${oy - sy * depth * 0.12}px, 0)`;
      }
    }
  }

  function start() {
    if (raf) return;
    last = performance.now();
    raf = requestAnimationFrame(frame);
  }

  function stop() {
    cancelAnimationFrame(raf);
    raf = 0;
  }

  window.addEventListener('pointermove', (e) => {
    if (e.pointerType !== 'mouse') return;
    mouse.x = e.clientX;
    mouse.y = e.clientY;
    mouse.active = true;
    if (glow) glow.classList.add('on');
  }, { passive: true });

  document.documentElement.addEventListener('mouseleave', () => {
    mouse.active = false;
    if (glow) glow.classList.remove('on');
  });

  let resizeTimer = 0;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(resize, 150);
  });

  // Hemat baterai: berhenti saat tab tidak terlihat
  document.addEventListener('visibilitychange', () => { document.hidden ? stop() : start(); });

  // Pengunjung mengaktifkan reduced-motion saat halaman sudah terbuka
  reduce.addEventListener('change', () => {
    if (!reduce.matches) return;
    stop();
    canvas.style.display = 'none';
    if (glow) glow.style.display = 'none';
  });

  resize();
  start();
})();