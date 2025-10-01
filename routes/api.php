<?php

use App\Http\Controllers\Clients\ClientController;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\Orders\CollectionController;
use App\Http\Controllers\Orders\OrderController;
use App\Http\Controllers\Orders\PaymentController;
use App\Http\Controllers\Products\ProductController;
use App\Http\Controllers\Reports\SalesReportController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Users\UserAuthController;
use App\Http\Controllers\Users\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/', function (){
    return ['message'=>'API access ONLY'];
});

Route::get('/version', [UserAuthController::class, 'checkVersion']);
Route::post('/login', [UserAuthController::class, 'login']);
Route::post('send-reset-password', [UserAuthController::class, 'sendResetPassword']);
Route::post('reset-password', [UserAuthController::class, 'resetPassword']);
Route::get('download-pdf', [FileDownloadController::class, 'download']);

Route::middleware(['auth:sanctum','refresh.sanctum'])->group(function() {
    Route::get('/dashboard', [DashBoardController::class, 'index']);

    Route::get('/user', [UserAuthController::class, 'authUser']);
    Route::get('/logout', [UserAuthController::class, 'logoutUser']);

    Route::get('users',[UserController::class, 'index']);
    Route::get('users/dropdowns',[UserController::class, 'dropdowns']);
    Route::post('users',[UserController::class, 'save']);
    Route::post('users/updatePassword',[UserController::class, 'updatePassword']);
    Route::delete('users/{userID}',[UserController::class, 'delete']);

    Route::get('products',[ProductController::class, 'index']);
    Route::post('products',[ProductController::class, 'save']);
    Route::delete('products/{productID}',[ProductController::class, 'delete']);

    Route::get('clients',[ClientController::class, 'index']);
    Route::post('clients',[ClientController::class, 'save']);
    Route::delete('clients/{clientID}',[ClientController::class, 'delete']);

    Route::get('orders',[OrderController::class, 'index']);
    Route::get('orders/dropdowns',[OrderController::class, 'getDropDowns']);
    Route::post('orders/update-order-payments/{orderID}',[OrderController::class, 'updateOrderPayments']);
    Route::post('orders/update-order-collection/{orderID}',[OrderController::class, 'updateOrderCollection']);
    Route::post('orders',[OrderController::class, 'save']);
    Route::delete('orders/{orderID}',[OrderController::class, 'delete']);

    Route::get('collections',[CollectionController::class, 'index']);
    Route::post('collections',[CollectionController::class, 'save']);
    Route::delete('collections/{collectionID}',[CollectionController::class, 'delete']);

    Route::get('menus', [MenuController::class, 'index']);

    Route::get('payments', [PaymentController::class, 'index']);
    Route::delete('payments/{paymentID}',[PaymentController::class, 'delete']);

    Route::get('reports', [SalesReportController::class, 'index']);
    Route::get('reports/dropdowns', [SalesReportController::class, 'dropdowns']);

    Route::get('subscriptions', [SubscriptionController::class, 'index']);


    Route::post('password/email', [UserAuthController::class,'sendPasswordResetLinkEmail'])->middleware('throttle:5,1')->name('password.email');
    Route::post('password/reset', [UserAuthController::class,'resetPassword'])->name('password.reset');
});
