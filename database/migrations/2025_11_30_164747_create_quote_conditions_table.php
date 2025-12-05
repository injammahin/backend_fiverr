<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('quote_conditions', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('quote_id');

        $table->string('payment_type')->default('Invoice');
        $table->date('payable_by')->nullable();
        $table->string('service_period')->nullable();
        $table->longText('additional_text')->nullable();

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('quote_conditions');
}

};
