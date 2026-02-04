<?php

use Illuminate\Support\Facades\Route;
use App\Models\Asset;
use App\Http\Controllers\PublicAssetController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/asset/{record}/print-qr', function (Asset $record) {
    return view('asset-print-qr', ['record' => $record]);
})->name('asset.print-qr');

Route::get('/scan/asset/{id}', [PublicAssetController::class, 'show'])->name('asset.public_view');