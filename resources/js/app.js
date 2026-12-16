import './bootstrap';

const root = document.documentElement;

/* ---- Tema terang/gelap ---- */
const applyTheme = (theme) => {
  root.setAttribute('data-theme', theme);
  const meta = document.querySelector('meta[name="theme-color"]');
  if (meta) meta.setAttribute('content', theme === 'dark' ? '#0a1326' : '#f3f6fb');
};

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(next);
      try { localStorage.setItem('lantang-theme', next); } catch (e) { /* abaikan */ }
    });
  });

  /* ---- Header: bayangan saat scroll, sembunyi saat scroll turun ---- */
  const header = document.querySelector('[data-site-header]');
  if (header) {
    let lastY = window.scrollY;
    let ticking = false;
    const onScroll = () => {
      const y = window.scrollY;
      header.classList.toggle('is-scrolled', y > 8);
      const delta = y - lastY;
      if (y > 240 && delta > 6) header.classList.add('is-hidden');
      else if (delta < -6 || y < 240) header.classList.remove('is-hidden');
      lastY = y;
      ticking = false;
    };
    window.addEventListener('scroll', () => {
      if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
    }, { passive: true });
    onScroll();
  }

  /* ---- Rel kategori: gulir ke item aktif ---- */
  const active = document.querySelector('[data-nav-rail] .is-active');
  if (active && active.scrollIntoView) {
    const rail = active.closest('[data-nav-rail]');
    if (rail) rail.scrollLeft = Math.max(0, active.offsetLeft - 24);
  }

  /* ---- Pencarian cepat (dialog) ---- */
  const dialog = document.querySelector('[data-search-dialog]');
  if (dialog && typeof dialog.showModal === 'function') {
    const open = () => {
      if (!dialog.open) dialog.showModal();
      const input = dialog.querySelector('input[type="search"]');
      if (input) input.focus();
    };
    document.querySelectorAll('[data-search-open]').forEach((el) => {
      el.addEventListener('click', (e) => { e.preventDefault(); open(); });
    });
    dialog.querySelectorAll('[data-search-close]').forEach((el) => el.addEventListener('click', () => dialog.close()));
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
    document.addEventListener('keydown', (e) => {
      const tag = (document.activeElement && document.activeElement.tagName) || '';
      if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(tag) && !e.metaKey && !e.ctrlKey) {
        e.preventDefault();
        open();
      }
    });
  }

  /* ---- Progres baca artikel ---- */
  const bar = document.querySelector('[data-read-progress] span');
  const article = document.querySelector('[data-article-body]');
  if (bar && article) {
    const update = () => {
      const rect = article.getBoundingClientRect();
      const total = rect.height - window.innerHeight * 0.6;
      const done = Math.min(1, Math.max(0, (-rect.top + window.innerHeight * 0.3) / Math.max(total, 1)));
      bar.style.transform = 'scaleX(' + done.toFixed(3) + ')';
    };
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  /* ---- Tombol kembali ke atas ---- */
  const toTop = document.querySelector('[data-to-top]');
  if (toTop) {
    window.addEventListener('scroll', () => toTop.classList.toggle('is-visible', window.scrollY > 700), { passive: true });
    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }

  /* ---- Menu pengguna ---- */
  document.querySelectorAll('[data-user-menu]').forEach((wrap) => {
    const btn = wrap.querySelector('[data-user-menu-toggle]');
    const panel = wrap.querySelector('[data-user-menu-panel]');
    if (!btn || !panel) return;
    const close = () => { panel.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); };
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = panel.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', String(isOpen));
    });
    document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  });

  /* ---- Form demo & salin tautan ---- */
  document.querySelectorAll('[data-demo-submit]').forEach((button) => {
    button.addEventListener('click', () => {
      const form = button.closest('form');
      const note = form ? form.querySelector('[data-demo-note]') : null;
      if (note) note.textContent = button.getAttribute('data-demo-submit') || 'Fitur ini belum aktif.';
    });
  });

  document.querySelectorAll('[data-copy-link]').forEach((button) => {
    button.addEventListener('click', async () => {
      const text = button.getAttribute('data-copy-text') || window.location.href;
      const note = document.querySelector('[data-copy-note]');
      try {
        await navigator.clipboard.writeText(text);
        if (note) note.textContent = 'Tautan berhasil disalin.';
      } catch (e) {
        if (note) note.textContent = 'Gagal menyalin otomatis. Salin manual: ' + text;
      }
    });
  });
});

/* ---- Gambar rusak -> placeholder ---- */
document.addEventListener('error', (e) => {
  const el = e.target;
  if (el && el.tagName === 'IMG' && !el.dataset.fallbackApplied) {
    el.dataset.fallbackApplied = '1';
    el.src = '/images/placeholder-news.svg';
  }
}, true);
