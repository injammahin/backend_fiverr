<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Registration fields
            $table->string('company');
            $table->string('username')->unique(); // FIXED - removed "after"
            $table->string('legal_form')->nullable();
            $table->string('country')->nullable();
            $table->string('currency')->nullable();
            $table->string('vat_status')->nullable();

            // Default Laravel fields
            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
