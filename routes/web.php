<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('posts', 'pages::posts.index')->name('posts.index');
    Route::livewire('posts/id', 'pages::posts.edit')->name('posts.edit');
    Route::livewire('posts/categories', 'pages::posts.categories')->name('posts.categories');
});

require __DIR__.'/settings.php';
