<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\UserController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PurchaseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Authenticated User
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Login & Register
|--------------------------------------------------------------------------
*/

Route::post('login', [UserController::class, 'login']);

Route::post('register', [UserController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Authenticated API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    */

    Route::prefix('product')
        ->name('api.product.')
        ->group(function () {

            Route::get('/list', [ProductController::class, 'index'])
                ->name('index');

            Route::get('/create', [ProductController::class, 'create'])
                ->name('create');

            Route::get('/search', [ProductController::class, 'search'])
                ->name('search');

            Route::post('/add', [ProductController::class, 'store'])
                ->name('store');

            Route::get('/importView', [ProductController::class, 'importView'])
                ->name('importView');

            Route::post('/import', [ProductController::class, 'import'])
                ->name('import');

            Route::get('/edit/{id}', [ProductController::class, 'edit'])
                ->name('edit');

            Route::post('/update/{id}', [ProductController::class, 'update'])
                ->name('update');

            Route::get('/status', [ProductController::class, 'status'])
                ->name('status');

            Route::get('/delete', [ProductController::class, 'destroy'])
                ->name('destroy');
        });

    /*
    |--------------------------------------------------------------------------
    | Purchase
    |--------------------------------------------------------------------------
    */

    Route::prefix('purchase')
        ->name('api.purchase.')
        ->group(function () {

            Route::get('/list', [PurchaseController::class, 'index'])
                ->name('index');

            Route::any('/getPrice', [PurchaseController::class, 'getPrice'])
                ->name('getPrice');

            Route::any('/clientinfo', [PurchaseController::class, 'clientinfo'])
                ->name('clientinfo');

            Route::any('/getMedicine', [PurchaseController::class, 'getMedicine'])
                ->name('getMedicine');

            Route::post('/add-item', [PurchaseController::class, 'add_item'])
                ->name('item');

            Route::post('/add-expiry', [PurchaseController::class, 'add_expiry'])
                ->name('expiry');

            Route::post('/add-batch', [PurchaseController::class, 'add_batch'])
                ->name('batch');

            Route::post('/add-qty', [PurchaseController::class, 'add_qty'])
                ->name('qty');

            Route::post('/add-price', [PurchaseController::class, 'add_price'])
                ->name('price');

            Route::get('/all-clear', [PurchaseController::class, 'clean'])
                ->name('clean');

            Route::get('/all-remove', [PurchaseController::class, 'remove'])
                ->name('remove');

            Route::post('/item-save', [PurchaseController::class, 'item_save'])
                ->name('submit');
        });
});