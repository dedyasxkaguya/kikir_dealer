<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\informationController;
use App\Http\Controllers\InstallmentController;
use App\Http\Controllers\UserController;
use App\Models\Information;
use App\Models\installment;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//users
Route::get('/api/users',[UserController::class,'index'])->name('api.user');
Route::get('/user/register', function () {
    return view('register');
});
Route::get('/user/login', function () {
    return view('login');
});
Route::get('/dashboard/{user}', function (User $user) {
    return view('dashboard',["user"=>$user]);
})->name('dashboard');
Route::post('/api/user/register',[UserController::class,'storeData'])->name('register.user');
Route::post('/api/user/login', [UserController::class,'login'])->name("login.user");
//cars

Route::get('/api/cars', [CarController::class,'index']);
Route::get('/api/informations', [informationController::class,'index']);

Route::post('/api/informations/register', [informationController::class,'storeData'])->name("register.info");

Route::get('information/register', function () {
    return view('information_register');
})->name('register.information');
Route::get('/cars', function () {
    return view('carsList');
})->name('cars');

//informations blyat

Route::get('/installment/{user}/{information}', function (User $user , Information $information) {
    return view('installment',["user"=>$user,"information"=>$information]);
});
Route::get('/api/installment',[InstallmentController::class,'index']);
Route::post('/ConInstallmentController', [InstallmentController::class,'storeData'])->name('installment.request');