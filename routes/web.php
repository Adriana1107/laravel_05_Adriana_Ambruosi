<?php

use Illuminate\Support\Facades\route;
use App\Http\Controllers\PublicController;

route::get('/', [PublicController::class, 'welcome'])->name('home');

route::get('welcome', [PublicController::class, 'welcome'])->name('welcome');


route::get('articles', [PublicController::class, 'articles'])->name('articoli');

route::get('/articles/detail/{name}', [PublicController::class, 'articlesDetail'])->name('articlesDetail');

// Rotta GET per mostrare il form
Route::get('contactUs', function () {
    return view('components.contactUs');
})->name('contactUs.form');



route::post('contactUs', [PublicController::class, 'contactUs'])->name('contactUs');