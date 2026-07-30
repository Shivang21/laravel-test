<?php
use VaahCms\Modules\OrderManagement\Http\Controllers\Backend\productsController;
/*
 * API url will be: <base-url>/public/api/ordermanagement/products
 */
Route::group(
    [
        'prefix' => 'ordermanagement/products',
        'namespace' => 'Backend',
    ],
function () {

    /**
     * Get Assets
     */
    Route::get('/assets', [productsController::class, 'getAssets'])
        ->name('vh.backend.ordermanagement.api.products.assets');
    /**
     * Get List
     */
    Route::get('/', [productsController::class, 'getList'])
        ->name('vh.backend.ordermanagement.api.products.list');
    /**
     * Update List
     */
    Route::match(['put', 'patch'], '/', [productsController::class, 'updateList'])
        ->name('vh.backend.ordermanagement.api.products.list.update');
    /**
     * Delete List
     */
    Route::delete('/', [productsController::class, 'deleteList'])
        ->name('vh.backend.ordermanagement.api.products.list.delete');


    /**
     * Create Item
     */
    Route::post('/', [productsController::class, 'createItem'])
        ->name('vh.backend.ordermanagement.api.products.create');
    /**
     * Get Item
     */
    Route::get('/{id}', [productsController::class, 'getItem'])
        ->name('vh.backend.ordermanagement.api.products.read');
    /**
     * Update Item
     */
    Route::match(['put', 'patch'], '/{id}', [productsController::class, 'updateItem'])
        ->name('vh.backend.ordermanagement.api.products.update');
    /**
     * Delete Item
     */
    Route::delete('/{id}', [productsController::class, 'deleteItem'])
        ->name('vh.backend.ordermanagement.api.products.delete');

    /**
     * List Actions
     */
    Route::any('/action/{action}', [productsController::class, 'listAction'])
        ->name('vh.backend.ordermanagement.api.products.list.action');

    /**
     * Item actions
     */
    Route::any('/{id}/action/{action}', [productsController::class, 'itemAction'])
        ->name('vh.backend.ordermanagement.api.products.item.action');



});
