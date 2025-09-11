<?php

use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/hospitals');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('hospitals', HospitalController::class);
    Route::resource('patients', PatientController::class);
    
    Route::post('/patients/filter', [PatientController::class, 'filterByHospital'])->name('patients.filter');
});
