(() => {
  const root = document.querySelector('[data-world-select]');
  if (!root) return;

  const panels = Array.from(root.querySelectorAll('[data-panel]'));
  const tabs = root.querySelector('[data-tabs]');
  // Hanya satu kategori: tidak perlu pemilih
  if (!tabs || panels.length < 2) return;

  const buttons = panels.map((panel) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'world-tab';
    button.textContent = panel.dataset.title;
    button.setAttribute('aria-controls', panel.id);
    button.addEventListener('click', () => select(panel.id, true));
    tabs.appendChild(button);
    return button;
  });

  function select(id, updateHash) {
    panels.forEach((panel, i) => {
      const on = panel.id === id;
      panel.hidden = !on;
      buttons[i].setAttribute('aria-pressed', String(on));
    });
    if (updateHash) history.replaceState(null, '', '#' + id);
  }

  const fromHash = () => panels.find((panel) => '#' + panel.id === location.hash);

  // Buka dengan kategori dari alamat (/world#cat-hometown), atau yang pertama
  select((fromHash() || panels[0]).id, false);
  tabs.hidden = false;

  // Link ke kategori lain saat halaman sudah terbuka
  window.addEventListener('hashchange', () => {
    const panel = fromHash();
    if (panel) select(panel.id, false);
  });
})();