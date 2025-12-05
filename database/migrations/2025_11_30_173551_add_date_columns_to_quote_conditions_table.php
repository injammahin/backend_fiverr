<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('quote_conditions', function (Blueprint $table) {
            // Add new column
            $table->string('date')->nullable()->after('payment_type');

            // Remove old columns safely
            if (Schema::hasColumn('quote_conditions', 'payable_by')) {
                $table->dropColumn('payable_by');
            }

            if (Schema::hasColumn('quote_conditions', 'service_period')) {
                $table->dropColumn('service_period');
            }
        });

        // Add new definitions after dropping
        Schema::table('quote_conditions', function (Blueprint $table) {
            $table->string('payable_by')->nullable();
            $table->string('service_period')->nullable();
        });
    }

    public function down()
    {
        Schema::table('quote_conditions', function (Blueprint $table) {
            $table->dropColumn(['date', 'payable_by', 'service_period']);
        });
    }
};

