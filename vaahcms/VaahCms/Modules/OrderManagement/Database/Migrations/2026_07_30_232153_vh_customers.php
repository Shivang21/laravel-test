<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class VhCustomers extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (!Schema::hasTable('vh_customers')) {

            Schema::create('vh_customers', function (Blueprint $table) {

                $table->bigIncrements('id');

                // VaahCMS Common Fields
                $table->uuid('uuid')->nullable()->index();

                // Customer Fields
                $table->string('name');
                $table->string('email')->unique()->index();
                $table->string('phone');
                $table->string('slug')->nullable()->index();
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
        Schema::dropIfExists('vh_customers');
    }
}