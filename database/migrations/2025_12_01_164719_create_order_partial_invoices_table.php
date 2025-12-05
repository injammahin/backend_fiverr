<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('order_partial_invoices', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('order_id');

            // mode = percentage OR absolute
            $table->enum('mode', ['percentage', 'absolute'])->default('percentage');

            // percentage fields
            $table->string('numerator')->nullable();
            $table->string('denominator')->nullable();

            // absolute field
            $table->decimal('value', 15, 4)->nullable();

            $table->timestamps();

            $table->foreign('order_id')
                  ->references('id')->on('orders')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_partial_invoices');
    }
};
