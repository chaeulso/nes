{{--
  Aether Theme admin view (v3.0).
  This view is APPENDED to Blueprint's admin.blade.php constructor by the
  Blueprint installer. The constructor ends with @yield('extension.description')
  (no closing @endsection), then the installer appends our content + @endsection.

  To OVERRIDE Blueprint's default @yield('extension.config') + @yield('extension.description')
  (which would otherwise show Blueprint's config modal + the extension description
  twice), we declare @section('content') ourselves.
--}}

@section('content')
@if (session('success'))
  <div class="alert aether-alert aether-alert--success" style="display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:12px;background:color-mix(in srgb,#34d399 14%,transparent);border:1px solid color-mix(in srgb,#34d399 35%,transparent);color:var(--aether-text-strong);font-weight:600;margin-bottom:18px;">
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
    <span style="flex:1">{{ session('success') }}</span>
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true" style="background:none;border:0;font-size:20px;line-height:1;color:var(--aether-text-muted);cursor:pointer;">&times;</button>
  </div>
@endif

<style>
  .aether-admin { font-family: 'Inter', system-ui, -apple-system, sans-serif; max-width: 1100px; }
  .aether-admin *, .aether-admin *::before, .aether-admin *::after { box-sizing: border-box; }

  /* Section (card) */
  .aether-admin .aether-section {
    background: rgba(255,255,255,0.86);
    -webkit-backdrop-filter: blur(20px) saturate(1.5);
    backdrop-filter: blur(20px) saturate(1.5);
    border: 1px solid rgba(255,255,255,0.85);
    border-radius: 18px;
    box-shadow: 0 8px 32px -8px rgba(48,87,196,0.10);
    padding: 22px 24px;
    margin-bottom: 16px;
    position: relative;
    overflow: hidden;
  }
  .aether-admin .aether-section::before {
    content: '';
    position: absolute;
    inset: -50% -50% auto auto;
    width: 220px; height: 220px;
    background: radial-gradient(closest-side, color-mix(in srgb, var(--aether-accent-1, #4f7cff) 22%, transparent), transparent 70%);
    pointer-events: none;
  }
  .aether-admin .aether-section > * { position: relative; z-index: 1; }
  .aether-admin .aether-section h3 {
    font-family: 'Outfit', 'Inter', sans-serif;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 14px;
    font-size: 16px;
    display: flex; align-items: center; gap: 8px;
  }
  .aether-admin .aether-section h3 svg { color: #4f7cff; width: 16px; height: 16px; }
  .aether-admin .aether-section p.aether-help { font-size: 12px; color: #64748b; margin: 0 0 14px; line-height: 1.55; }
  .aether-admin .aether-section p.aether-help code { background: rgba(79,124,255,0.10); padding: 2px 6px; border-radius: 4px; font-family: 'JetBrains Mono', monospace; font-size: 11.5px; color: #4f7cff; }
  .aether-admin .aether-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .aether-admin .aether-form-row { display: grid; grid-template-columns: 1fr 360px; gap: 16px; align-items: start; }
  @media (max-width: 1024px) { .aether-admin .aether-form-row { grid-template-columns: 1fr; } .aether-admin .aether-grid-2 { grid-template-columns: 1fr; } }

  /* Label + input */
  .aether-admin .aether-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #475569;
    margin-bottom: 6px;
  }
  .aether-admin .aether-input {
    width: 100%;
    border-radius: 12px;
    border: 1px solid rgba(120,145,220,0.30);
    background: rgba(255,255,255,0.85);
    padding: 0.625rem 0.875rem;
    font-size: 14px;
    color: #24335e;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    font-family: inherit;
  }
  .aether-admin .aether-input:focus { border-color: #4f7cff; box-shadow: 0 0 0 4px rgba(79,124,255,0.14); }
  .aether-admin .aether-input::placeholder { color: #8ba0d8; }

  /* Accent palette */
  .aether-admin .aether-pill-grid { display: flex; flex-wrap: wrap; gap: 10px; }
  .aether-admin .aether-pill {
    position: relative; cursor: pointer;
    display: flex; flex-direction: column; align-items: center; gap: 6px;
    padding: 12px 14px; border-radius: 14px;
    border: 1px solid rgba(255,255,255,0.85);
    background: rgba(255,255,255,0.6);
    transition: all 0.2s ease;
  }
  .aether-admin .aether-pill input { position: absolute; opacity: 0; pointer-events: none; }
  .aether-admin .aether-pill .aether-swatch {
    width: 40px; height: 40px; border-radius: 11px;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.4), 0 4px 12px -4px color-mix(in srgb, #4f7cff 30%, transparent);
  }
  .aether-admin .aether-pill .aether-pill-name { font-size: 11px; font-weight: 700; color: #1e293b; }
  .aether-admin .aether-pill:hover { transform: translateY(-1px); box-shadow: 0 10px 22px -8px rgba(48,87,196,0.20); }
  .aether-admin .aether-pill.active { border-color: #4f7cff; background: color-mix(in srgb, #4f7cff 12%, transparent); }
  .aether-admin .aether-pill.active::after {
    content: '✓'; position: absolute; top: -6px; right: -6px;
    width: 18px; height: 18px; border-radius: 50%;
    background: linear-gradient(135deg, #4f7cff, #7cc2ff);
    color: #fff; font-size: 11px; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 6px 14px -4px rgba(79,124,255,0.6);
  }

  /* Theme radio row */
  .aether-admin .aether-radio-row { display: flex; gap: 8px; flex-wrap: wrap; }
  .aether-admin .aether-radio-row label {
    position: relative; cursor: pointer;
    padding: 10px 18px; border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.85);
    background: rgba(255,255,255,0.6);
    color: #1e293b; font-weight: 700; font-size: 12px;
    transition: all 0.2s ease;
  }
  .aether-admin .aether-radio-row label input { position: absolute; opacity: 0; pointer-events: none; }
  .aether-admin .aether-radio-row label:hover { background: rgba(255,255,255,0.85); }
  .aether-admin .aether-radio-row label.active { background: linear-gradient(135deg, #4f7cff, #7cc2ff); color: #fff; border-color: transparent; box-shadow: 0 8px 20px -8px rgba(79,124,255,0.7); }

  /* Color picker */
  .aether-admin .aether-color-row { display: flex; align-items: center; gap: 10px; }
  .aether-admin .aether-color-row input[type="color"] {
    width: 56px; height: 40px; border-radius: 10px; border: 1px solid rgba(120,145,220,0.30); padding: 2px; background: rgba(255,255,255,0.85); cursor: pointer;
  }
  .aether-admin .aether-color-row .aether-hex {
    flex: 1; font-family: 'JetBrains Mono', monospace; font-size: 13px; font-weight: 600;
    background: rgba(255,255,255,0.85); border: 1px solid rgba(120,145,220,0.30); border-radius: 10px;
    padding: 0.5rem 0.75rem; color: #24335e; outline: none;
  }

  /* Range */
  .aether-admin .aether-range { display: flex; align-items: center; gap: 12px; }
  .aether-admin .aether-range input[type="range"] {
    flex: 1; -webkit-appearance: none; appearance: none; height: 6px; border-radius: 99px;
    background: linear-gradient(90deg, #4f7cff var(--fill, 50%), rgba(120,145,220,0.25) var(--fill, 50%));
    outline: none; cursor: pointer;
  }
  .aether-admin .aether-range input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none; width: 18px; height: 18px; border-radius: 99px;
    background: #fff; border: 3px solid #4f7cff; box-shadow: 0 2px 8px rgba(48,87,196,0.35); cursor: grab;
  }
  .aether-admin .aether-range .aether-range-value { min-width: 50px; text-align: right; font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #1e293b; }

  /* File upload */
  .aether-admin .aether-file-row { display: flex; align-items: center; gap: 12px; }
  .aether-admin .aether-file-row .aether-input { flex: 1; }
  .aether-admin .aether-file-preview {
    width: 64px; height: 64px; border-radius: 14px;
    border: 1px solid rgba(120,145,220,0.30);
    background: rgba(255,255,255,0.6);
    display: flex; align-items: center; justify-content: center;
    overflow: hidden; flex: none;
  }
  .aether-admin .aether-file-preview img { width: 100%; height: 100%; object-fit: cover; }
  .aether-admin .aether-file-preview span { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; text-align: center; line-height: 1.2; }
  .aether-admin .aether-btn-ghost {
    background: transparent; border: 1px solid rgba(120,145,220,0.30);
    color: #64748b; font-weight: 600; font-size: 12px;
    padding: 0.4rem 0.8rem; border-radius: 10px; cursor: pointer;
    transition: all 0.2s ease; margin-top: 8px;
  }
  .aether-admin .aether-btn-ghost:hover { color: #4f7cff; border-color: #4f7cff; }

  /* Node tile */
  .aether-admin .aether-node-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px; }
  .aether-admin .aether-node-tile {
    position: relative; cursor: pointer;
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.85);
    background: rgba(255,255,255,0.6);
    transition: all 0.2s ease;
  }
  .aether-admin .aether-node-tile input { position: absolute; opacity: 0; pointer-events: none; }
  .aether-admin .aether-node-tile:hover { background: rgba(255,255,255,0.85); }
  .aether-admin .aether-node-tile.active { border-color: #4f7cff; background: color-mix(in srgb, #4f7cff 10%, transparent); }
  .aether-admin .aether-node-tile .aether-node-tile-name { font-weight: 700; color: #1e293b; font-size: 13px; }
  .aether-admin .aether-node-tile .aether-node-tile-host { font-size: 11px; color: #64748b; }

  /* Toggle switch */
  .aether-admin .aether-toggle { position: relative; display: inline-flex; align-items: center; gap: 10px; cursor: pointer; }
  .aether-admin .aether-toggle input { position: absolute; opacity: 0; pointer-events: none; }
  .aether-admin .aether-toggle .aether-switch {
    width: 46px; height: 26px; border-radius: 99px;
    background: rgba(110,133,200,0.32);
    position: relative; transition: all 0.25s ease;
    flex: none;
  }
  .aether-admin .aether-toggle .aether-switch::before {
    content: ''; position: absolute; top: 3px; left: 3px;
    width: 20px; height: 20px; border-radius: 99px;
    background: #fff; box-shadow: 0 2px 6px rgba(20,40,110,0.3);
    transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
  }
  .aether-admin .aether-toggle input:checked + .aether-switch {
    background: linear-gradient(135deg, #4f7cff, #7cc2ff);
    box-shadow: 0 4px 14px -4px rgba(79,124,255,0.5);
  }
  .aether-admin .aether-toggle input:checked + .aether-switch::before { transform: translateX(20px); }
  .aether-admin .aether-toggle-text { font-weight: 600; color: #1e293b; font-size: 13px; }

  /* Save button */
  .aether-admin .aether-form-actions { position: sticky; bottom: 16px; z-index: 5; margin-top: 18px; }
  .aether-admin .aether-btn-save {
    background-image: linear-gradient(135deg, #4f7cff, #7cc2ff);
    color: #fff; border: 0; font-weight: 700; font-size: 14px;
    padding: 0.85rem 1.6rem; border-radius: 14px; cursor: pointer;
    box-shadow: 0 12px 28px -8px rgba(79,124,255,0.6);
    transition: filter 0.2s, transform 0.2s;
  }
  .aether-admin .aether-btn-save:hover { filter: brightness(1.08); transform: translateY(-1px); }
  .aether-admin .aether-btn-save:active { transform: translateY(0) scale(0.98); }

  /* About */
  .aether-admin .aether-about { font-size: 13px; line-height: 1.65; color: #475569; }
  .aether-admin .aether-about p { margin: 0 0 10px; color: #475569; }
  .aether-admin .aether-about a { color: #4f7cff; font-weight: 600; }
  .aether-admin .aether-about ul { margin: 0; padding-left: 18px; }
  .aether-admin .aether-about li { margin-bottom: 4px; }
  .aether-admin .aether-version-tag {
    display: inline-block; padding: 2px 8px; border-radius: 6px;
    background: linear-gradient(135deg, #4f7cff, #7cc2ff);
    color: #fff; font-family: 'JetBrains Mono', monospace; font-size: 11px; font-weight: 700;
  }
</style>

<div class="aether-admin">
  <form method="POST" action="{{ $root }}" enctype="multipart/form-data">
    @csrf

    <div class="aether-form-row">

      <div>
        <div class="aether-section">
          <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            Sidebar branding
          </h3>
          <div class="aether-grid-2">
            <div>
              <label class="aether-label" for="aether-input-name">Sidebar name</label>
              <input id="aether-input-name" type="text" name="brandName" value="{{ $settings['brandName'] }}" maxlength="60" class="aether-input" placeholder="Aether">
            </div>
            <div>
              <label class="aether-label" for="aether-input-tagline">Tagline</label>
              <input id="aether-input-tagline" type="text" name="brandTagline" value="{{ $settings['brandTagline'] }}" maxlength="80" class="aether-input" placeholder="Game Panel">
            </div>
          </div>
          <div style="margin-top: 16px;">
            <label class="aether-label">Brand logo (SVG / PNG / WebP, max 2 MB)</label>
            <div class="aether-file-row">
              <input type="file" id="brand-logo-file" accept="image/svg+xml,image/png,image/webp" class="aether-input">
              <div class="aether-file-preview" id="brand-logo-preview-wrap">
                @if($settings['brandLogo'])
                  <img id="brand-logo-preview" src="{{ $settings['brandLogo'] }}">
                @else
                  <span id="brand-logo-preview-empty">No<br>logo</span>
                  <img id="brand-logo-preview" style="display:none;">
                @endif
              </div>
            </div>
            <input type="hidden" name="brandLogo" id="brand-logo-data" value="{{ $settings['brandLogo'] }}">
            <button type="button" id="brand-logo-clear" class="aether-btn-ghost" style="{{ $settings['brandLogo'] ? '' : 'display:none;' }}">Clear logo</button>
          </div>
        </div>

        <div class="aether-section">
          <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>
            Accent palette
          </h3>
          <p class="aether-help">Sets the gradient used across the sidebar, buttons, badges, and sky decorations.</p>
          <div class="aether-pill-grid" id="aether-accent-pills">
            @foreach($presets as $p)
              <label class="aether-pill {{ $settings['accent'] === $p['id'] ? 'active' : '' }}" data-accent="{{ $p['id'] }}">
                <input type="radio" name="accent" value="{{ $p['id'] }}" {{ $settings['accent'] === $p['id'] ? 'checked' : '' }}>
                <span class="aether-swatch" style="background-image: linear-gradient(135deg, {{ $p['a1'] }}, {{ $p['a2'] }});"></span>
                <span class="aether-pill-name">{{ $p['name'] }}</span>
              </label>
            @endforeach
            <label class="aether-pill {{ $settings['accent'] === 'custom' ? 'active' : '' }}" data-accent="custom">
              <input type="radio" name="accent" value="custom" {{ $settings['accent'] === 'custom' ? 'checked' : '' }}>
              <span class="aether-swatch" style="background: conic-gradient(from 0deg, #f43f5e, #f59e0b, #10b981, #0891b2, #6366f1, #8b5cf6, #f43f5e);"></span>
              <span class="aether-pill-name">Custom</span>
            </label>
          </div>
          <div id="custom-accent-fields" style="display:flex; gap:14px; margin-top:18px; transition: opacity 0.2s ease; {{ $settings['accent'] !== 'custom' ? 'opacity:.45; pointer-events:none;' : '' }}">
            <div style="flex:1;">
              <label class="aether-label">Accent 1</label>
              <div class="aether-color-row">
                <input type="color" name="accent1" value="{{ $settings['accent1'] ?: '#4f7cff' }}">
                <input type="text" name="accent1_hex" id="accent1-hex" class="aether-hex" value="{{ $settings['accent1'] ?: '#4f7cff' }}" readonly>
              </div>
            </div>
            <div style="flex:1;">
              <label class="aether-label">Accent 2</label>
              <div class="aether-color-row">
                <input type="color" name="accent2" value="{{ $settings['accent2'] ?: '#7cc2ff' }}">
                <input type="text" name="accent2_hex" id="accent2-hex" class="aether-hex" value="{{ $settings['accent2'] ?: '#7cc2ff' }}" readonly>
              </div>
            </div>
          </div>
        </div>

        <div class="aether-section">
          <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
            Theme &amp; glass
          </h3>
          <div class="aether-grid-2" style="margin-bottom: 16px;">
            <div>
              <label class="aether-label">Default theme</label>
              <div class="aether-radio-row" id="aether-theme-radios">
                <label class="{{ $settings['defaultTheme'] === 'auto' ? 'active' : '' }}"><input type="radio" name="defaultTheme" value="auto" {{ $settings['defaultTheme'] === 'auto' ? 'checked' : '' }}><span>Auto (system)</span></label>
                <label class="{{ $settings['defaultTheme'] === 'light' ? 'active' : '' }}"><input type="radio" name="defaultTheme" value="light" {{ $settings['defaultTheme'] === 'light' ? 'checked' : '' }}><span>Light</span></label>
                <label class="{{ $settings['defaultTheme'] === 'dark' ? 'active' : '' }}"><input type="radio" name="defaultTheme" value="dark" {{ $settings['defaultTheme'] === 'dark' ? 'checked' : '' }}><span>Dark</span></label>
              </div>
            </div>
            <div>
              <label class="aether-label">Card radius: <span id="aether-radius-val" style="color:#4f7cff;">{{ $settings['radiusCard'] }}px</span></label>
              <div class="aether-range">
                <input type="range" name="radiusCard" min="8" max="40" value="{{ $settings['radiusCard'] }}" id="aether-radius-range" style="--fill: {{ (($settings['radiusCard'] - 8) / 32) * 100 }}%">
              </div>
            </div>
          </div>
          <div>
            <label class="aether-label">Glass blur: <span id="aether-blur-val" style="color:#4f7cff;">{{ $settings['glassBlur'] }}px</span></label>
            <div class="aether-range">
              <input type="range" name="glassBlur" min="0" max="40" value="{{ $settings['glassBlur'] }}" id="aether-blur-range" style="--fill: {{ ($settings['glassBlur'] / 40) * 100 }}%">
            </div>
          </div>
        </div>

        <div class="aether-section">
          <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            Login page
          </h3>
          <p class="aether-help">Customize the sign-in screen. Default Aether SVG is used unless you upload your own.</p>
          <div class="aether-grid-2">
            <div>
              <label class="aether-label" for="aether-input-login-title">Login title</label>
              <input id="aether-input-login-title" type="text" name="loginTitle" value="{{ $settings['loginTitle'] }}" maxlength="80" class="aether-input" placeholder="Welcome back">
            </div>
            <div>
              <label class="aether-label" for="aether-input-login-sub">Subtitle</label>
              <input id="aether-input-login-sub" type="text" name="loginSubtitle" value="{{ $settings['loginSubtitle'] }}" maxlength="140" class="aether-input" placeholder="Sign in to manage your game servers">
            </div>
          </div>
          <div style="margin-top: 16px;">
            <label class="aether-label">Login logo source</label>
            <div class="aether-radio-row" id="aether-login-logo-style">
              <label class="{{ $settings['loginLogoStyle'] !== 'custom' ? 'active' : '' }}"><input type="radio" name="loginLogoStyle" value="default" {{ $settings['loginLogoStyle'] !== 'custom' ? 'checked' : '' }}><span>Default Aether SVG</span></label>
              <label class="{{ $settings['loginLogoStyle'] === 'custom' ? 'active' : '' }}"><input type="radio" name="loginLogoStyle" value="custom" {{ $settings['loginLogoStyle'] === 'custom' ? 'checked' : '' }}><span>Custom SVG / image</span></label>
            </div>
          </div>
          <div style="margin-top: 14px;" id="aether-login-logo-upload-wrap" data-on="{{ $settings['loginLogoStyle'] === 'custom' ? '1' : '0' }}">
            <label class="aether-label">Custom login logo (SVG / PNG / WebP, max 2 MB)</label>
            <div class="aether-file-row">
              <input type="file" id="login-logo-file" accept="image/svg+xml,image/png,image/webp" class="aether-input">
              <div class="aether-file-preview" id="login-logo-preview-wrap">
                @if($settings['loginLogo'])
                  <img id="login-logo-preview" src="{{ $settings['loginLogo'] }}">
                @else
                  <span id="login-logo-preview-empty">No<br>logo</span>
                  <img id="login-logo-preview" style="display:none;">
                @endif
              </div>
            </div>
            <input type="hidden" name="loginLogo" id="login-logo-data" value="{{ $settings['loginLogo'] }}">
            <button type="button" id="login-logo-clear" class="aether-btn-ghost" style="{{ $settings['loginLogo'] ? '' : 'display:none;' }}">Clear custom logo</button>
            <p class="aether-help" style="margin-top:8px;">Tip: upload an SVG with <code>currentColor</code> strokes to let the accent color drive the logo color.</p>
          </div>
        </div>

        <div class="aether-section">
          <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="8" rx="2"/><rect x="2" y="13" width="20" height="8" rx="2"/><line x1="6" y1="7" x2="6.01" y2="7"/><line x1="6" y1="17" x2="6.01" y2="17"/></svg>
            Node stats widget
          </h3>
          <p class="aether-help">Pick which Pterodactyl nodes to display as live CPU/Memory/Disk cards on the dashboard.</p>
          <label class="aether-toggle" style="margin-bottom: 14px;">
            <input type="checkbox" name="showNodeStats" value="1" {{ $settings['showNodeStats'] ? 'checked' : '' }}>
            <span class="aether-switch"></span>
            <span class="aether-toggle-text">Show node stats on dashboard</span>
          </label>
          @if(count($nodes) === 0)
            <p class="aether-help" style="margin: 6px 0 0;">No nodes found via the application API. Add a node in Pterodactyl first, then refresh this page.</p>
          @else
            <div class="aether-node-grid">
              @foreach($nodes as $n)
                @php $attrs = $n['attributes'] ?? $n; @endphp
                <label class="aether-node-tile {{ in_array((int)($attrs['id'] ?? 0), $settings['trackedNodes'], true) ? 'active' : '' }}">
                  <input type="checkbox" name="trackedNodes[]" value="{{ $attrs['id'] ?? 0 }}" {{ in_array((int)($attrs['id'] ?? 0), $settings['trackedNodes'], true) ? 'checked' : '' }}>
                  <div>
                    <div class="aether-node-tile-name">{{ $attrs['name'] ?? 'Node #' . ($attrs['id'] ?? '?') }}</div>
                    <div class="aether-node-tile-host">{{ $attrs['fqdn'] ?? '—' }} :{{ $attrs['daemon_listen'] ?? 8080 }}</div>
                  </div>
                </label>
              @endforeach
            </div>
          @endif
        </div>

        <div class="aether-section">
          <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            Pterodactyl brand mark
          </h3>
          <p class="aether-help">Replaces the stock Pterodactyl logo in the panel chrome. Leave empty to keep the default.</p>
          <div class="aether-file-row">
            <input type="file" id="logo-file" accept="image/svg+xml,image/png,image/webp" class="aether-input">
            <div class="aether-file-preview">
              @if($settings['logo'])
                <img id="logo-preview" src="{{ $settings['logo'] }}">
              @else
                <span id="logo-preview-empty">No logo</span>
                <img id="logo-preview" style="display:none;">
              @endif
            </div>
          </div>
          <input type="hidden" name="logo" id="logo-data" value="{{ $settings['logo'] }}">
          <button type="button" id="logo-clear" class="aether-btn-ghost" style="{{ $settings['logo'] ? '' : 'display:none;' }}">Clear</button>
        </div>

        <div class="aether-form-actions">
          <button type="submit" class="aether-btn-save">Save all settings</button>
        </div>
      </div>

      <div>
        <div class="aether-section">
          <h3>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
            About Aether
          </h3>
          <div class="aether-about">
            <p>A soft-blue glassmorphism theme ported from <a href="https://github.com/chaeulso/astro" target="_blank" rel="noopener">chaeulso/astro</a>.</p>
            <p><span class="aether-version-tag">v3.0.0</span> · target beta-2026-06</p>
            <p style="margin-top: 14px;"><strong>Features</strong></p>
            <ul>
              <li>Custom Aether sidebar with N-letter hamburger</li>
              <li>Animated sun + clouds / stars + moon (z-index 1)</li>
              <li>Auto dark mode + user toggle + localStorage persist</li>
              <li>7 accent presets + custom 2-color gradient</li>
              <li>Editable brand (name, tagline, logo)</li>
              <li>Full-page live preview with 5 server variations</li>
              <li>Stat cards, sparklines, server modal with live CPU graph</li>
              <li>Login page fully themed via pure CSS <code>:has()</code> selectors</li>
              <li>Editable login logo (default Aether SVG or custom upload)</li>
              <li>Body background forced inline (defeats Pterodactyl <code>bg-neutral-*</code>)</li>
            </ul>
            <p style="margin-top: 14px;">
              <a href="/extensions/aether/preview" target="_blank" rel="noopener">Open full live preview →</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
(function () {
  'use strict';

  function readFileAsDataURL(file, cb) {
    if (!file) return;
    if (file.size > 2000000) { alert('File is larger than 2 MB.'); return; }
    var r = new FileReader();
    r.onload = function (e) { cb(e.target.result); };
    r.readAsDataURL(file);
  }

  // Accent pills
  document.querySelectorAll('#aether-accent-pills .aether-pill').forEach(function (p) {
    p.addEventListener('click', function () {
      document.querySelectorAll('#aether-accent-pills .aether-pill').forEach(function (x) { x.classList.remove('active'); });
      p.classList.add('active');
      var id = p.getAttribute('data-accent');
      var box = document.getElementById('custom-accent-fields');
      if (box) {
        var on = (id === 'custom');
        box.style.opacity = on ? '1' : '0.45';
        box.style.pointerEvents = on ? 'auto' : 'none';
      }
      var input = p.querySelector('input[type="radio"]');
      if (input) input.checked = true;
    });
  });

  // Radio rows
  document.querySelectorAll('.aether-radio-row label').forEach(function (lab) {
    lab.addEventListener('click', function () {
      var group = lab.parentElement;
      group.querySelectorAll('label').forEach(function (x) { x.classList.remove('active'); });
      lab.classList.add('active');
      var input = lab.querySelector('input[type="radio"]');
      if (input) input.checked = true;
    });
  });

  // Node tiles
  document.querySelectorAll('.aether-node-tile input[type=checkbox]').forEach(function (cb) {
    cb.addEventListener('change', function () {
      cb.parentElement.classList.toggle('active', cb.checked);
    });
  });

  // Color pickers
  ['accent1', 'accent2'].forEach(function (n) {
    var input = document.querySelector('input[type="color"][name="' + n + '"]');
    var out = document.getElementById(n + '-hex');
    if (input && out) input.addEventListener('input', function () { out.value = input.value; });
  });

  // Login logo style toggle
  var loginStyleWrap = document.getElementById('aether-login-logo-style');
  var loginUploadWrap = document.getElementById('aether-login-logo-upload-wrap');
  if (loginStyleWrap && loginUploadWrap) {
    function syncLoginUpload() {
      var on = loginUploadWrap.getAttribute('data-on') === '1';
      loginUploadWrap.style.opacity = on ? '1' : '0.45';
      loginUploadWrap.style.pointerEvents = on ? 'auto' : 'none';
    }
    loginStyleWrap.querySelectorAll('label').forEach(function (lab) {
      lab.addEventListener('click', function () {
        loginStyleWrap.querySelectorAll('label').forEach(function (x) { x.classList.remove('active'); });
        lab.classList.add('active');
        var input = lab.querySelector('input[type="radio"]');
        if (input) {
          input.checked = true;
          loginUploadWrap.setAttribute('data-on', input.value === 'custom' ? '1' : '0');
          syncLoginUpload();
        }
      });
    });
    syncLoginUpload();
  }

  // Range with live value + fill
  function bindRange(id, labelId, max, offsetMin) {
    var r = document.getElementById(id);
    var l = document.getElementById(labelId);
    if (!r) return;
    r.addEventListener('input', function () {
      if (l) l.textContent = r.value + 'px';
      var min = offsetMin || 0;
      r.style.setProperty('--fill', ((r.value - min) / (max - min) * 100) + '%');
    });
  }
  bindRange('aether-blur-range', 'aether-blur-val', 40, 0);
  bindRange('aether-radius-range', 'aether-radius-val', 40, 8);

  // File upload
  function attachFile(fileId, dataId, prevId, emptyId, clearId) {
    var file = document.getElementById(fileId);
    var data = document.getElementById(dataId);
    var prev = document.getElementById(prevId);
    var empty = document.getElementById(emptyId);
    var clr = document.getElementById(clearId);
    if (file) file.addEventListener('change', function () {
      readFileAsDataURL(file.files[0], function (src) {
        data.value = src;
        if (prev) { prev.src = src; prev.style.display = ''; }
        if (empty) empty.style.display = 'none';
        if (clr) clr.style.display = '';
      });
    });
    if (clr) clr.addEventListener('click', function () {
      data.value = '';
      if (prev) { prev.src = ''; prev.style.display = 'none'; }
      if (empty) empty.style.display = '';
      clr.style.display = 'none';
      if (file) file.value = '';
    });
  }
  attachFile('brand-logo-file', 'brand-logo-data', 'brand-logo-preview', 'brand-logo-preview-empty', 'brand-logo-clear');
  attachFile('logo-file', 'logo-data', 'logo-preview', 'logo-preview-empty', 'logo-clear');
  attachFile('login-logo-file', 'login-logo-data', 'login-logo-preview', 'login-logo-preview-empty', 'login-logo-clear');

  // Strip the readonly _hex fields before submit (they duplicate the color value)
  document.querySelector('form').addEventListener('submit', function () {
    document.querySelectorAll('input[name="accent1_hex"], input[name="accent2_hex"]').forEach(function (el) { el.disabled = true; });
  });
})();
</script>
@endsection
