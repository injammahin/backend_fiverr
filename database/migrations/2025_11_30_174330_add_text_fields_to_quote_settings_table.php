<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('reference')->nullable();
            $table->longText('header')->nullable();
            $table->longText('footer')->nullable();
        });
    }

    public function down()
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->dropColumn(['title', 'reference', 'header', 'footer']);
        });
    }
};
