<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->nullable()->after('role');

            // optional foreign key if you want:
            // $table->foreign('tenant_id')
            //       ->references('id')->on('tenants')
            //       ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // if you added the foreign key, drop it first:
            // $table->dropForeign(['tenant_id']);

            $table->dropColumn('tenant_id');
        });
    }
};
