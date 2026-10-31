<?php

use App\Http\Controllers\RuangSidangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('ruang.index');
});

Route::resource('ruang', RuangSidangController::class);