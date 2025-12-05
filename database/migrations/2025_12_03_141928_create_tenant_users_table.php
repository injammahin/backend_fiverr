<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tenant_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained();
            $table->foreignId('user_id')->constrained('users');
            $table->enum('role', ['boss', 'accountant', 'assistant']);
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('tenant_users');
    }
};
