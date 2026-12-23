<?php

use Illuminate\Support\Facades\Route;

Route::get('/clear', function () {
    echo "clear thành công !";
    echo "<br><a href='/".config('app.route-backend')."'>back to admin</a>";
    Artisan::call('optimize:clear');
    flushCached();
    return ResponseCache::clear();
})->name('clear')->middleware( ['auth', 'doNotCacheResponse', 'clearCache']);

