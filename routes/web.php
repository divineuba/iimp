<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');

Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'index']);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/profileupdate', [App\Http\Controllers\HomeController::class, 'update'])->name('profileupdate');

//Staff
Route::get('/staff_dashboard', [App\Http\Controllers\StaffController::class, 'staffdashboard'])->name('staff_dashboard');
Route::get('/staff_profile', [App\Http\Controllers\StaffController::class, 'staffprofile'])->name('staff_profile');
Route::get('/staff_applylist', [App\Http\Controllers\StaffController::class, 'applylist'])->name('staff_applylist');
Route::get('/staff_view/{id}', [App\Http\Controllers\StaffController::class, 'applyview'])->name('staff_applyview');

Route::get('/staff_update/{id}', [App\Http\Controllers\StaffController::class, 'updatedetails']);
Route::post('/staff_update', [App\Http\Controllers\StaffController::class, 'updatestaff'])->name('staff_update');

Route::get('/staff_query/{id}', [App\Http\Controllers\StaffController::class, 'query'])->name('staff_query');

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('dashboard');

Route::get('/staff_apply', [App\Http\Controllers\StaffController::class, 'apply'])->name('staff_apply');
Route::post('/staff_apply/document', [App\Http\Controllers\StaffController::class, 'applydocument'])->name('staff_apply_document');
Route::post('/staff_apply/training', [App\Http\Controllers\StaffController::class, 'applytraining'])->name('staff_apply_training');
Route::post('/staff_apply/experience', [App\Http\Controllers\StaffController::class, 'applyexperience'])->name('staff_apply_experience');


Route::get('/maintenance', [App\Http\Controllers\MaintenanceController::class, 'index'])->name('maintainance.index');
Route::get('/maintenance/view/{id}', [App\Http\Controllers\MaintenanceController::class, 'view'])->name('maintainance.view');
Route::get('/maintenance/new', [App\Http\Controllers\MaintenanceController::class, 'create'])->name('maintainance_create');

Route::get('/workorder', [App\Http\Controllers\WorkOrderController::class, 'index'])->name('workorder.index');
Route::get('/workorder/view/{id}', [App\Http\Controllers\WorkOrderController::class, 'view'])->name('workorder.view');
Route::get('/workorder/new', [App\Http\Controllers\WorkOrderController::class, 'create'])->name('workorder_create');


Route::get('/devices', [App\Http\Controllers\DeviceController::class, 'index'])->name('device.index');
Route::post('/device_submit', [App\Http\Controllers\DeviceController::class, 'store'])->name('device_submit');
Route::get('/device/view/{id}', [App\Http\Controllers\DeviceController::class, 'view'])->name('device.view');
Route::get('/device/new', [App\Http\Controllers\DeviceController::class, 'create'])->name('device_create');


Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('user.index');
Route::post('/user_submit', [App\Http\Controllers\UserController::class, 'store'])->name('user_submit');
Route::get('/user/view/{id}', [App\Http\Controllers\UserController::class, 'view'])->name('user.view');
Route::get('/user/new', [App\Http\Controllers\UserController::class, 'create'])->name('user_create');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
