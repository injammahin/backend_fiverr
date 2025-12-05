<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
    Schema::create('order_settings', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('order_id');
        $table->string('template')->nullable();
        $table->string('language')->nullable();
        $table->integer('decimals_quantity')->nullable();
        $table->integer('decimals_price')->nullable();
        $table->boolean('show_tax')->default(false);
        $table->string('contact_partner')->nullable();
        $table->string('seller')->nullable();
        $table->string('bank_account')->nullable();
        $table->string('currency')->nullable();
        $table->string('taxable')->nullable();
        $table->string('price_type')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_settings');
    }
};
