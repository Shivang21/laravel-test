<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class VhOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        if (!Schema::hasTable('vh_orders')) {
            Schema::create('vh_orders', function (Blueprint $table) {
                $table->bigIncrements('id')->unsigned();
                $table->uuid('uuid')->nullable()->index();

                // Order Fields
                $table->unsignedBigInteger('customer_id')->index();
                $table->string('order_number')->unique()->index();
                $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending')->index();
                $table->decimal('total', 12, 2)->default(0);

                //----common fields
                $table->text('meta')->nullable();
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->unsignedBigInteger('updated_by')->nullable()->index();
                $table->unsignedBigInteger('deleted_by')->nullable()->index();
                $table->timestamps();
                $table->softDeletes();
                $table->index(['created_at', 'updated_at', 'deleted_at']);
                //----/common fields

                // Foreign Keys
                $table->foreign('customer_id')->references('id')->on('vh_customers')->onDelete('cascade');

            });
        }

    }

    /**
    * Reverse the migrations.
    *
    * @return void
    */
    public function down()
    {
        Schema::dropIfExists('vh_orders');
    }
}
