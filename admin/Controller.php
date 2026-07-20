<?php

namespace Pterodactyl\Http\Controllers\Admin\Extensions\aether;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\Factory as ViewFactory;
use Illuminate\View\View;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\BlueprintFramework\Libraries\ExtensionLibrary\Admin\BlueprintAdminLibrary as BlueprintExtensionLibrary;

class aetherExtensionController extends Controller
{
    public function __construct(
        private ViewFactory $view,
        private BlueprintExtensionLibrary $blueprint
    ) {}

    private function settingsPath(): string
    {
        $dir = storage_path('framework/cache/data/aether');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        return $dir . '/settings.json';
    }

    private function loadSettings(): array
    {
        $f = $this->settingsPath();
        if (!file_exists($f)) return [];
        $raw = @file_get_contents($f);
        $data = $raw === false ? [] : json_decode($raw, true);
        return is_array($data) ? $data : [];
    }

    private function saveSettings(array $data): void
    {
        @file_put_contents(
            $this->settingsPath(),
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }

    private function fetchNodes(): array
    {
        try {
            $resp = \Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . config('blueprint.application_api_key', ''),
            ])->get(config('app.url') . '/api/application/nodes?per_page=100');
            if ($resp->successful()) {
                $data = $resp->json('data', []);
                return is_array($data) ? $data : [];
            }
        } catch (\Throwable $e) {}
        return [];
    }

    public function index(Request $request): View
    {
        $s = $this->loadSettings();
        $settings = [
            'brandName'      => $s['brandName']      ?? 'Aether',
            'brandTagline'   => $s['brandTagline']   ?? 'Game Panel',
            'brandLogo'      => $s['brandLogo']      ?? '',
            'logo'           => $s['logo']           ?? '',
            'loginTitle'     => $s['loginTitle']     ?? 'Welcome back',
            'loginSubtitle'  => $s['loginSubtitle']  ?? 'Sign in to manage your game servers',
            'loginLogo'      => $s['loginLogo']      ?? '',
            'loginLogoStyle' => $s['loginLogoStyle'] ?? 'default',
            'accent'         => $s['accent']         ?? 'sky',
            'defaultTheme'   => $s['defaultTheme']   ?? 'auto',
            'accent1'        => $s['accent1']        ?? '',
            'accent2'        => $s['accent2']        ?? '',
            'glassBlur'      => (int) ($s['glassBlur']  ?? 20),
            'radiusCard'     => (int) ($s['radiusCard'] ?? 24),
            'trackedNodes'   => (array) ($s['trackedNodes']   ?? []),
            'showNodeStats'  => (bool)  ($s['showNodeStats']  ?? true),
        ];

        $presets = [
            ['id' => 'sky',    'name' => 'Sky',     'a1' => '#4f7cff', 'a2' => '#7cc2ff'],
            ['id' => 'indigo', 'name' => 'Indigo',  'a1' => '#6366f1', 'a2' => '#93a5fd'],
            ['id' => 'cyan',   'name' => 'Glacier', 'a1' => '#0891b2', 'a2' => '#67e8f9'],
            ['id' => 'violet', 'name' => 'Iris',    'a1' => '#8b5cf6', 'a2' => '#c0a4fc'],
            ['id' => 'mint',   'name' => 'Mint',    'a1' => '#10b981', 'a2' => '#6ee7b7'],
            ['id' => 'rose',   'name' => 'Rose',    'a1' => '#f43f5e', 'a2' => '#fda4af'],
            ['id' => 'amber',  'name' => 'Amber',   'a1' => '#f59e0b', 'a2' => '#fcd34d'],
        ];

        $nodes = $this->fetchNodes();

        return $this->view->make('admin.extensions.aether.index', [
            'root'      => '/admin/extensions/aether',
            'blueprint' => $this->blueprint,
            'settings'  => $settings,
            'presets'   => $presets,
            'nodes'     => $nodes,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'brandName'      => 'nullable|string|max:60',
            'brandTagline'   => 'nullable|string|max:80',
            'brandLogo'      => 'nullable|string|max:2200000',
            'logo'           => 'nullable|string|max:2200000',
            'loginTitle'     => 'nullable|string|max:80',
            'loginSubtitle'  => 'nullable|string|max:140',
            'loginLogo'      => 'nullable|string|max:2200000',
            'loginLogoStyle' => 'nullable|in:default,custom',
            'accent'         => 'required|in:sky,indigo,cyan,violet,mint,rose,amber,custom',
            'defaultTheme'   => 'required|in:auto,light,dark',
            'accent1'        => 'nullable|regex:/^#[0-9a-fA-F]{6}$/',
            'accent2'        => 'nullable|regex:/^#[0-9a-fA-F]{6}$/',
            'glassBlur'      => 'nullable|integer|min:0|max:40',
            'radiusCard'     => 'nullable|integer|min:8|max:40',
            'trackedNodes'   => 'nullable|array',
            'trackedNodes.*' => 'integer',
            'showNodeStats'  => 'nullable|boolean',
        ]);

        $existing = $this->loadSettings();
        $existing['brandName']      = $data['brandName']      ?? 'Aether';
        $existing['brandTagline']   = $data['brandTagline']   ?? 'Game Panel';
        $existing['brandLogo']      = $data['brandLogo']      ?? '';
        $existing['logo']           = $data['logo']           ?? '';
        $existing['loginTitle']     = $data['loginTitle']     ?? 'Welcome back';
        $existing['loginSubtitle']  = $data['loginSubtitle']  ?? 'Sign in to manage your game servers';
        $existing['loginLogo']      = $data['loginLogo']      ?? '';
        $existing['loginLogoStyle'] = $data['loginLogoStyle'] ?? 'default';
        $existing['accent']         = $data['accent'];
        $existing['defaultTheme']   = $data['defaultTheme'];
        $existing['accent1']        = $data['accent1']        ?? '';
        $existing['accent2']        = $data['accent2']        ?? '';
        $existing['glassBlur']      = (string) ($data['glassBlur']  ?? 20);
        $existing['radiusCard']     = (string) ($data['radiusCard'] ?? 24);
        $existing['trackedNodes']   = $data['trackedNodes']   ?? [];
        $existing['showNodeStats']  = (bool) ($data['showNodeStats'] ?? false);

        $this->saveSettings($existing);

        return redirect()->route('admin.extensions.aether.index')
            ->with('success', 'Aether settings saved.');
    }

    public function post(Request $request): RedirectResponse
    {
        return $this->update($request);
    }
}
