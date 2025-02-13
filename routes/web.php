<?php

use Illuminate\Support\Facades\Route;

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

Route::group(['prefix' => 'auth', 'middleware' => 'auth'], function () {
    Route::get('users', [App\Http\Controllers\DemoController::class, 'demoAuth']);
});

// route::get('index', [App\Http\Controllers\DemoController::class, 'index']);
route::post('update/{id}', [App\Http\Controllers\DemoController::class, 'update']);
route::get('query-builder', [App\Http\Controllers\DemoController::class, 'queryBuilder']);
route::post('query-builder/update/{id}', [App\Http\Controllers\DemoController::class, 'updateCategory']);
route::get('query-builder/delete/{id}', [App\Http\Controllers\DemoController::class, 'deleteCategory']);

route::post('/upload-file', [App\Http\Controllers\DemoController::class, 'uploadFile']);

/**
 * Routes for bigstore website
 */
Route::get('/login', [App\Http\Controllers\Auth\AuthController::class, 'login']);
Route::post('/login', [App\Http\Controllers\Auth\AuthController::class, 'doLogin']);
Route::get('/logout', [App\Http\Controllers\Auth\AuthController::class, 'logout']);
Route::get('/register', [App\Http\Controllers\Auth\AuthController::class, 'register']);
Route::post('/register', [App\Http\Controllers\Auth\AuthController::class, 'postRegister']);
Route::get('/auth-link/{md5}', [App\Http\Controllers\Auth\AuthController::class, 'authProcess']);

Route::get('/', [App\Http\Controllers\UserController::class, 'index']);
Route::get('/index', [App\Http\Controllers\UserController::class, 'index']);
Route::get('/home', [App\Http\Controllers\UserController::class, 'index']);
Route::get('/category/{id}', [App\Http\Controllers\UserController::class, 'category']);
Route::get('/search', [App\Http\Controllers\UserController::class, 'search']);
Route::get('/product/{id}', [App\Http\Controllers\UserController::class, 'detail']);
Route::get('/carts', [App\Http\Controllers\UserController::class, 'cartList']);
Route::get('/carts/store/{id}', [App\Http\Controllers\UserController::class, 'cartStore']);
Route::get('/carts/minus/{id}', [App\Http\Controllers\UserController::class, 'cartMinus']);
Route::get('/carts/plus/{id}', [App\Http\Controllers\UserController::class, 'cartPlus']);
Route::get('/carts/remove/{id}', [App\Http\Controllers\UserController::class, 'cartRemove']);
Route::post('/checkout', [App\Http\Controllers\UserController::class, 'checkout']);
Route::get('/purchase-success', [App\Http\Controllers\UserController::class, 'purchaseSuccess']);

Route::group(['prefix'=> 'admin', 'middleware' => 'CheckAdminLogin'], function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard']);

    Route::group(['prefix' => 'categories'], function () {
        Route::get('/', [App\Http\Controllers\Admin\CategoryController::class, 'index']);
        Route::get('/delete/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy']);
        Route::get('/add', [App\Http\Controllers\Admin\CategoryController::class, 'add']);
        Route::post('/store', [App\Http\Controllers\Admin\CategoryController::class, 'store']);
        Route::get('/edit/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'edit']);
        Route::post('/update/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update']);
    });
    
    Route::group(['prefix' => 'product'], function () {
        Route::get('create', [App\Http\Controllers\Admin\ProductController::class, 'create']);
        Route::post('store', [App\Http\Controllers\Admin\ProductController::class, 'store']);
        Route::get('edit/{id}', [App\Http\Controllers\Admin\ProductController::class, 'edit']);
        Route::post('update/{id}', [App\Http\Controllers\Admin\ProductController::class, 'update']);
        Route::post('/{id}/add/income', [App\Http\Controllers\Admin\ProductController::class, 'income']);
        Route::post('add-image/{id}', [App\Http\Controllers\Admin\ProductController::class, 'addImage']);
        Route::get('/remove-image/{id}', [App\Http\Controllers\Admin\ProductController::class, 'removeImage']);
    });

    Route::group(['prefix' => 'customers'], function () {
        Route::get('/', [App\Http\Controllers\Admin\CustomerController::class, 'index']);
        Route::get('/detail/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'detail']);
    }); 
    
    Route::group(['prefix' => 'orders'], function () {
        Route::get('/', [App\Http\Controllers\Admin\OrderController::class, 'index']);
        Route::get('/detail/{id}', [App\Http\Controllers\Admin\OrderController::class, 'detail']);
        Route::get('/export', [App\Http\Controllers\Admin\OrderController::class, 'export']);
        Route::post('/import', [App\Http\Controllers\Admin\OrderController::class, 'import']);
    });
});