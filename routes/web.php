<?php
// Aether Theme — preview route
use Illuminate\Support\Facades\Route;

Route::get('/preview', function () {
    $sFile = storage_path('framework/cache/data/aether/settings.json');
    $s = is_file($sFile) ? (json_decode(@file_get_contents($sFile), true) ?: []) : [];
    $brand = [
        'accent'  => $s['accent']   ?? 'sky',
        'a1'      => $s['accent1']  ?? '',
        'a2'      => $s['accent2']  ?? '',
    ];
    return view('blueprint.extensions.aether.preview', ['brand' => $brand]);
})->name('aether.preview');
