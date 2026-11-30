const tabs = Array.from(document.querySelectorAll('[data-simulator-tab]'));
const panels = Array.from(document.querySelectorAll('[data-simulator-panel]'));

function pilihTab(tab, pindahkanFokus = false) {
  const nilai = tab.dataset.simulatorTab;

  tabs.forEach((item) => {
    const aktif = item === tab;
    item.classList.toggle('is-aktif', aktif);
    item.setAttribute('aria-selected', String(aktif));
    item.tabIndex = aktif ? 0 : -1;
  });
  panels.forEach((panel) => {
    panel.hidden = panel.dataset.simulatorPanel !== nilai;
  });

  if (pindahkanFokus) tab.focus();
  if (typeof window.segarkanAnimasi === 'function') window.segarkanAnimasi();
}

tabs.forEach((tab, index) => {
  tab.addEventListener('click', () => pilihTab(tab));
  tab.addEventListener('keydown', (event) => {
    let tujuan = null;
    if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
      tujuan = tabs[(index + 1) % tabs.length];
    } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
      tujuan = tabs[(index - 1 + tabs.length) % tabs.length];
    } else if (event.key === 'Home') {
      tujuan = tabs[0];
    } else if (event.key === 'End') {
      tujuan = tabs[tabs.length - 1];
    }

    if (tujuan) {
      event.preventDefault();
      pilihTab(tujuan, true);
    }
  });
});
