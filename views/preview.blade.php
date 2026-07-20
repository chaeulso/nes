<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Aether — Live preview</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  :root {
    --acc1: {{ ($brand['accent'] === 'custom' && preg_match('/^#[0-9a-fA-F]{6}$/', $brand['a1'])) ? $brand['a1'] : '#4f7cff' }};
    --acc2: {{ ($brand['accent'] === 'custom' && preg_match('/^#[0-9a-fA-F]{6}$/', $brand['a2'])) ? $brand['a2'] : '#7cc2ff' }};
  }
</style>
<link rel="stylesheet" href="/extensions/aether/aether.css">
<style>
  body { margin: 0; }
  .aether-pv-wrap { margin-left: 280px; padding: 16px 28px 60px; min-height: 100vh; position: relative; z-index: 30; max-width: 1180px; box-sizing: border-box; }
  @media (max-width: 1023px) { .aether-pv-wrap { margin-left: 0; padding: 12px 14px 60px; } }

  .aether-pv-topbar {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 18px; margin-bottom: 22px;
    background: var(--aether-glass-bg);
    -webkit-backdrop-filter: var(--aether-glass-blur);
    backdrop-filter: var(--aether-glass-blur);
    border: 1px solid var(--aether-glass-border);
    border-radius: 16px;
    box-shadow: var(--aether-shadow);
    position: relative;
    overflow: hidden;
  }
  .aether-pv-topbar::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: var(--aether-accent-grad); opacity: 0.6; }
  .aether-pv-topbar > * { position: relative; z-index: 1; }
  .aether-pv-tb-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
  .aether-pv-tb-hamburger { width: 34px; height: 34px; border-radius: 10px; background: color-mix(in srgb, var(--aether-accent-soft) 80%, transparent); border: 1px solid var(--aether-glass-border); color: var(--aether-accent-1); display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; }
  .aether-pv-tb-hamburger svg { width: 16px; height: 16px; }
  .aether-pv-tb-title { font-family: var(--aether-font-display); font-weight: 700; font-size: 17px; color: var(--aether-text-strong); }
  .aether-pv-tb-sub { font-size: 12px; color: var(--aether-text-muted); margin-top: 2px; }
  .aether-pv-tb-stats { display: flex; align-items: center; gap: 16px; padding-left: 16px; margin-left: 4px; border-left: 1px solid var(--aether-divider-soft); }
  .aether-pv-tb-stat { display: flex; align-items: center; gap: 5px; font-size: 11.5px; color: var(--aether-text-soft); font-weight: 600; }
  .aether-pv-tb-stat svg { width: 13px; height: 13px; color: var(--aether-accent-1); }
  .aether-pv-tb-stat strong { color: var(--aether-text-strong); font-weight: 700; }
  .aether-pv-tb-search { flex: 1; max-width: 320px; display: flex; align-items: center; gap: 8px; padding: 7px 12px; background: color-mix(in srgb, var(--aether-glass-bg) 60%, transparent); border: 1px solid var(--aether-glass-border); border-radius: 10px; }
  .aether-pv-tb-search svg { width: 14px; height: 14px; color: var(--aether-text-muted); }
  .aether-pv-tb-search input { flex: 1; background: transparent; border: 0; outline: none; color: var(--aether-text-strong); font-size: 12.5px; font-family: inherit; }
  .aether-pv-tb-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; background: color-mix(in srgb, var(--aether-online) 10%, transparent); color: var(--aether-online-text); border: 1px solid color-mix(in srgb, var(--aether-online) 30%, transparent); }
  .aether-pv-tb-pill .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--aether-online); }
  .aether-pv-tb-avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--aether-accent-grad); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px; font-family: var(--aether-font-display); border: 2px solid var(--aether-glass-bg-strong); }

  .aether-pv-greeting { display: flex; align-items: flex-end; justify-content: space-between; margin: 4px 0 20px; gap: 18px; flex-wrap: wrap; }
  .aether-pv-greeting h2 { font-family: var(--aether-font-display); font-weight: 800; font-size: 28px; color: var(--aether-text-strong); margin: 0; letter-spacing: -0.02em; }
  .aether-pv-greeting h2 .name { color: var(--aether-accent-1); }
  .aether-pv-greeting-sub { font-size: 13px; color: var(--aether-text-muted); margin-top: 4px; }
  .aether-pv-latency { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px; background: var(--aether-glass-bg); -webkit-backdrop-filter: var(--aether-glass-blur); backdrop-filter: var(--aether-glass-blur); border: 1px solid var(--aether-glass-border); font-size: 12px; font-weight: 600; color: var(--aether-text-strong); }
  .aether-pv-latency svg { color: var(--aether-accent-1); width: 14px; height: 14px; }

  .aether-pv-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 28px; }
  @media (max-width: 900px) { .aether-pv-stats { grid-template-columns: 1fr; } }
  .aether-pv-stat { background: var(--aether-glass-bg); -webkit-backdrop-filter: var(--aether-glass-blur); backdrop-filter: var(--aether-glass-blur); border: 1px solid var(--aether-glass-border); border-radius: 18px; box-shadow: var(--aether-shadow); padding: 18px 20px; position: relative; overflow: hidden; transition: transform 0.3s var(--aether-ease), box-shadow 0.3s var(--aether-ease); }
  .aether-pv-stat:hover { transform: translateY(-2px); box-shadow: var(--aether-shadow-lift); }
  .aether-pv-stat-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
  .aether-pv-stat-label { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: var(--aether-text-muted); }
  .aether-pv-stat-icon { width: 28px; height: 28px; border-radius: 8px; background: var(--aether-accent-soft); color: var(--aether-accent-1); display: flex; align-items: center; justify-content: center; }
  .aether-pv-stat-icon svg { width: 14px; height: 14px; }
  .aether-pv-stat-value { font-family: var(--aether-font-display); font-weight: 800; font-size: 28px; color: var(--aether-text-strong); line-height: 1; letter-spacing: -0.02em; }
  .aether-pv-stat-value .unit { font-size: 13px; color: var(--aether-text-muted); font-weight: 600; margin-left: 3px; }
  .aether-pv-stat-meta { display: flex; align-items: center; justify-content: space-between; margin-top: 10px; font-size: 11px; color: var(--aether-text-muted); }
  .aether-pv-stat-spark { height: 36px; margin-top: 6px; }

  .aether-pv-section-head { display: flex; align-items: center; justify-content: space-between; margin: 0 0 14px; }
  .aether-pv-section-head h3 { font-family: var(--aether-font-display); font-weight: 700; font-size: 16px; color: var(--aether-text-strong); margin: 0; display: flex; align-items: center; gap: 8px; }
  .aether-pv-section-head a { font-size: 12px; font-weight: 600; color: var(--aether-accent-1) !important; text-decoration: none; }

  .aether-pv-servers { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 28px; }
  @media (max-width: 900px) { .aether-pv-servers { grid-template-columns: 1fr; } }
  .aether-pv-server { background: var(--aether-glass-bg); -webkit-backdrop-filter: var(--aether-glass-blur); backdrop-filter: var(--aether-glass-blur); border: 1px solid var(--aether-glass-border); border-radius: 16px; box-shadow: var(--aether-shadow); padding: 18px; position: relative; overflow: hidden; transition: transform 0.3s var(--aether-ease), box-shadow 0.3s var(--aether-ease); }
  .aether-pv-server:hover { transform: translateY(-2px); box-shadow: var(--aether-shadow-lift); }
  .aether-pv-server-head { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
  .aether-pv-server-icon { width: 38px; height: 38px; border-radius: 11px; background: var(--aether-accent-grad); color: #fff; display: flex; align-items: center; justify-content: center; flex: none; }
  .aether-pv-server-icon svg { width: 18px; height: 18px; }
  .aether-pv-server-name { font-family: var(--aether-font-display); font-weight: 700; color: var(--aether-text-strong); font-size: 14px; }
  .aether-pv-server-meta { font-size: 11px; color: var(--aether-text-muted); margin-top: 2px; }
  .aether-pv-server-status { margin-left: auto; }
  .aether-pv-bars { display: flex; flex-direction: column; gap: 8px; }
  .aether-pv-bar { display: flex; align-items: center; justify-content: space-between; font-size: 11px; color: var(--aether-text-soft); font-weight: 600; margin-bottom: 4px; }
  .aether-pv-bar-track { height: 6px; border-radius: 99px; background: color-mix(in srgb, var(--aether-accent-1) 14%, transparent); overflow: hidden; margin-top: 4px; }
  .aether-pv-bar-fill { display: block; height: 100%; border-radius: 99px; background: var(--aether-accent-grad); }

  .aether-pv-isdecoy { position: relative; }
  .aether-pv-isdecoy::after { content: 'Demo · Not clickable'; position: absolute; top: 10px; right: 10px; font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--aether-text-muted); background: color-mix(in srgb, var(--aether-text-muted) 14%, transparent); padding: 4px 8px; border-radius: 99px; }

  .aether-pv-activity { background: var(--aether-glass-bg); -webkit-backdrop-filter: var(--aether-glass-blur); backdrop-filter: var(--aether-glass-blur); border: 1px solid var(--aether-glass-border); border-radius: 16px; box-shadow: var(--aether-shadow); padding: 18px; }
  .aether-pv-activity-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--aether-divider-soft); font-size: 13px; }
  .aether-pv-activity-row:last-child { border-bottom: 0; }
  .aether-pv-activity-dot { width: 8px; height: 8px; border-radius: 50%; flex: none; }
  .aether-pv-activity-dot.green { background: var(--aether-online); }
  .aether-pv-activity-dot.amber { background: var(--aether-starting); }
  .aether-pv-activity-dot.rose { background: var(--aether-stopped); }
  .aether-pv-activity-actor { font-weight: 600; color: var(--aether-text-strong); }
  .aether-pv-action { color: var(--aether-text-soft); }
  .aether-pv-time { margin-left: auto; font-size: 11px; color: var(--aether-text-muted); }
