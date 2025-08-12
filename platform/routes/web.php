<?php

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\JiraController;
use App\Http\Controllers\OrganizationZabbixLabelController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AccessController;
use App\Http\Controllers\InventoryServersController;
use App\Http\Controllers\InventoryVirtualServersController;
use App\Http\Controllers\IPAdressController;
use App\Http\Controllers\SubnetController;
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

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect('/visitor');
    });

    Route::get('/admin', [\App\Http\Controllers\HomeController::class, 'index']);

    Route::get('profile', [\App\Http\Controllers\UserProfileController::class, 'index'])->name('user.profile.index');
    Route::get('edit/profile', [\App\Http\Controllers\UserProfileController::class, 'edit'])->name('edit.profile');
    Route::put('update/profile', [\App\Http\Controllers\UserProfileController::class, 'update'])->name('update.profile');
    Route::put('update/password', [\App\Http\Controllers\UserProfileController::class, 'updatePassword'])->name('update.password');

    Route::get('visitors/paid', [\App\Http\Controllers\VisitorsController::class, 'paid']);
    Route::get('visitors/unpaid', [\App\Http\Controllers\VisitorsController::class, 'unpaid']);
    Route::get('visitors/september', [\App\Http\Controllers\VisitorsController::class, 'september']);
    Route::resource('visitors', \App\Http\Controllers\VisitorsController::class);
    Route::resource('legal', \App\Http\Controllers\LegalController::class);
    Route::resource('online', \App\Http\Controllers\VisitorsOnlineController::class);


    Route::get('check-visitor', [\App\Http\Controllers\VisitorsController::class, 'check'])->name('visitors.check');
    Route::post('visitor', [\App\Http\Controllers\HomeController::class, 'visitor']);
    Route::post('visitor-legal', [\App\Http\Controllers\HomeController::class, 'legal']);
    Route::post('visitor-online', [\App\Http\Controllers\HomeController::class, 'online']);
    

    Route::get('/user/add', function () {
        return view('admin.add-user');
    });

});



Route::get('admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::get('main/success', function () {
    return view('admin.content.success');
})->name('main.success');

//Route::post('/visitor', [\App\Http\Controllers\HomeController::class, 'visitor']);
Route::post('/check-payment', [\App\Http\Controllers\HomeController::class, 'checkPayment']);
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index']);

Auth::routes();
