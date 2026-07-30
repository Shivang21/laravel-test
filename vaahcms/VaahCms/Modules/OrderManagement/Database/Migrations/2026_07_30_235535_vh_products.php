<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class VhProducts extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (!Schema::hasTable('vh_products')) {

            Schema::create('vh_products', function (Blueprint $table) {

                $table->bigIncrements('id');

                // VaahCMS Common Fields
                $table->uuid('uuid')->nullable()->index();

                // Product Fields
                $table->string('name');
                $table->string('slug')->nullable()->index();
                $table->string('sku')->unique()->index();

                $table->decimal('price', 10, 2)->default(0);
                $table->integer('stock')->default(0);

                $table->boolean('is_active')->default(true)->index();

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
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('vh_products');
    }
}