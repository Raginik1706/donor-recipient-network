<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonorHandler;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('welcome');
});


Route::get('/donor-form', function () {
    return view('donorform');  // jo form ka file name hai
});

Route::post('/donor/store', [DonorHandler::class,'donorRegister'])->name('donor.store');

Route::post('/find-donor' , [DonorHandler::class , 'findDonor'])->name('find.donor');

// Route::get('/registerForm', function () {
//     return view('register');
// });

Route::post('/register', [DonorHandler::class, 'register'])->name('register');

Route::get('/request-blood' , function()
{
    return view('request-blood');
});
Route::post('/request-blood-donor' , [DonorHandler::class, 'bloodRequest'])->name('request-donor.store');

Route::post('/contact-us' , [DonorHandler::class , 'contactInfo'])->name('contact-us');