<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'status' => 'ok',
        'data' => [
            'message' => 'API is working',
        ]
    ]);
});
