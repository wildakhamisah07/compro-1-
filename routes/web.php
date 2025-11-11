<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Models\Home;

Route::get('/', function () {
    $homes = Home::orderBy('id', 'DESC')->limit(2)->get();
    return view('compro.index', compact('homes'));
})->name('home.index');

Route::get('about', function () {
    return view('compro.about');
})->name('about.index');

Route::get('courses', function () {
    return view('compro.courses');
})->name('courses.index');

Route::get('testimonial', function () {
    return view('compro.testimonial');
})->name('testimonial.index');

Route::get('team', function () {
    return view('compro.team');
})->name('team.index');

Route::get('404', function () {
    return view('compro.404');
})->name('404.index');

Route::get('contact', function () {
    return view('compro.contact');
})->name('contact.index');

Route::get('login', function () {
    return view('admin.login');
})->name('login.index');

Route::get('dashboard', function () {
    return view('admin.app');
})->name('app.index');

Route::get('homeadmin', [HomeController::class, 'index'])->name('homeadmin.index');

Route::get('homeadmin/create', [\App\Http\Controllers\HomeController::class, 'create'])->name('homeadmin.create');
//utk munculin form dan namplin data = get

Route::post('homeadmin/store', [\App\Http\Controllers\HomeController::class, 'store'])->name('homeadmin.store');
Route::get('homeadmin/edit/{id}', [\App\Http\Controllers\HomeController::class, 'edit'])->name('homeadmin.edit');
Route::put('homeadmin/update/{id}', [\App\Http\Controllers\HomeController::class, 'update'])->name('homeadmin.update');
Route::delete('homeadmin/destroy/{id}', [\App\Http\Controllers\HomeController::class, 'destroy'])->name('homeadmin.destroy');
//======================================================================================================================================
Route::resource('aboutadmin', \App\Http\Controllers\AboutController::class);

