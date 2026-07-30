<?php

use VaahCms\Modules\OrderManagement\Http\Controllers\Backend\productsController;

Route::group(
    [
        'prefix' => 'backend/ordermanagement/products',
        
        'middleware' => ['web', 'has.backend.access'],
        
],
function () {
    /**
     * Get Assets
     */
    Route::get('/assets', [productsController::class, 'getAssets'])
        ->name('vh.backend.ordermanagement.products.assets');
    /**
     * Get List
     */
    Route::get('/', [productsController::class, 'getList'])
        ->name('vh.backend.ordermanagement.products.list');
    /**
     * Update List
     */
    Route::match(['put', 'patch'], '/', [productsController::class, 'updateList'])
        ->name('vh.backend.ordermanagement.products.list.update');
    /**
     * Delete List
     */
    Route::delete('/', [productsController::class, 'deleteList'])
        ->name('vh.backend.ordermanagement.products.list.delete');


    /**
     * Fill Form Inputs
     */
    Route::any('/fill', [productsController::class, 'fillItem'])
        ->name('vh.backend.ordermanagement.products.fill');

    /**
     * Create Item
     */
    Route::post('/', [productsController::class, 'createItem'])
        ->name('vh.backend.ordermanagement.products.create');
    /**
     * Get Item
     */
    Route::get('/{id}', [productsController::class, 'getItem'])
        ->name('vh.backend.ordermanagement.products.read');
    /**
     * Update Item
     */
    Route::match(['put', 'patch'], '/{id}', [productsController::class, 'updateItem'])
        ->name('vh.backend.ordermanagement.products.update');
    /**
     * Delete Item
     */
    Route::delete('/{id}', [productsController::class, 'deleteItem'])
        ->name('vh.backend.ordermanagement.products.delete');

    /**
     * List Actions
     */
    Route::any('/action/{action}', [productsController::class, 'listAction'])
        ->name('vh.backend.ordermanagement.products.list.actions');

    /**
     * Item actions
     */
    Route::any('/{id}/action/{action}', [productsController::class, 'itemAction'])
        ->name('vh.backend.ordermanagement.products.item.action');

    //---------------------------------------------------------

});
