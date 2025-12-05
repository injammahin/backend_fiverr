<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('quote_addresses', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('quote_id');

        $table->text('invoice_address')->nullable();
        $table->text('delivery_address')->nullable();
        $table->boolean('use_invoice_as_delivery')->default(true);

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('quote_addresses');
}

};
