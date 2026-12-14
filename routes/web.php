<?php

use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::controller(PublicSiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/kategori/{slug}', 'category')->name('category.show')->where('slug', '[A-Za-z0-9\-]+');
    Route::get('/artikel/{slug}', 'article')->name('article.show')->where('slug', '[A-Za-z0-9\-]+');
    Route::get('/cari', 'search')->name('search');
    Route::get('/tentang', 'about')->name('about');
    Route::get('/kontak', 'contact')->name('contact');
    Route::post('/kontak', 'submitContact')->name('contact.submit')->middleware('throttle:10,1');
});

require __DIR__.'/reader.php';
