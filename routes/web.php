<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => config('app.name'),
        'status' => 'ok',
        'api' => [
            'beds' => url('/api/beds'),
            'health' => url('/up'),
        ],
    ]);
});
