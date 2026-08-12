<?php

use Illuminate\Support\Facades\Route;

// This is an API-only backend (see routes/api.php) — no Blade frontend.
// The root path returns a minimal status response rather than a view,
// mainly so hitting it in a browser confirms the app booted correctly.
Route::get('/', function () {
    return response()->json([
        'name' => config('app.name'),
        'status' => 'ok',
    ]);
});
