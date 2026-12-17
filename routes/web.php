<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
| Español en la raíz (nombres sin prefijo) e inglés bajo /en (nombres "en.*").
| En las vistas usa lroute('nombre') para enlazar en el idioma actual.
*/

Route::middleware('locale:es')->group(function () {
    Route::get('/', [CatalogController::class, 'home'])->name('home');
    Route::get('/libros', [CatalogController::class, 'books'])->name('books.index');
    Route::get('/libros/{slug}', [CatalogController::class, 'book'])->name('books.show');
    Route::get('/colecciones/{slug}', [CatalogController::class, 'series'])->name('series.show');

    Route::view('/sobre-nosotros', 'pages.about')->name('about');
    Route::get('/contacto', [ContactController::class, 'show'])->name('contact');
    Route::post('/contacto', [ContactController::class, 'send'])->middleware('throttle:5,10')->name('contact.send');
    Route::view('/marca', 'pages.brand')->name('brand');

    Route::view('/aviso-legal', 'legal.notice')->name('legal.notice');
    Route::view('/privacidad', 'legal.privacy')->name('legal.privacy');
    Route::view('/cookies', 'legal.cookies')->name('legal.cookies');
});

Route::prefix('en')->name('en.')->middleware('locale:en')->group(function () {
    Route::get('/', [CatalogController::class, 'home'])->name('home');
    Route::get('/books', [CatalogController::class, 'books'])->name('books.index');
    Route::get('/books/{slug}', [CatalogController::class, 'book'])->name('books.show');
    Route::get('/series/{slug}', [CatalogController::class, 'series'])->name('series.show');

    Route::view('/about', 'pages.about')->name('about');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'send'])->middleware('throttle:5,10')->name('contact.send');
    Route::view('/brand', 'pages.brand')->name('brand');

    Route::view('/legal-notice', 'legal.en.notice')->name('legal.notice');
    Route::view('/privacy', 'legal.en.privacy')->name('legal.privacy');
    Route::view('/cookies', 'legal.en.cookies')->name('legal.cookies');
});
