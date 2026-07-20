{{--
  Aether Theme — dashboard wrapper
  Injected by Blueprint into every Pterodactyl dashboard page (including auth).
  We use this to:
    1. Pass PHP-loaded settings to JS via AETHER_CONFIG
    2. Load the Aether JS runtime (sidebar, topbar, sky, theme toggle, etc.)
--}}
@php
    $settingsFile = storage_path('framework/cache/data/aether/settings.json');
    $settings = [];
    if (is_file($settingsFile)) {
        $raw = @file_get_contents($settingsFile);
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) $settings = $decoded;
        }
    }
    $accent        = $settings['accent']         ?? 'sky';
    $default       = $settings['defaultTheme']   ?? 'auto';
    $a1            = trim((string) ($settings['accent1'] ?? ''));
    $a2            = trim((string) ($settings['accent2'] ?? ''));
    $blur          = (int) ($settings['glassBlur']  ?? 20);
    $radius        = (int) ($settings['radiusCard'] ?? 24);
    $brandName     = $settings['brandName']      ?? 'Aether';
    $brandTagline  = $settings['brandTagline']   ?? 'Game Panel';
    $brandLogo     = $settings['brandLogo']      ?? '';
    $isAdmin       = auth()->check() && auth()->user()->root_admin;

    $accentCss = '';
    if ($accent === 'custom' && preg_match('/^#[0-9a-fA-F]{6}$/', $a1) && preg_match('/^#[0-9a-fA-F]{6}$/', $a2)) {
        $accentCss = "--aether-accent-1: {$a1}; --aether-accent-2: {$a2};";
    }
    $tuneCss = "--aether-glass-blur: blur({$blur}px) saturate(1.4); --aether-radius-card: {$radius}px;";
@endphp
<style id="aether-inline">
  :root { {{ $accentCss }} {{ $tuneCss }} }
</style>
<script>
  (function () {
    try {
      @if($default === 'light')
        localStorage.setItem('aether.theme', 'light');
      @elseif($default === 'dark')
        localStorage.setItem('aether.theme', 'dark');
      @endif
    } catch (e) {}
    window.AETHER_CONFIG = {
      brandName:    @json($brandName),
      brandTagline: @json($brandTagline),
      brandLogo:    @json($brandLogo)
    };
    window.AETHER_USER = { isAdmin: @json($isAdmin) };
  })();
</script>
<script defer src="/extensions/aether/aether.js"></script>
