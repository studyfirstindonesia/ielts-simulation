<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/api/documentation', 'api-documentation')->name('api.documentation');

Route::get('/api/openapi.json', function (): BinaryFileResponse {
    return response()->file(resource_path('openapi.json'), [
        'Content-Type' => 'application/json',
    ]);
})->name('api.openapi');
