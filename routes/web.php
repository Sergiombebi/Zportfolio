<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::view('/about', 'about')->name('about');
Route::view('/projects', 'projects.index')->name('projects');
Route::view('/blog', 'blog.index')->name('blog');
Route::view('/contact', 'contact')->name('contact');