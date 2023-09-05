<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\SkillsController;
use App\Http\Controllers\Backend\PortfolioController;
use App\Http\Controllers\Backend\ResumsController;
use App\Http\Controllers\Backend\EducationController;
use App\Http\Controllers\Backend\ServicesController;
use App\Http\Controllers\Backend\StatsController;
use App\Http\Controllers\Backend\ContactController;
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


Route::get('/', [HomeController::class, 'index'])->name('home');

//Login to MyProfil Panal routes
Route::get('login', [AuthController::class, 'login'])->name('Auth.login');
Route::get('logout', [AuthController::class, 'logout'])->name('Auth.logout');
Route::post('login_admin', [AuthController::class, 'login_admin'])->name('Auth.login.admin');
Route::get('forgot', [AuthController::class, 'forgot'])->name('Auth.forgot');
Route::post('forgot_admin', [AuthController::class, 'forgot_admin'])->name('Auth.forgot.admin');

//Admin routes
Route::group(['middleware' => 'admin', 'prefix' => 'admin'], function () { 
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('home', [DashboardController::class, 'home'])->name('admin.home');
    Route::post('home/store', [DashboardController::class, 'home_store'])->name('admin.home.store');
    
    Route::get('about', [DashboardController::class, 'about'])->name('admin.about');
    Route::post('about/store', [DashboardController::class, 'about_store'])->name('admin.about.store');
   
    Route::resource('skills', SkillsController::class)->except(['create', 'edit', 'show' , 'delete']);
    Route::post('portfolio/intro', [PortfolioController::class,'intro'])->name('portfolio.intro');
    Route::resource('portfolio', PortfolioController::class);
    
    Route::post('resum/intro', [ResumsController::class,'intro'])->name('resum.intro');
    Route::resource('resum', ResumsController::class);
    Route::resource('education', EducationController::class);
    
    Route::resource('services', ServicesController::class);
    
    Route::resource('stats', StatsController::class);

    Route::post('contact/contact/Store', [ContactController::class, 'contact_store'])->name('contact.contact.store');
    Route::resource('contact', ContactController::class);
    
    
   
});
