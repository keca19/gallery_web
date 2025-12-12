<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Tambahin API route di sini kalau perlu.
| Sekarang kosong pun gapapa, yang penting file-nya ada.
|
*/

Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});
