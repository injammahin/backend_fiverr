<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('address')->nullable();
            $table->string('country')->nullable();
            $table->string('currency')->default('CHF');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('tenants');
    }
};
