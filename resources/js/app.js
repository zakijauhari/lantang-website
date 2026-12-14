import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.getElementById('main-nav');

  if (toggle && nav) {
    const closeNav = () => {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    };
    toggle.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(isOpen));
    });
    nav.querySelectorAll('a').forEach((a) => a.addEventListener('click', closeNav));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeNav(); });
    window.addEventListener('resize', () => {
      if (window.innerWidth > 760) closeNav();
    });
  }

  document.querySelectorAll('[data-demo-submit]').forEach((button) => {
    button.addEventListener('click', () => {
      const form = button.closest('form');
      const note = form ? form.querySelector('[data-demo-note]') : null;
      if (note) {
        note.textContent = button.getAttribute('data-demo-submit') || 'Fitur ini belum aktif.';
      }
    });
  });

  document.querySelectorAll('[data-copy-link]').forEach((button) => {
    button.addEventListener('click', async () => {
      const text = button.getAttribute('data-copy-text') || window.location.href;
      const note = button.parentElement?.querySelector('[data-copy-note]');
      try {
        await navigator.clipboard.writeText(text);
        if (note) note.textContent = 'Tautan berhasil disalin.';
      } catch (e) {
        if (note) note.textContent = 'Gagal menyalin otomatis. Silakan salin manual: ' + text;
      }
    });
  });

  document.querySelectorAll('[data-user-menu]').forEach((wrap) => {
    const btn = wrap.querySelector('[data-user-menu-toggle]');
    const panel = wrap.querySelector('[data-user-menu-panel]');
    if (!btn || !panel) return;
    const close = () => { panel.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); };
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = panel.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', close);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  });
});