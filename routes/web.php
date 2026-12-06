<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Catalog\CatalogController;
use App\Models\Catalog;
use App\Models\Feedback;
use App\Http\Controllers\Feedback\FeedbackController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/FAQ', function () {
    return view('FAQ');
})->name('FAQ');

Route::get('/Guide', function () {
    return view('Guide');
})->name('Guide');

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('aboutus');

Route::get('/contacts', function () {
    return view('contacts');
})->name('contacts');

// Public page: shows every testimonial with who sent it and when (reports stay admin-only)
Route::get('/testimonials', function () {
    $testimonials = Feedback::with('user')->where('type', 'testimonial')->latest()->get();
    return view('testimonials')->with('testimonials', $testimonials);
})->name('testimonials');

Route::get('/insurance', function () {
    return view('insurance');
})->name('insurance');

Route::get('/calculator', function () {
    return view('calculator');
})->name('calculator');

Route::get('/filter/{company}', [App\Http\Controllers\CatalogController::class, 'filter']);

// "Add Report" goes through the controller so the login check applies to it too
Route::get('/create2', [FeedbackController::class, 'create2'])->name('feedback.create2');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/calculate', 'Calculator@calculatefunc');


Route::resource('catalog', CatalogController::class);
// show, edit and update were never finished, so only these four routes exist
Route::resource('feedback', FeedbackController::class)->only(['index', 'create', 'store', 'destroy']);

Route::get('catalog/filter/sale_type/{type}', function ($type) {
    $items = Catalog::all()->where('sale_type',$type);
      return view('catalog/index')->with('items', $items);
});

Route::get('catalog/filter/type/{type}', function ($type) {
    $items = Catalog::all()->where('type',$type);
      return view('catalog/index')->with('items', $items);
});

Route::get('catalog/filter/company/{type}', function ($type) {
    $items = Catalog::all()->where('company',$type);
      return view('catalog/index')->with('items', $items);
});
