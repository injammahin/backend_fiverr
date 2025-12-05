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
    Schema::create('quotes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('contract_id');
        $table->foreignId('tenant_id')->after('id')->constrained();
        $table->string('title');
        $table->date('date');
        $table->string('currency')->default('CHF');
        $table->unsignedBigInteger('user_id');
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
        Schema::dropIfExists('quotes');
    }
};
