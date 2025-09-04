<?php

use Illuminate\Support\Facades\Route;

Route::get('return-welcome', function () {
    return response()->json(['message' => 'Hello from API and to work this i make added route to RouteServiceProvider.php manually']);
});
