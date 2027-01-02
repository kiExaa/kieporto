(() => {
  const dialog = document.getElementById('viewer');
  if (!dialog || typeof dialog.showModal !== 'function') return;

  const img = dialog.querySelector('[data-viewer-img]');
  const caption = dialog.querySelector('[data-viewer-caption]');
  const counter = dialog.querySelector('[data-viewer-counter]');
  const prev = dialog.querySelector('[data-viewer-prev]');
  const next = dialog.querySelector('[data-viewer-next]');
  const close = dialog.querySelector('[data-viewer-close]');

  let items = [];
  let index = 0;
  let opener = null;
  let startX = null;

  const show = (i) => {
    index = (i + items.length) % items.length;
    const el = items[index];
    img.src = el.dataset.full;
    img.alt = el.dataset.alt || '';
    caption.textContent = el.dataset.caption || '';
    counter.textContent = items.length > 1 ? `${index + 1} / ${items.length}` : '';
    prev.hidden = next.hidden = items.length < 2;
  };

  // Klik gambar berlabel data-viewer: kumpulkan semua gambar dalam grup yang sama
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-viewer]');
    if (!trigger) return;
    e.preventDefault();

    opener = trigger;
    items = Array.from(document.querySelectorAll(`[data-viewer="${CSS.escape(trigger.dataset.viewer)}"]`));
    show(items.indexOf(trigger));
    dialog.showModal();
  });

  prev.addEventListener('click', () => show(index - 1));
  next.addEventListener('click', () => show(index + 1));
  close.addEventListener('click', () => dialog.close());

  // Klik area gelap (di luar gambar) menutup viewer
  dialog.addEventListener('click', (e) => {
    if (e.target === dialog || e.target.classList.contains('viewer-stage')) dialog.close();
  });

  // Esc menutup viewer (bawaan browser); panah kiri dan kanan pindah gambar
  dialog.addEventListener('keydown', (e) => {
    if (items.length < 2) return;
    if (e.key === 'ArrowLeft') show(index - 1);
    if (e.key === 'ArrowRight') show(index + 1);
  });

  // Geser jari di HP
  dialog.addEventListener('touchstart', (e) => { startX = e.changedTouches[0].clientX; }, { passive: true });
  dialog.addEventListener('touchend', (e) => {
    if (startX === null || items.length < 2) return;
    const dx = e.changedTouches[0].clientX - startX;
    startX = null;
    if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
  }, { passive: true });

  // Saat ditutup: bersihkan gambar dan kembalikan fokus ke gambar asal
  dialog.addEventListener('close', () => {
    img.removeAttribute('src');
    opener?.focus();
  });
})();