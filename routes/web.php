<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AreasController;
use App\Http\Controllers\BillsController;
use App\Http\Controllers\ClientsController;
use App\Http\Controllers\PlansController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\ConcernsController;
use App\Http\Controllers\InstallationController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;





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
})->name('welcome');

Route::get('/login', function () {
    return view('login');
})->name('login');


Route::get('/profile', function () {
    return view('techDashboard.profile');
})->name('profile');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::post('/login/process', [UserController::class, 'process'])->name('login.process');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::controller(PlansController::class)->group(function(){
Route::get('/plans', 'index')->name('plans')->middleware('auth');
Route::post('/add/plans', 'store');
Route::put('/plan/{id}', 'update')->name('plan.update');
Route::delete('plan/{id}', 'destroy')->name('plan.destroy');
Route::get('/plans/archived', 'archived')->name('plans.archived');
Route::put('/plans/{id}/restore',  'restore')->name('plans.restore');
Route::get('/plans/search', 'search')->name('plans.search');
});

Route::controller(AreasController::class)->group(function(){
Route::get('/areas/clients/{id}', 'getClientsByArea');
Route::get('/areas', 'index')->name('areas')->middleware('auth');
Route::post('/add/areas', 'store');
Route::put('/areas/{id}', 'update')->name('area.update');
Route::delete('areas/{id}', 'destroy')->name('area.destroy');
Route::get('/areas/archived', 'archived')->name('areas.archived');
Route::put('/areas/{id}/restore',  'restore')->name('areas.restore');
Route::get('/areas/search', 'search')->name('areas.search');
});

Route::controller(ClientsController::class)->group(function(){
Route::get('/clients', 'index')->name('clients')->middleware('auth');
Route::post('/add/clients', 'store');
Route::put('/clients/{id}', 'update')->name('client.update');
Route::delete('clients/{id}', 'destroy')->name('client.destroy');
Route::get('/clients/archived', 'archived')->name('clients.archived');
Route::put('/clients/{id}/restore',  'restore')->name('clients.restore');
Route::get('/clients/search', 'search')->name('clients.search');
Route::get('/clients/{id}/bills',  'getBills');
Route::post('/clients/{id}/generate-soa', 'generateSOA')->name('clients.generate-soa');
Route::get('/clients/{id}/available-months',  'getAvailableMonths')->name('clients.available-months');
});

Route::controller(BillsController::class)->group(function(){
Route::get('/bills', 'index')->name('bills')->middleware('auth');
Route::post('/add/bills', 'store');
Route::put('/bills/{id}', 'update')->name('bill.update');
Route::delete('bills/{id}', 'destroy')->name('bill.destroy');
Route::get('/bills/archived', 'archived')->name('bills.archived');
Route::put('/bills/{id}/restore',  'restore')->name('bills.restore');
Route::get('/bills/search', 'search')->name('bills.search');
Route::get('/bills/create/{client_id}', 'createBillForm')->name('bills.create.form');
});

Route::controller(PaymentsController::class)->group(function(){
Route::get('/payments', 'index')->name('payments')->middleware('auth');
Route::post('/add/payments', 'store');
Route::put('/payments/{id}', 'update')->name('payment.update');
Route::delete('payments/{id}', 'destroy')->name('payment.destroy');
Route::get('/payments/archived', 'archived')->name('payments.archived');
Route::put('/payments/{id}/restore',  'restore')->name('payments.restore');
Route::get('/payments/search', 'search')->name('payments.search');
Route::get('/get-bills/{client_id}', 'getBills');

});


Route::controller(UserController::class)->group(function(){
Route::get('/users', 'index')->name('users')->middleware('auth');
Route::post('/add/users', 'store');
Route::put('/users/{id}', 'update')->name('user.update');
Route::delete('users/{id}', 'destroy')->name('user.destroy');
Route::get('/users/archived', 'archived')->name('users.archived');
Route::put('/users/{id}/restore',  'restore')->name('users.restore');
Route::get('/users/search', 'search')->name('users.search');
Route::post('/change-password', 'changePassword')->name('change.password');
});

Route::controller(TechnicianController::class)->group(function(){
Route::get('/technicians', 'index')->name('technicians')->middleware('auth');
Route::post('/add/technicians', 'store');
Route::put('/technicians/{id}', 'update')->name('technician.update');
Route::delete('technicians/{id}', 'destroy')->name('technician.destroy');
Route::get('/technicians/archived', 'archived')->name('technicians.archived');
Route::put('/technicians/{id}/restore',  'restore')->name('technicians.restore');
Route::get('/technicians/search', 'search')->name('technicians.search');
});

Route::controller(InstallationController::class)->group(function(){
Route::get('/installations', 'index')->name('installations')->middleware('auth');
Route::post('/add/installations', 'store');
Route::put('/installations/{id}', 'update')->name('installation.update');
Route::delete('installations/{id}', 'destroy')->name('installation.destroy');
Route::get('/installations/archived', 'archived')->name('installations.archived');
Route::put('/installations/{id}/restore',  'restore')->name('installations.restore');
Route::get('/installations/search', 'search')->name('installations.search');

Route::get('/install', 'techIndex')->name('install')->middleware('auth');
Route::put('/installation/{id}/done',  'markAsDone')->name('install.done');
});

Route::controller(ConcernsController::class)->group(function(){
Route::get('/concerns', 'index')->name('concerns')->middleware('auth');
Route::post('/add/concerns', 'store');
Route::put('/concerns/{id}', 'update')->name('concern.update');
Route::delete('concerns/{id}', 'destroy')->name('concern.destroy');
Route::get('/concerns/archived', 'archived')->name('concerns.archived');
Route::put('/concerns/{id}/restore',  'restore')->name('concerns.restore');
Route::get('/concerns/search', 'search')->name('concerns.search');

Route::get('/technical', 'concernsIndex')->name('technical')->middleware('auth');
    Route::put('/concern/{id}/done', 'markAsDone')->name('concern.done');
});

Route::put('/profile/name', [ProfileController::class, 'updateName'])->name('profile.update.name');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');