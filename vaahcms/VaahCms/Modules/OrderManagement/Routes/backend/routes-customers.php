<?php

use VaahCms\Modules\OrderManagement\Http\Controllers\Backend\customersController;

Route::group(
    [
        'prefix' => 'backend/ordermanagement/customers',
        
        'middleware' => ['web', 'has.backend.access'],
        
],
function () {
    /**
     * Get Assets
     */
    Route::get('/assets', [customersController::class, 'getAssets'])
        ->name('vh.backend.ordermanagement.customers.assets');
    /**
     * Get List
     */
    Route::get('/', [customersController::class, 'getList'])
        ->name('vh.backend.ordermanagement.customers.list');
    /**
     * Update List
     */
    Route::match(['put', 'patch'], '/', [customersController::class, 'updateList'])
        ->name('vh.backend.ordermanagement.customers.list.update');
    /**
     * Delete List
     */
    Route::delete('/', [customersController::class, 'deleteList'])
        ->name('vh.backend.ordermanagement.customers.list.delete');


    /**
     * Fill Form Inputs
     */
    Route::any('/fill', [customersController::class, 'fillItem'])
        ->name('vh.backend.ordermanagement.customers.fill');

    /**
     * Create Item
     */
    Route::post('/', [customersController::class, 'createItem'])
        ->name('vh.backend.ordermanagement.customers.create');
    /**
     * Get Item
     */
    Route::get('/{id}', [customersController::class, 'getItem'])
        ->name('vh.backend.ordermanagement.customers.read');
    /**
     * Update Item
     */
    Route::match(['put', 'patch'], '/{id}', [customersController::class, 'updateItem'])
        ->name('vh.backend.ordermanagement.customers.update');
    /**
     * Delete Item
     */
    Route::delete('/{id}', [customersController::class, 'deleteItem'])
        ->name('vh.backend.ordermanagement.customers.delete');

    /**
     * List Actions
     */
    Route::any('/action/{action}', [customersController::class, 'listAction'])
        ->name('vh.backend.ordermanagement.customers.list.actions');

    /**
     * Item actions
     */
    Route::any('/{id}/action/{action}', [customersController::class, 'itemAction'])
        ->name('vh.backend.ordermanagement.customers.item.action');

    //---------------------------------------------------------

});
