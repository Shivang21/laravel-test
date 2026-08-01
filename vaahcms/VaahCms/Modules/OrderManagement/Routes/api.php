<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
*/

Route::group(
    [
        'prefix'     => 'ordermanagement',
    ],
    function () {
        //------------------------------------------------
        // Customers
        Route::get('customers/assets', 'Backend\\customersController@getAssets');
        Route::get('customers/list', 'Backend\\customersController@getList');
        Route::post('customers/list', 'Backend\\customersController@updateList');
        Route::post('customers/action/{type}', 'Backend\\customersController@listAction');
        Route::post('customers/delete', 'Backend\\customersController@deleteList');
        Route::post('customers/fill', 'Backend\\customersController@fillItem');
        Route::post('customers', 'Backend\\customersController@createItem');
        Route::get('customers/{id}', 'Backend\\customersController@getItem');
        Route::put('customers/{id}', 'Backend\\customersController@updateItem');
        Route::delete('customers/{id}', 'Backend\\customersController@deleteItem');

        //------------------------------------------------
        // Products
        Route::get('products/assets', 'Backend\\productsController@getAssets');
        Route::get('products/list', 'Backend\\productsController@getList');
        Route::post('products/list', 'Backend\\productsController@updateList');
        Route::post('products/action/{type}', 'Backend\\productsController@listAction');
        Route::post('products/delete', 'Backend\\productsController@deleteList');
        Route::post('products/fill', 'Backend\\productsController@fillItem');
        Route::post('products', 'Backend\\productsController@createItem');
        Route::get('products/{id}', 'Backend\\productsController@getItem');
        Route::put('products/{id}', 'Backend\\productsController@updateItem');
        Route::delete('products/{id}', 'Backend\\productsController@deleteItem');

        //------------------------------------------------
        // Orders
        Route::get('orders/assets', 'Backend\\ordersController@getAssets');
        Route::get('orders/list', 'Backend\\ordersController@getList');
        Route::post('orders/list', 'Backend\\ordersController@updateList');
        Route::post('orders/action/{type}', 'Backend\\ordersController@listAction');
        Route::post('orders/delete', 'Backend\\ordersController@deleteList');
        Route::post('orders/fill', 'Backend\\ordersController@fillItem');
        Route::post('orders', 'Backend\\ordersController@createItem');
        Route::get('orders/{id}', 'Backend\\ordersController@getItem');
        Route::put('orders/{id}', 'Backend\\ordersController@updateItem');
        Route::delete('orders/{id}', 'Backend\\ordersController@deleteItem');
        Route::post('orders/{id}/action/{type}', 'Backend\\ordersController@itemAction');
        // Reports
        Route::get('orders/report/top-selling-products', 'Backend\\ordersController@getTopSellingProductsReport');
        Route::get('orders/report/low-stock-products', 'Backend\\ordersController@getLowStockProductsReport');
        //------------------------------------------------
    });