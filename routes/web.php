<?php

use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Fallback for local Windows development servers that cannot resolve the public/storage junction.
Route::get('/storage/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->response($path);
})->where('path', '.*')->name('public-storage');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
Route::get('/appointment', [AppointmentController::class, 'create'])->name('appointments.create');
Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{category}/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/blog/{category}', [BlogController::class, 'category'])->name('blog.category');

// Services Routes
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::redirect('/services/24-7-pharmacy-emergency', '/services/cardiology-service', 301);
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Specialist Doctors Routes
Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
Route::get('/doctors/{slug}', [DoctorController::class, 'show'])->name('doctors.show');

// Custom pages created from the Pages section in the admin panel. Keep this last
// so it never captures one of the dedicated website routes above.
Route::get('/{slug}', [PageController::class, 'show'])->name('pages.show');
