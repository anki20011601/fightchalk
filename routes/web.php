<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\User\userController;
use App\Http\Controllers\Admin\PramotionController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventdetailController;
use App\Http\Controllers\Admin\VpmController;
use App\Http\Controllers\Admin\SportsBooksController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/admin/login', function () {
    return view('auth.admin_login');
});

// admin protected routes
Route::group(['middleware' => 'is_admin'], function () {

    Route::get('/admin', [HomeController::class, 'adminHome'])->name('admin.home')->middleware('is_admin');
    Route::get('/admin/dashboard', [HomeController::class, 'dashboard'])->name('admin.dashboard');

    // praotion and events
    Route::get('/pramotion/index', [PramotionController::class, 'index'])->name('admin.pramotion.index');
    Route::get('/pramotion/store', [PramotionController::class, 'create'])->name('admin.pramotion.create');
    Route::post('/pramotion/store', [PramotionController::class, 'store'])->name('admin.pramotion.store');
    Route::get('/pramotion/edit/{id}', [PramotionController::class, 'edit'])->name('admin.pramotion.edit');
    Route::patch('/pramotion/update/{id}', [PramotionController::class, 'update'])->name('admin.pramotion.update');
    Route::delete('/pramotion/destroy/{id}', [PramotionController::class, 'destroy'])->name('admin.pramotion.destroy');


    Route::get('/event/index', [EventController::class, 'index'])->name('admin.event.index');
    Route::get('/event/store', [EventController::class, 'create'])->name('admin.event.create');
    Route::post('/event/store', [EventController::class, 'store'])->name('admin.event.store');
    Route::get('/event/edit/{id}', [EventController::class, 'edit'])->name('admin.event.edit');
    Route::patch('/event/update/{id}', [EventController::class, 'update'])->name('admin.event.update');
    Route::delete('/event/destroy/{id}', [EventController::class, 'destroy'])->name('admin.event.destroy');

    // event details
    Route::get('/event_detail/index', [EventdetailController::class, 'index'])->name('admin.event_detail.index');
    Route::get('/event_detail/store', [EventdetailController::class, 'create'])->name('admin.event_detail.create');
    Route::post('/event_detail/store', [EventdetailController::class, 'store'])->name('admin.event_detail.store');
    Route::get('/event_detail/edit/{id}', [EventdetailController::class, 'edit'])->name('admin.event_detail.edit');
    Route::patch('/event_detail/update/{id}', [EventdetailController::class, 'update'])->name('admin.event_detail.update');
    Route::delete('/event_detail/destroy/{id}', [EventdetailController::class, 'destroy'])->name('admin.event_detail.destroy');

    // event details
    Route::get('/vpmreview/index', [VpmController::class, 'index'])->name('admin.vpmreview.index');
    Route::get('/vpmreview/store', [VpmController::class, 'create'])->name('admin.vpmreview.create');
    Route::post('/vpmreview/store', [VpmController::class, 'store'])->name('admin.vpmreview.store');
    Route::get('/vpmreview/edit/{id}', [VpmController::class, 'edit'])->name('admin.vpmreview.edit');
    Route::patch('/vpmreview/update/{id}', [VpmController::class, 'update'])->name('admin.vpmreview.update');
    Route::delete('/vpmreview/destroy/{id}', [VpmController::class, 'destroy'])->name('admin.vpmreview.destroy');


     // sportbooks details
     Route::get('/sportsbooks/index', [SportsBooksController::class, 'index'])->name('admin.sportsbooks.index');
     Route::get('/sportsbooks/store', [SportsBooksController::class, 'create'])->name('admin.sportsbooks.create');
     Route::post('/sportsbooks/store', [SportsBooksController::class, 'store'])->name('admin.sportsbooks.store');
     Route::get('/sportsbooks/edit/{id}', [SportsBooksController::class, 'edit'])->name('admin.sportsbooks.edit');
     Route::patch('/sportsbooks/update/{id}', [SportsBooksController::class, 'update'])->name('admin.sportsbooks.update');
     Route::delete('/sportsbooks/destroy/{id}', [SportsBooksController::class, 'destroy'])->name('admin.sportsbooks.destroy');
});


Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// page route
Route::get('/tape-study', [userController::class, 'tapeStudy'])->name('tape.study');
Route::get('/events', [userController::class, 'events'])->name('events');
Route::get('/sports-book', [userController::class, 'sportsBook'])->name('sports.book');
Route::get('/vpm-review', [userController::class, 'vpmReview'])->name('vpm.review');
Route::get('/pros-pick', [userController::class, 'prosPick'])->name('pros.pick');
Route::get('/bet-tracker', [userController::class, 'betTracker'])->name('bet.tracker');

//
Route::post('/getEvent', [userController::class, 'getEvent'])->name('get.event');
Route::post('/getEventDetail', [userController::class, 'getEventDetail'])->name('get.event.detail');