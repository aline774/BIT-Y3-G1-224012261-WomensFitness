document.addEventListener('DOMContentLoaded', () => {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ---------- Animated numbers and progress bars ----------
  const counters = $$('[data-count]').map(el => ({ el, to: +el.dataset.count || 0, suffix: el.dataset.suffix || '' }));
  const bars = $$('[data-bar]').map(el => ({ el, w: el.style.width }));
  if (!reduce) { counters.forEach(c => c.el.textContent = '0' + c.suffix); bars.forEach(b => b.el.style.width = '0'); }
  let animated = false;
  function runAnimations() {
    if (animated) return; animated = true;
    bars.forEach(b => requestAnimationFrame(() => { b.el.style.width = b.w; }));
    counters.forEach(c => {
      if (reduce) { c.el.textContent = c.to.toLocaleString() + c.suffix; return; }
      const t0 = performance.now();
      const step = now => {
        const p = Math.min(1, (now - t0) / 900);
        c.el.textContent = Math.round(c.to * (1 - Math.pow(1 - p, 3))).toLocaleString() + c.suffix;
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    });
  }

  // ---------- Modals (plain overlays: visible by default, hidden with [hidden]) ----------
  let lastFocus = null;
  const visible = () => $$('.modal').filter(m => !m.hidden);
  function openModal(m) {
    lastFocus = document.activeElement; m.hidden = false; m.classList.remove('is-closing');
    document.body.classList.add('modal-open');
    const f = $('[data-continue]', m) || $('.prompt-role', m) || $('.modal-panel a,.modal-panel button', m); if (f) f.focus();
  }
  function closeModal(m) {
    if (m.hidden || m.classList.contains('is-closing')) return;
    m.classList.add('is-closing');
    setTimeout(() => {
      m.hidden = true; m.classList.remove('is-closing');
      if (!visible().length) document.body.classList.remove('modal-open');
      m.dispatchEvent(new Event('modalclose'));
      if (lastFocus && lastFocus.focus) lastFocus.focus();
    }, reduce ? 0 : 170);
  }
  $$('.modal').forEach(m => {
    m.addEventListener('mousedown', e => { if (e.target === m) closeModal(m); });
    $$('[data-close-modal]', m).forEach(b => b.addEventListener('click', e => { e.preventDefault(); closeModal(m); }));
  });
  document.addEventListener('keydown', e => {
    const m = visible().pop(); if (!m) return;
    if (e.key === 'Escape') closeModal(m);
    if (e.key === 'Tab') { // keep focus inside the dialog
      const f = $$('a[href],button:not([disabled])', m).filter(x => !x.hidden && x.offsetParent !== null);
      if (!f.length) return;
      const first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  // Welcome dialog: "Welcome, <name>" then Continue to dashboard
  const welcome = $('#welcomeModal');
  if (welcome) {
    welcome.addEventListener('modalclose', runAnimations);
    openModal(welcome);
    const go = $('[data-continue]', welcome);
    go.addEventListener('click', e => {
      const t = new URL(go.href, location.href);
      if (t.pathname === location.pathname && t.search === location.search) { e.preventDefault(); closeModal(welcome); }
    });
  } else {
    runAnimations();
    const prompt = $('#loginPrompt'); if (prompt) openModal(prompt);   // logged-out visitors on the home page
  }

  // ---------- Colour themes ----------
  const themes = ['teal', 'indigo', 'violet', 'orange', 'rose'];
  const setTheme = t => {
    document.documentElement.dataset.theme = t;
    try { localStorage.setItem('fitherTheme', t); } catch (e) {}
    $$('[data-theme-set]').forEach(b => b.setAttribute('aria-pressed', b.dataset.themeSet === t));
  };
  const cur = () => document.documentElement.dataset.theme || 'teal';
  setTheme(cur());
  $$('[data-theme-set]').forEach(b => b.addEventListener('click', () => setTheme(b.dataset.themeSet)));

  // ---------- Interactive home page ----------
  const hero = $('.hero');
  if (hero) {
    hero.addEventListener('mousemove', e => {
      const r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      hero.style.setProperty('--mx', (x * 100) + '%'); hero.style.setProperty('--my', (y * 100) + '%');
      const c = $('.circle', hero); if (c && !reduce) c.style.transform = `translate(${(x - .5) * 16}px,${(y - .5) * 16}px) rotate(${(x - .5) * 8}deg)`;
    });
    const circle = $('.circle', hero);
    if (circle) circle.addEventListener('click', () => setTheme(themes[(themes.indexOf(cur()) + 1) % themes.length]));
  }
  if ('IntersectionObserver' in window && !reduce) {
    const io = new IntersectionObserver(es => es.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } }), { threshold: .15 });
    $$('.section .card, .section h2').forEach((el, i) => { el.classList.add('reveal'); el.style.transitionDelay = (i % 3) * 90 + 'ms'; io.observe(el); });
  }

  // ---------- Greeting by time of day ----------
  const h = new Date().getHours();
  $$('[data-greeting]').forEach(el => el.textContent = h < 12 ? 'Good morning' : h < 18 ? 'Good afternoon' : 'Good evening');

  // ---------- Rotating hero words ----------
  $$('[data-rotate]').forEach(el => {
    const words = (el.dataset.words || '').split('|').filter(Boolean); if (words.length < 2 || reduce) return;
    let i = 0;
    setInterval(() => {
      el.classList.add('swap');
      setTimeout(() => { i = (i + 1) % words.length; el.textContent = words[i]; el.classList.remove('swap'); }, 250);
    }, 2600);
  });

  // ---------- Mobile menu, password toggle ----------
  const toggle = $('.nav-toggle'), nav = $('#mainNav');
  if (toggle && nav) toggle.addEventListener('click', () => toggle.setAttribute('aria-expanded', nav.classList.toggle('open')));
  $$('[data-toggle-password]').forEach(b => b.addEventListener('click', () => {
    const input = b.previousElementSibling, show = input.type === 'password';
    input.type = show ? 'text' : 'password'; b.textContent = show ? 'Hide' : 'Show';
  }));

  // ---------- Workspace sidebar active state ----------
  const sideLinks = $$('.sidebar-nav a');
  if (sideLinks.length) {
    sideLinks.forEach(a => {
      const u = new URL(a.href, location.href);
      const samePage = u.pathname === location.pathname;
      const sameSection = u.hash && (u.hash === location.hash || u.hash === '#panel-' + location.hash.slice(1));
      const dashboardDefault = !u.hash && samePage && !location.hash;
      a.classList.toggle('active', samePage && (sameSection || dashboardDefault));
    });
  }

  // ---------- Tabs (with #hash) ----------
  const tabs = $$('[role="tab"][data-tab]');
  function showTab(name) {
    tabs.forEach(t => t.setAttribute('aria-selected', t.dataset.tab === name));
    $$('.tab-panel').forEach(p => p.hidden = p.id !== 'panel-' + name);
    history.replaceState(null, '', '#' + name);
  }
  tabs.forEach(t => t.addEventListener('click', () => showTab(t.dataset.tab)));
  if (tabs.length) {
    const hash = location.hash.replace('#panel-', '#');
    if (tabs.some(t => '#' + t.dataset.tab === hash)) showTab(hash.slice(1));
  }
  $$('[data-goto]').forEach(b => b.addEventListener('click', () => {
    showTab(b.dataset.goto);
    const chip = b.dataset.filter && $(`#panel-${b.dataset.goto} [data-filter-value="${b.dataset.filter}"]`);
    if (chip) chip.click();
    $('#panel-' + b.dataset.goto).scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
  }));

  // ---------- Interactive lists: search, filter chips, sort, paging, export, details ----------
  $$('[data-list]').forEach(root => {
    const items = $$('[data-item]', root); if (!items.length) return;
    const body = items[0].parentElement, size = +root.dataset.pageSize || 0;
    const q = $('[data-list-search]', root), chips = $$('[data-filter-value]', root);
    const more = $('[data-list-more]', root), count = $('[data-list-count]', root), empty = $('[data-list-empty]', root);
    let filter = { key: '', val: 'all' }, limit = size || Infinity, matches = items;

    function render() {
      const term = (q ? q.value : '').trim().toLowerCase();
      matches = items.filter(i => (!term || i.textContent.toLowerCase().includes(term)) && (filter.val === 'all' || i.dataset[filter.key] === filter.val));
      items.forEach(i => i.hidden = true);
      matches.slice(0, limit).forEach(i => i.hidden = false);
      if (count) count.textContent = `Showing ${Math.min(matches.length, limit)} of ${matches.length}` + (matches.length !== items.length ? ` (${items.length} total)` : '');
      if (empty) empty.hidden = matches.length > 0;
      if (more) more.hidden = matches.length <= limit;
    }
    const reset = () => { limit = size || Infinity; render(); };
    if (q) q.addEventListener('input', reset);
    chips.forEach(c => c.addEventListener('click', () => {
      chips.forEach(x => { x.classList.toggle('active', x === c); x.setAttribute('aria-pressed', x === c); });
      filter = { key: c.dataset.filterKey, val: c.dataset.filterValue }; reset();
    }));
    if (more) more.addEventListener('click', () => { limit += size; render(); });

    const ths = $$('th[data-sort]', root);
    ths.forEach(th => {
      const sort = () => {
        const dir = th.dataset.dir === 'asc' ? 'desc' : 'asc', num = th.dataset.sort === 'num', idx = th.cellIndex;
        ths.forEach(x => { x.dataset.dir = ''; x.removeAttribute('aria-sort'); });
        th.dataset.dir = dir; th.setAttribute('aria-sort', dir === 'asc' ? 'ascending' : 'descending');
        const val = i => { const c = i.cells[idx], v = c.dataset.v !== undefined ? c.dataset.v : c.textContent.trim(); return num ? (parseFloat(v) || 0) : v.toLowerCase(); };
        items.sort((a, b) => (val(a) > val(b) ? 1 : val(a) < val(b) ? -1 : 0) * (dir === 'asc' ? 1 : -1));
        items.forEach(i => body.appendChild(i)); render();
      };
      th.tabIndex = 0; th.addEventListener('click', sort);
      th.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); sort(); } });
    });

    const exp = $('[data-list-export]', root);
    if (exp) exp.addEventListener('click', () => {
      const table = $('table', root);
      const rows = [[...table.tHead.rows[0].cells].map(c => c.textContent.trim()), ...matches.map(r => [...r.cells].map(c => c.textContent.trim().replace(/\s+/g, ' ')))];
      const csv = rows.map(r => r.map(v => '"' + v.replace(/"/g, '""') + '"').join(',')).join('\r\n');
      const a = document.createElement('a');
      a.href = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv' }));
      a.download = (root.dataset.export || 'export') + '.csv'; a.click();
      setTimeout(() => URL.revokeObjectURL(a.href), 500);
    });

    // Row click -> detail dialog
    const dlg = root.dataset.detail ? $(root.dataset.detail) : null;
    if (dlg) {
      const open = row => {
        const d = row.dataset;
        $$('[data-fill]', dlg).forEach(el => el.textContent = el.dataset.fill === 'initial' ? (Array.from(d.name || '?')[0] || '?').toUpperCase() : (d[el.dataset.fill] || ''));
        $$('[data-only]', dlg).forEach(el => el.hidden = el.dataset.only !== d.role);
        $('[data-fill-mail]', dlg).href = 'mailto:' + d.email;
        const cp = $('[data-copy]', dlg); cp.textContent = 'Copy email';
        cp.onclick = () => {
          const done = () => { cp.textContent = 'Copied ✓'; };
          if (navigator.clipboard) navigator.clipboard.writeText(d.email).then(done, () => {}); else done();
        };
        openModal(dlg);
      };
      items.forEach(r => {
        r.tabIndex = 0; r.classList.add('clickable');
        r.addEventListener('click', () => open(r));
        r.addEventListener('keydown', e => { if (e.key === 'Enter') open(r); });
      });
    }
    render();
  });

  // ---------- Existing behaviours ----------
  const search = $('#programSearch'), cards = $$('.program-card'), noMatches = $('#noMatches');
  if (search) search.addEventListener('input', () => {
    const term = search.value.trim().toLowerCase(); let visible = 0;
    cards.forEach(card => { const m = (card.dataset.search || '').includes(term); card.hidden = !m; if (m) visible++; });
    if (noMatches) noMatches.hidden = visible !== 0;
  });
  $$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
  $$('form').forEach(form => form.addEventListener('submit', () => {
    const b = $('button[type="submit"],button:not([type])', form);
    if (b && form.checkValidity()) { b.dataset.originalText = b.textContent; b.textContent = 'Please wait…'; b.disabled = true; }
  }));
  window.addEventListener('pageshow', e => { if (e.persisted) $$('button:disabled[data-original-text]').forEach(b => { b.textContent = b.dataset.originalText; b.disabled = false; }); });
  $$('.alert').forEach(a => {
    a.addEventListener('click', () => a.remove());
    setTimeout(() => { a.classList.add('fade-out'); setTimeout(() => a.remove(), 350); }, 6000);
  });
});
