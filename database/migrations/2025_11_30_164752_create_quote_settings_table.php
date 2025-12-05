<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('quote_settings', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('quote_id');

        $table->string('template')->default('Default template');
        $table->string('language')->default('English');
        $table->integer('quantity_decimals')->default(2);
        $table->integer('price_decimals')->default(2);
        $table->boolean('show_tax')->default(false);

        $table->string('contact_partner')->nullable();
        $table->string('seller')->nullable();
        $table->string('bank_account')->nullable();
        $table->string('currency')->default('CHF');

        $table->string('tax_type')->default('Incl. tax');
        $table->string('price_type')->default('Net');

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('quote_settings');
}

};
