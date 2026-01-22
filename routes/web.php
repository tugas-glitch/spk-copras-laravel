<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoprasController;

Route::get('/', [CoprasController::class, 'index'])->name('input');
Route::post('/process', [CoprasController::class, 'process'])->name('process');
Route::get('/result', [CoprasController::class, 'result'])->name('result');
Route::get('/process-detail', [CoprasController::class, 'processDetail'])->name('process.detail');

Route::post('/import-excel', [CoprasController::class, 'importExcel'])->name('import.excel');

Route::get('/reset-excel', function () {
    session()->forget('excel_vendors');
    return redirect()->route('input');
})->name('reset.excel');

Route::get('/about-copras', function () {
    return view('about');
})->name('about.copras');
