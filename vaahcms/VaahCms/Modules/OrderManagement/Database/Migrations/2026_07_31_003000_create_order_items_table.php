<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (!Schema::hasTable('vh_order_items')) {
            Schema::create('vh_order_items', function (Blueprint $table) {
                $table->bigIncrements('id');

                // VaahCMS Common Fields
                $table->uuid('uuid')->nullable()->index();

                // Order Item Fields
                $table->unsignedBigInteger('order_id')->index();
                $table->unsignedBigInteger('product_id')->index();
                $table->integer('quantity');
                $table->decimal('unit_price', 10, 2);
                $table->decimal('total_price', 12, 2);

                // Common VaahCMS Fields
                $table->text('meta')->nullable();

                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->unsignedBigInteger('updated_by')->nullable()->index();
                $table->unsignedBigInteger('deleted_by')->nullable()->index();

                $table->timestamps();
                $table->softDeletes();

                $table->index([
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]);

                // Foreign Keys
                $table->foreign('order_id')->references('id')->on('vh_orders')->onDelete('cascade');
                $table->foreign('product_id')->references('id')->on('vh_products')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('vh_order_items');
    }
}
