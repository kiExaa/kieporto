(() => {
  // Reduced-motion atau browser lama: semua tampil langsung tanpa efek
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!('IntersectionObserver' in window)) return;

  const selector = [
    '.section-head',
    '.about-grid > *',
    '.timeline li',
    '.skills-grid > .card',
    '.featured-grid > *',
    '.project-grid > *',
    '.cert-grid > *',
    '.more',
    '#contact .card',
    '.detail-cover',
    '.detail-block',
    '.gallery figure',
  ].join(',');

  const limit = window.innerHeight * 0.92;

  // Hanya yang belum terlihat saat halaman dibuka; yang sudah terlihat tidak disentuh (tidak ada kedipan)
  const pending = Array.from(document.querySelectorAll(selector))
    .filter((el) => el.getBoundingClientRect().top > limit);

  // Jeda bertahap untuk saudara sekandung dalam satu grup (maksimal 5 langkah)
  const counts = new Map();
  pending.forEach((el) => {
    const i = counts.get(el.parentElement) || 0;
    counts.set(el.parentElement, i + 1);
    el.style.setProperty('--reveal-delay', Math.min(i, 5) * 80 + 'ms');
    el.classList.add('reveal');
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;

      const el = entry.target;
      observer.unobserve(el);
      el.classList.add('is-in');

      // Setelah selesai, lepas kelasnya supaya transisi bawaan elemen (misalnya efek hover) kembali normal
      el.addEventListener('transitionend', () => {
        el.classList.remove('reveal', 'is-in');
        el.style.removeProperty('--reveal-delay');
      }, { once: true });
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

  pending.forEach((el) => observer.observe(el));
})();