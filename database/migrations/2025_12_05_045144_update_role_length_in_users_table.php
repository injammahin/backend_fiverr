<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');           // remove old small column
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->nullable()->after('password'); // re-add bigger column
        });
    }

    public function down() {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 10)->nullable(); // original length
        });
    }
};
