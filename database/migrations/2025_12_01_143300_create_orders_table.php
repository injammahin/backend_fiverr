<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('contract_id');
        $table->unsignedBigInteger('user_id');
        $table->foreignId('tenant_id')->after('id')->constrained();
        $table->string('title')->nullable();
        $table->date('date');
        $table->string('currency')->default('CHF');
        $table->string('status')->default('draft');
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
