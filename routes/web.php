<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Graph API',
        'version' => '1.0.0',
        'documentation' => url('/api/documentation')
    ]);
});
