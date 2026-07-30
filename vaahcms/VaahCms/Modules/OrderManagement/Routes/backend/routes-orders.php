<?php

use VaahCms\Modules\OrderManagement\Http\Controllers\Backend\ordersController;

Route::group(
    [
        'prefix' => 'backend/ordermanagement/orders',
        
        'middleware' => ['web', 'has.backend.access'],
        
],
function () {
    /**
     * Get Assets
     */
    Route::get('/assets', [ordersController::class, 'getAssets'])
        ->name('vh.backend.ordermanagement.orders.assets');
    /**
     * Get List
     */
    Route::get('/', [ordersController::class, 'getList'])
        ->name('vh.backend.ordermanagement.orders.list');
    /**
     * Update List
     */
    Route::match(['put', 'patch'], '/', [ordersController::class, 'updateList'])
        ->name('vh.backend.ordermanagement.orders.list.update');
    /**
     * Delete List
     */
    Route::delete('/', [ordersController::class, 'deleteList'])
        ->name('vh.backend.ordermanagement.orders.list.delete');


    /**
     * Fill Form Inputs
     */
    Route::any('/fill', [ordersController::class, 'fillItem'])
        ->name('vh.backend.ordermanagement.orders.fill');

    /**
     * Create Item
     */
    Route::post('/', [ordersController::class, 'createItem'])
        ->name('vh.backend.ordermanagement.orders.create');
    /**
     * Get Item
     */
    Route::get('/{id}', [ordersController::class, 'getItem'])
        ->name('vh.backend.ordermanagement.orders.read');
    /**
     * Update Item
     */
    Route::match(['put', 'patch'], '/{id}', [ordersController::class, 'updateItem'])
        ->name('vh.backend.ordermanagement.orders.update');
    /**
     * Delete Item
     */
    Route::delete('/{id}', [ordersController::class, 'deleteItem'])
        ->name('vh.backend.ordermanagement.orders.delete');

    /**
     * List Actions
     */
    Route::any('/action/{action}', [ordersController::class, 'listAction'])
        ->name('vh.backend.ordermanagement.orders.list.actions');

    /**
     * Item actions
     */
    Route::any('/{id}/action/{action}', [ordersController::class, 'itemAction'])
        ->name('vh.backend.ordermanagement.orders.item.action');

    //---------------------------------------------------------

});