</style>
</head>
<body>
<div class="aether-pv-wrap">

  <div class="aether-pv-topbar">
    <div class="aether-pv-tb-left">
      <button class="aether-pv-tb-hamburger" type="button" aria-label="Menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div>
        <div class="aether-pv-tb-title">Dashboard</div>
        <div class="aether-pv-tb-sub">Cluster overview and live telemetry</div>
      </div>
      <div class="aether-pv-tb-stats">
        <div class="aether-pv-tb-stat"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="8" rx="2"/><rect x="2" y="13" width="20" height="8" rx="2"/><line x1="6" y1="7" x2="6.01" y2="7"/><line x1="6" y1="17" x2="6.01" y2="17"/></svg><span>Nodes: <strong>3</strong></span></div>
        <div class="aether-pv-tb-stat"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg><span>Uptime: <strong>99.8%</strong></span></div>
        <div class="aether-pv-tb-stat"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg><span>Wings: <strong>4/5</strong></span></div>
      </div>
    </div>
    <div class="aether-pv-tb-search">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" placeholder="Search servers, nodes…" aria-label="Search">
    </div>
    <div style="display:flex; align-items:center; gap:8px;">
      <span class="aether-pv-tb-pill"><span class="dot"></span><span>Live</span></span>
      <div class="aether-pv-tb-avatar">A</div>
    </div>
  </div>

  <div class="aether-pv-greeting">
    <div>
      <h2>Good morning, <span class="name">Aria</span></h2>
      <div class="aether-pv-greeting-sub">4 of 5 servers online · 126 players connected</div>
    </div>
    <span class="aether-pv-latency">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      Avg tick latency 1.2 ms
    </span>
  </div>

  <div class="aether-pv-stats">
    <div class="aether-pv-stat">
      <div class="aether-pv-stat-head">
        <div class="aether-pv-stat-label">CPU Load</div>
        <div class="aether-pv-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="2" x2="9" y2="4"/><line x1="15" y1="2" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="22"/><line x1="15" y1="20" x2="15" y2="22"/><line x1="20" y1="9" x2="22" y2="9"/><line x1="20" y1="14" x2="22" y2="14"/><line x1="2" y1="9" x2="4" y2="9"/><line x1="2" y1="14" x2="4" y2="14"/></svg></div>
      </div>
      <div class="aether-pv-stat-value">46.1<span class="unit">%</span></div>
      <svg class="aether-pv-stat-spark" viewBox="0 0 200 40" preserveAspectRatio="none">
        <polyline fill="none" stroke="var(--aether-accent-1)" stroke-width="2" points="0,28 20,22 40,26 60,18 80,12 100,16 120,8 140,14 160,10 180,18 200,12"/>
      </svg>
      <div class="aether-pv-stat-meta"><span>across 5 nodes</span><span>+2.4% / 1h</span></div>
    </div>
    <div class="aether-pv-stat">
      <div class="aether-pv-stat-head">
        <div class="aether-pv-stat-label">Memory</div>
        <div class="aether-pv-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><line x1="6" y1="10" x2="6" y2="14"/><line x1="10" y1="10" x2="10" y2="14"/><line x1="14" y1="10" x2="14" y2="14"/><line x1="18" y1="10" x2="18" y2="14"/></svg></div>
      </div>
      <div class="aether-pv-stat-value">18.4 <span class="unit">/ 40.0 GB</span></div>
      <svg class="aether-pv-stat-spark" viewBox="0 0 200 40" preserveAspectRatio="none">
        <polyline fill="none" stroke="var(--aether-accent-1)" stroke-width="2" points="0,30 20,28 40,24 60,26 80,20 100,18 120,22 140,16 160,20 180,14 200,18"/>
      </svg>
      <div class="aether-pv-stat-meta"><span>46% used</span><span>stable</span></div>
    </div>
    <div class="aether-pv-stat">
      <div class="aether-pv-stat-head">
        <div class="aether-pv-stat-label">Storage</div>
        <div class="aether-pv-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v6a9 3 0 0 0 18 0V5"/><path d="M3 11v6a9 3 0 0 0 18 0v-6"/></svg></div>
      </div>
      <div class="aether-pv-stat-value">171.0 <span class="unit">/ 300.0 GB</span></div>
      <svg class="aether-pv-stat-spark" viewBox="0 0 200 40" preserveAspectRatio="none">
        <polyline fill="none" stroke="var(--aether-accent-1)" stroke-width="2" points="0,32 20,30 40,28 60,26 80,24 100,22 120,20 140,18 160,16 180,14 200,12"/>
      </svg>
      <div class="aether-pv-stat-meta"><span>57% used</span><span>+0.8 GB / 24h</span></div>
    </div>
    <div class="aether-pv-stat">
      <div class="aether-pv-stat-head">
        <div class="aether-pv-stat-label">Network</div>
        <div class="aether-pv-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
      </div>
      <div class="aether-pv-stat-value">146.2 <span class="unit">Mbps</span></div>
      <svg class="aether-pv-stat-spark" viewBox="0 0 200 40" preserveAspectRatio="none">
        <polyline fill="none" stroke="var(--aether-accent-1)" stroke-width="2" points="0,20 20,18 40,24 60,14 80,18 100,10 120,16 140,12 160,20 180,8 200,14"/>
      </svg>
      <div class="aether-pv-stat-meta"><span>in + out</span><span>peaked 12:30</span></div>
    </div>
  </div>

  <div class="aether-pv-section-head">
    <h3>
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--aether-text-muted)"><rect x="2" y="3" width="20" height="8" rx="2"/><rect x="2" y="13" width="20" height="8" rx="2"/></svg>
      Your servers
    </h3>
    <a href="#">View all →</a>
  </div>

  <div class="aether-pv-servers">
    <div class="aether-pv-server">
      <div class="aether-pv-server-head">
        <div class="aether-pv-server-icon" style="background:linear-gradient(135deg,#22c55e,#34d399)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg></div>
        <div>
          <div class="aether-pv-server-name">Survival Evolved</div>
          <div class="aether-pv-server-meta">ARK · node-1</div>
        </div>
        <div class="aether-pv-server-status"><span class="aether-badge aether-badge--online">Online</span></div>
      </div>
      <div class="aether-pv-bars">
        <div><div class="aether-pv-bar"><span>CPU</span><span>42%</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:42%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Memory</span><span>6.2 / 16 GB</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:39%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Players</span><span>24 / 70</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:34%"></div></div></div>
      </div>
    </div>

    <div class="aether-pv-server">
      <div class="aether-pv-server-head">
        <div class="aether-pv-server-icon" style="background:linear-gradient(135deg,#f59e0b,#fbbf24)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg></div>
        <div>
          <div class="aether-pv-server-name">Competitive 5v5</div>
          <div class="aether-pv-server-meta">CS2 · node-2</div>
        </div>
        <div class="aether-pv-server-status"><span class="aether-badge aether-badge--starting">Starting</span></div>
      </div>
      <div class="aether-pv-bars">
        <div><div class="aether-pv-bar"><span>CPU</span><span>18%</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:18%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Memory</span><span>3.8 / 8 GB</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:48%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Players</span><span>0 / 10</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:0%"></div></div></div>
      </div>
    </div>

    <div class="aether-pv-server">
      <div class="aether-pv-server-head">
        <div class="aether-pv-server-icon" style="background:linear-gradient(135deg,#7c3aed,#a78bfa)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
        <div>
          <div class="aether-pv-server-name">Rust Wipe</div>
          <div class="aether-pv-server-meta">Rust · node-1</div>
        </div>
        <div class="aether-pv-server-status"><span class="aether-badge aether-badge--online">Online</span></div>
      </div>
      <div class="aether-pv-bars">
        <div><div class="aether-pv-bar"><span>CPU</span><span>71%</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:71%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Memory</span><span>11.4 / 16 GB</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:71%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Players</span><span>182 / 250</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:73%"></div></div></div>
      </div>
    </div>

    <div class="aether-pv-server aether-pv-isdecoy">
      <div class="aether-pv-server-head">
        <div class="aether-pv-server-icon" style="background:linear-gradient(135deg,#06b6d4,#67e8f9)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
        <div>
          <div class="aether-pv-server-name">ARK Cluster</div>
          <div class="aether-pv-server-meta">ARK · node-3</div>
        </div>
        <div class="aether-pv-server-status"><span class="aether-badge aether-badge--offline">Offline</span></div>
      </div>
      <div class="aether-pv-bars">
        <div><div class="aether-pv-bar"><span>CPU</span><span>—</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:0%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Memory</span><span>—</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:0%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Players</span><span>0 / 40</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:0%"></div></div></div>
      </div>
    </div>

    <div class="aether-pv-server aether-pv-isdecoy">
      <div class="aether-pv-server-head">
        <div class="aether-pv-server-icon" style="background:linear-gradient(135deg,#ec4899,#f472b6)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
        <div>
          <div class="aether-pv-server-name">Creative Plots</div>
          <div class="aether-pv-server-meta">Minecraft · node-2</div>
        </div>
        <div class="aether-pv-server-status"><span class="aether-badge aether-badge--online">Online</span></div>
      </div>
      <div class="aether-pv-bars">
        <div><div class="aether-pv-bar"><span>CPU</span><span>22%</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:22%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Memory</span><span>5.1 / 12 GB</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:43%"></div></div></div>
        <div><div class="aether-pv-bar"><span>Players</span><span>12 / 30</span></div><div class="aether-pv-bar-track"><div class="aether-pv-bar-fill" style="width:40%"></div></div></div>
      </div>
    </div>
  </div>

  <div class="aether-pv-section-head">
    <h3>
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--aether-text-muted)"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
      Recent activity
    </h3>
  </div>
  <div class="aether-pv-activity">
    <div class="aether-pv-activity-row"><span class="aether-pv-activity-dot green"></span><span><span class="aether-pv-activity-actor">Aria</span> <span class="aether-pv-action">started server</span> Survival Evolved</span><span class="aether-pv-time">2 min ago</span></div>
    <div class="aether-pv-activity-row"><span class="aether-pv-activity-dot amber"></span><span><span class="aether-pv-activity-actor">system</span> <span class="aether-pv-action">restarted wings on node-2</span></span><span class="aether-pv-time">8 min ago</span></div>
    <div class="aether-pv-activity-row"><span class="aether-pv-activity-dot green"></span><span><span class="aether-pv-activity-actor">Aria</span> <span class="aether-pv-action">created backup for</span> Rust Wipe</span><span class="aether-pv-time">14 min ago</span></div>
    <div class="aether-pv-activity-row"><span class="aether-pv-activity-dot rose"></span><span><span class="aether-pv-activity-actor">system</span> <span class="aether-pv-action">server crashed</span> ARK Cluster</span><span class="aether-pv-time">22 min ago</span></div>
    <div class="aether-pv-activity-row"><span class="aether-pv-activity-dot green"></span><span><span class="aether-pv-activity-actor">Aria</span> <span class="aether-pv-action">updated settings on</span> Competitive 5v5</span><span class="aether-pv-time">1 h ago</span></div>
  </div>
</div>
</body>
</html>
