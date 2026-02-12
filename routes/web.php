<?php

use App\Http\Controllers\APIController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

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

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function() {
//     return view('web.index');
// })->name('home');

// Route::get('/about-us', function(){
//     return view('web/about-us');
// })->name('about_us');


// Route::get('/learning', function(){
//     return view('web/learning');
// })->name('learning');

// Route::get('/contact-us', function(){
//     return view('web/contact-us');
// })->name('contact_us');

Route::get('/privacy-policy', function(){
    return view('web/privacy-policy');
})->name('privacy_policy');

// Route::get('/learning-details', function(){
//     return view('web/learning-details');
// })->name('learning_details');

Route::get('/register-form', function(){
    return view('web/register-form');
})->name('register_form');

Route::get('/nomination-form', function(){
    return view('web/nomination-form');
})->name('nomination_form');

Route::get('/self-assessment', function(){
    return view('web/senior-self-assessment');
})->name('senior_self_assessment');

// Route::get('/resource-hub', function(){
//     return view('web/resource-hub');
// })->name('resource_hub');

Route::get('/assessment-form', function(){
    return view('web/assessment-form');
})->name('assessment_form');



Route::get('/learning-details', [APIController::class, 'fetchEventsDataSeo'])->name('learning_details');
Route::get('/about-us', [APIController::class, 'AboutusSeo'])->name('about_us');
Route::get('/contact-us', [APIController::class, 'ContactusSeo'])->name('contact_us');
Route::get('/resource-hub', [APIController::class, 'ResourceSeo'])->name('resource_hub');
Route::get('/', [APIController::class, 'homepageSeo'])->name('home');
Route::get('/learning', [APIController::class, 'LearningSeo'])->name('learning');



