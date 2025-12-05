<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('quote_items', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('quote_id');

        $table->text('description')->nullable();
        $table->decimal('quantity', 10, 2)->default(1);
        $table->string('unit')->nullable();
        $table->decimal('price', 10, 2)->default(0);
        $table->decimal('discount', 10, 2)->default(0);
        $table->string('tax_rate')->nullable();

        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('quote_items');
}

};
