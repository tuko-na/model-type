<?php

/*
|--------------------------------------------------------------------------
| Bref Configuration
|--------------------------------------------------------------------------
|
| Static assets served directly by Lambda via Bref's ServeStaticAssets
| middleware. Vite build files are auto-discovered from manifest.json.
|
*/

// Auto-discover Vite build assets from manifest.json
$assets = [
    'favicon.ico',
    'favicon.svg',
    'logo.png',
    'site.webmanifest',
];

$manifestPath = public_path('build/manifest.json');
if (file_exists($manifestPath)) {
    $manifest = json_decode(file_get_contents($manifestPath), true);
    foreach ($manifest as $entry) {
        if (isset($entry['file'])) {
            $assets[] = 'build/' . $entry['file'];
        }
        // Include CSS files referenced by JS entries
        if (isset($entry['css'])) {
            foreach ($entry['css'] as $css) {
                $assets[] = 'build/' . $css;
            }
        }
    }
}

return [
    'assets' => $assets,
    'request_context' => false,
    'log_jobs' => true,
];
