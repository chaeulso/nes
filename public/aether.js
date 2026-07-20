/* =============================================================
   AETHER THEME — runtime v3.0
   Sidebar + topbar + theme toggle + sky + node stats.
   Loaded via dashboard.wrapper script tag.
   Wraps everything in DOMContentLoaded + RAF to ensure DOM
   is ready even when the wrapper renders before main.js.
   ============================================================= */
(function () {
  'use strict';

  var STORAGE_KEY = 'aether.theme';
  var ACCENT_KEY  = 'aether.accent';

  function $(s, root) { return (root || document).querySelector(s); }
  function $$(s, root) { return Array.prototype.slice.call((root || document).querySelectorAll(s)); }

  function getStoredTheme() {
    try { return localStorage.getItem(STORAGE_KEY); } catch (e) { return null; }
  }
  function systemPrefersDark() {
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
  }
  function effectiveTheme() {
    var stored = getStoredTheme();
    if (stored === 'light' || stored === 'dark') return stored;
    return systemPrefersDark() ? 'dark' : 'light';
  }
  function applyTheme(theme) {
    var root = document.documentElement;
    root.classList.remove('aether-light', 'aether-dark');
    root.classList.add('aether-' + theme);
    root.setAttribute('data-aether-theme', theme);
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', theme === 'dark' ? '#0a1024' : '#4f7cff');
  }

  var ACCENTS = {
    sky:    { a1: '#4f7cff', a2: '#7cc2ff' },
    indigo: { a1: '#6366f1', a2: '#93a5fd' },
    cyan:   { a1: '#0891b2', a2: '#67e8f9' },
    violet: { a1: '#8b5cf6', a2: '#c0a4fc' },
    mint:   { a1: '#10b981', a2: '#6ee7b7' },
    rose:   { a1: '#f43f5e', a2: '#fda4af' },
    amber:  { a1: '#f59e0b', a2: '#fcd34d' }
  };
  function applyAccent(accentId) {
    var preset = ACCENTS[accentId] || ACCENTS.sky;
    var root = document.documentElement;
    root.style.setProperty('--aether-accent-1', preset.a1);
    root.style.setProperty('--aether-accent-2', preset.a2);
  }

  function isLoginPage() {
    var p = (window.location.pathname || '').toLowerCase();
    return p.indexOf('/auth/login') !== -1
        || p.indexOf('/auth/password') !== -1
        || p.indexOf('/auth/checkpoint') !== -1
        || p.indexOf('/auth/reset') !== -1
        || p.indexOf('/auth/two-factor') !== -1;
  }

  /* Sidebar */
  function buildSidebar() {
    if ($('#aether-sidebar') || isLoginPage()) return;
    var cfg = window.AETHER_CONFIG || {};
    var isAdmin = (window.AETHER_USER && window.AETHER_USER.isAdmin) ||
                  (document.querySelector('meta[name="aether-is-admin"]') || {}).content === '1' ||
                  /\/admin(\/|$)/.test(window.location.pathname);

    var sb = document.createElement('aside');
    sb.id = 'aether-sidebar';
    sb.setAttribute('aria-label', 'Aether sidebar');
    var logoHtml = cfg.brandLogo
      ? '<img src="' + cfg.brandLogo + '" alt="">'
      : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
        '<path d="M3 12c0-4.5 4-8 9-8 2 0 3.5.5 5 1.5"/>' +
        '<path d="M21 8c1 1.2 1.5 2.5 1.5 4 0 4.5-4 8-9 8-1.4 0-2.7-.2-3.9-.7"/>' +
        '<circle cx="17" cy="6" r="1.5"/>' +
        '</svg>';
    sb.innerHTML =
      '<div class="aether-sidebar-logo">' +
        '<div class="aether-logo-mark" id="aether-logo-mark">' + logoHtml + '</div>' +
        '<div>' +
          '<div class="aether-logo-text" id="aether-brand-name">' + (cfg.brandName || 'Aether') + '</div>' +
          '<div class="aether-logo-sub" id="aether-brand-tagline">' + (cfg.brandTagline || 'Game Panel') + '</div>' +
        '</div>' +
      '</div>' +
      '<div class="aether-sidebar-divider"></div>' +
      '<nav class="aether-sidebar-nav" id="aether-nav">' +
        '<a class="aether-nav-item" data-route="dashboard" href="/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg><span>Dashboard</span></a>' +
        '<a class="aether-nav-item" data-route="servers" href="/servers"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="8" rx="2"/><rect x="2" y="13" width="20" height="8" rx="2"/><line x1="6" y1="7" x2="6.01" y2="7"/><line x1="6" y1="17" x2="6.01" y2="17"/></svg><span>Servers</span></a>' +
        '<a class="aether-nav-item" data-route="console" href="/console"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg><span>Console</span></a>' +
        '<a class="aether-nav-item" data-route="files" href="/files"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg><span>Files</span></a>' +
        '<a class="aether-nav-item" data-route="backups" href="/backups"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v6a9 3 0 0 0 18 0V5"/><path d="M3 11v6a9 3 0 0 0 18 0v-6"/></svg><span>Backups</span></a>' +
        '<a class="aether-nav-item" data-route="settings" href="/settings"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg><span>Settings</span></a>' +
        (isAdmin ? '<a class="aether-nav-item aether-nav-admin" data-route="admin" href="/admin"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg><span>Admin Panel</span><span class="aether-nav-badge">ADMIN</span></a>' : '') +
      '</nav>' +
      '<div class="aether-sidebar-footer">' +
        '<a class="aether-nav-item aether-nav-footer" data-route="account" href="/account"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><span>Account</span></a>' +
        '<a class="aether-nav-item aether-nav-footer" data-route="logout" href="/auth/logout"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg><span>Logout</span></a>' +
      '</div>';
    document.body.appendChild(sb);

    var toggle = document.createElement('button');
    toggle.id = 'aether-sidebar-toggle';
    toggle.type = 'button';
    toggle.title = 'Toggle sidebar';
    toggle.setAttribute('aria-label', 'Toggle sidebar');
    toggle.innerHTML =
      '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">' +
        '<line class="aether-bar-1" x1="4"  y1="6"  x2="20" y2="6"/>' +
        '<line class="aether-bar-2" x1="4"  y1="12" x2="20" y2="12"/>' +
        '<line class="aether-bar-3" x1="4"  y1="18" x2="20" y2="18"/>' +
      '</svg>';
    document.body.appendChild(toggle);
    document.body.classList.add('aether-sidebar-open');

    toggle.addEventListener('click', function () {
      var collapsed = sb.classList.toggle('aether-collapsed');
      document.body.classList.toggle('aether-sidebar-open', !collapsed);
      document.body.classList.toggle('aether-sidebar-collapsed', collapsed);
      toggle.setAttribute('aria-expanded', String(!collapsed));
    });
    toggle.setAttribute('aria-expanded', 'true');

    if (window.innerWidth < 1024) {
      sb.classList.add('aether-collapsed');
      document.body.classList.remove('aether-sidebar-open');
      document.body.classList.add('aether-sidebar-collapsed');
      toggle.setAttribute('aria-expanded', 'false');
    }
  }

  /* Theme toggle */
  function injectToggle() {
    if ($('#aether-theme-toggle') || isLoginPage()) return;
    var btn = document.createElement('button');
    btn.id = 'aether-theme-toggle';
    btn.type = 'button';
    btn.title = 'Toggle theme';
    btn.setAttribute('aria-label', 'Toggle theme');
    btn.innerHTML =
      '<svg class="aether-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
        '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>' +
      '</svg>' +
      '<svg class="aether-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
        '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>' +
      '</svg>';
    btn.addEventListener('click', function () {
      var current = getStoredTheme() || (systemPrefersDark() ? 'dark' : 'light');
      var next = current === 'dark' ? 'light' : 'dark';
      try { localStorage.setItem(STORAGE_KEY, next); } catch (e) {}
      applyTheme(next);
    });
    document.body.appendChild(btn);
  }

  /* Sky */
  function buildSky() {
    if ($('#aether-sky') || isLoginPage()) return;
    var sky = document.createElement('div');
    sky.id = 'aether-sky';
    sky.innerHTML =
      '<div class="aether-sun"></div>' +
      '<div class="aether-cloud c1"></div>' +
      '<div class="aether-cloud c2"></div>' +
      '<div class="aether-cloud c3"></div>' +
      '<div class="aether-cloud c4"></div>' +
      '<div class="aether-cloud c5"></div>';
    document.body.appendChild(sky);
  }
  function buildNight() {
    if ($('#aether-night') || isLoginPage()) return;
    var night = document.createElement('div');
    night.id = 'aether-night';
    night.innerHTML =
      '<div class="aether-nebula n1"></div>' +
      '<div class="aether-nebula n2"></div>' +
      '<div class="aether-nebula n3"></div>' +
      '<div class="aether-moon"></div>' +
      '<div id="aether-stars"></div>';
    document.body.appendChild(night);
    var stars = $('#aether-stars', night);
    var frag = document.createDocumentFragment();
    for (var i = 0; i < 60; i++) {
      var s = document.createElement('div');
      s.className = 'aether-star' + (Math.random() < 0.10 ? ' hero' : '');
      var size = Math.random() * 1.8 + 0.5;
      s.style.width = size + 'px';
      s.style.height = size + 'px';
      s.style.left = (Math.random() * 100) + '%';
      s.style.top = (Math.random() * 100) + '%';
      s.style.animationDuration = (2 + Math.random() * 3) + 's';
      s.style.animationDelay = (Math.random() * 4) + 's';
      frag.appendChild(s);
    }
    stars.appendChild(frag);
  }

  /* Sky CSS injected as a style tag (we want it to be in the body so it
     can use z-index 1, behind everything) — keep it lightweight inline. */
  function injectSkyCss() {
    if (document.getElementById('aether-sky-css')) return;
    var css = document.createElement('style');
    css.id = 'aether-sky-css';
    css.textContent =
      '#aether-sky, #aether-night{position:fixed;top:0;left:0;width:100vw;height:100vh;pointer-events:none;z-index:1;overflow:hidden;contain:strict;}' +
      ':root.aether-light #aether-sky, html[data-aether-theme="light"] #aether-sky{display:block;}' +
      ':root.aether-dark #aether-sky, html[data-aether-theme="dark"] #aether-sky{display:none;}' +
      ':root.aether-light #aether-night, html[data-aether-theme="light"] #aether-night{display:none;}' +
      ':root.aether-dark #aether-night, html[data-aether-theme="dark"] #aether-night{display:block;}' +
      '.aether-sun{position:absolute;top:60px;right:80px;width:110px;height:110px;border-radius:50%;background:radial-gradient(circle at 30% 30%,#FFE89A,#FFD66B 60%,#FFB347 100%);box-shadow:0 0 40px rgba(255,214,107,.55),0 0 90px rgba(255,214,107,.30),0 0 140px rgba(255,214,107,.18);animation:aether-sun-glow 6s ease-in-out infinite;}' +
      '@keyframes aether-sun-glow{0%,100%{box-shadow:0 0 40px rgba(255,214,107,.55),0 0 90px rgba(255,214,107,.30),0 0 140px rgba(255,214,107,.18);}50%{box-shadow:0 0 60px rgba(255,214,107,.70),0 0 120px rgba(255,214,107,.40),0 0 180px rgba(255,214,107,.22);}}' +
      '.aether-cloud{position:absolute;background:rgba(255,255,255,.85);border-radius:999px;filter:blur(2px);box-shadow:30px 8px 0 -2px rgba(255,255,255,.85),60px 0 0 -4px rgba(255,255,255,.85),-25px 4px 0 -2px rgba(255,255,255,.85);animation:aether-cloud-drift linear infinite;opacity:.85;}' +
      '.aether-cloud.c1{width:80px;height:22px;top:18%;left:-120px;animation-duration:90s;opacity:.75;}' +
      '.aether-cloud.c2{width:120px;height:28px;top:32%;left:-180px;animation-duration:130s;animation-delay:12s;opacity:.85;}' +
      '.aether-cloud.c3{width:100px;height:24px;top:52%;left:-150px;animation-duration:110s;animation-delay:30s;opacity:.70;}' +
      '.aether-cloud.c4{width:90px;height:20px;top:72%;left:-130px;animation-duration:100s;animation-delay:55s;opacity:.65;}' +
      '.aether-cloud.c5{width:70px;height:18px;top:88%;left:-110px;animation-duration:85s;animation-delay:70s;opacity:.55;}' +
      '@keyframes aether-cloud-drift{from{transform:translateX(0);}to{transform:translateX(calc(100vw + 300px));}}' +
      '.aether-moon{position:absolute;top:60px;right:90px;width:90px;height:90px;border-radius:50%;background:radial-gradient(circle at 35% 35%,#f1f5ff,#cbd5e1 60%,#94a3b8 100%);box-shadow:0 0 30px rgba(241,245,255,.30),0 0 80px rgba(241,245,255,.15);animation:aether-moon-glow 7s ease-in-out infinite;}' +
      '.aether-moon::before{content:"";position:absolute;top:8px;right:12px;width:70px;height:70px;border-radius:50%;background:var(--aether-page-bg);transform:translate(15px,-8px);}' +
      '@keyframes aether-moon-glow{0%,100%{box-shadow:0 0 30px rgba(241,245,255,.30),0 0 80px rgba(241,245,255,.15);}50%{box-shadow:0 0 50px rgba(241,245,255,.45),0 0 120px rgba(241,245,255,.22);}}' +
      '.aether-star{position:absolute;background:#fff;border-radius:50%;animation:aether-star-twinkle ease-in-out infinite;box-shadow:0 0 6px var(--aether-star-glow,#7AA2FF);}' +
      '.aether-star.hero{box-shadow:0 0 12px var(--aether-star-glow,#7AA2FF),0 0 24px var(--aether-star-glow,#7AA2FF);}' +
      '@keyframes aether-star-twinkle{0%,100%{opacity:.25;transform:scale(.85);}50%{opacity:1;transform:scale(1.15);}}' +
      '.aether-nebula{position:absolute;width:600px;height:600px;border-radius:50%;filter:blur(80px);opacity:.20;animation:aether-nebula-drift 40s ease-in-out infinite;}' +
      '.aether-nebula.n1{top:5%;left:-10%;background:radial-gradient(circle,#6366f1 0%,transparent 70%);animation-delay:0s;}' +
      '.aether-nebula.n2{top:40%;right:-15%;background:radial-gradient(circle,#8b5cf6 0%,transparent 70%);animation-delay:15s;}' +
      '.aether-nebula.n3{bottom:-10%;left:30%;background:radial-gradient(circle,#7AA2FF 0%,transparent 70%);animation-delay:25s;}' +
      '@keyframes aether-nebula-drift{0%,100%{transform:translate(0,0);}50%{transform:translate(60px,40px);}}';
    document.head.appendChild(css);
  }

  /* Active nav highlight */
  function highlightActiveNav() {
    var path = (window.location.pathname || '/').replace(/\/+$/, '') || '/';
    $$('#aether-nav .aether-nav-item').forEach(function (el) {
      var href = (el.getAttribute('href') || '').replace(/\/+$/, '') || '/';
      el.classList.toggle('aether-active', href === path || (href !== '/' && path.indexOf(href) === 0));
    });
  }

  /* Logout confirm */
  function attachLogoutConfirm() {
    var link = $('#aether-sidebar [data-route="logout"]');
    if (!link) return;
    link.addEventListener('click', function (e) {
      e.preventDefault();
      var href = link.getAttribute('href') || '/auth/logout';
      if (document.getElementById('aether-confirm-root')) return;
      var wrap = document.createElement('div');
      wrap.id = 'aether-confirm-root';
      wrap.innerHTML =
        '<div class="aether-confirm-backdrop" id="aether-confirm-backdrop">' +
          '<div class="aether-confirm" role="alertdialog" aria-modal="true">' +
            '<div class="aether-confirm-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></div>' +
            '<h3>Log out of Aether?</h3>' +
            '<p>You will need to sign in again to manage your servers.</p>' +
            '<div class="aether-confirm-actions">' +
              '<button class="aether-confirm-cancel" type="button" id="aether-confirm-cancel">Cancel</button>' +
              '<button class="aether-confirm-ok" type="button" id="aether-confirm-ok">Log out</button>' +
            '</div>' +
          '</div>' +
        '</div>';
      document.body.appendChild(wrap);
      function close() { if (wrap.parentNode) wrap.parentNode.removeChild(wrap); }
      document.getElementById('aether-confirm-cancel').addEventListener('click', close);
      document.getElementById('aether-confirm-backdrop').addEventListener('click', function (e) { if (e.target === this) close(); });
      document.getElementById('aether-confirm-ok').addEventListener('click', function () {
        close();
        try { window.location.href = href; } catch (e) {}
      });
    });
  }

  /* Bootstrap */
  function boot() {
    try { applyAccent(localStorage.getItem(ACCENT_KEY) || 'sky'); } catch (e) {}
    applyTheme(effectiveTheme());

    // CSS-only theme handles login, but we still need the runtime
    // for dashboard sidebar / topbar / sky / toggle.
    if (isLoginPage()) return;

    injectSkyCss();
    buildSidebar();
    injectToggle();
    buildSky();
    buildNight();
    highlightActiveNav();
    attachLogoutConfirm();
  }

  // Run ASAP. If DOM not ready, wait. If already ready, run now.
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }

  // Also re-run on system theme change
  if (window.matchMedia) {
    var mq = window.matchMedia('(prefers-color-scheme: dark)');
    var handler = function () { if (!getStoredTheme()) applyTheme(mq.matches ? 'dark' : 'light'); };
    if (mq.addEventListener) mq.addEventListener('change', handler);
    else if (mq.addListener) mq.addListener(handler);
  }
})();
