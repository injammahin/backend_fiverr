<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('quote_settings', function (Blueprint $table) {

            if (!Schema::hasColumn('quote_settings', 'template')) {
                $table->string('template')->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'language')) {
                $table->string('language')->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'decimals_quantity')) {
                $table->integer('decimals_quantity')->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'decimals_price')) {
                $table->integer('decimals_price')->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'show_tax')) {
                $table->boolean('show_tax')->default(false);
            }
            if (!Schema::hasColumn('quote_settings', 'contact_partner')) {
                $table->string('contact_partner')->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'seller')) {
                $table->string('seller')->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'bank_account')) {
                $table->string('bank_account')->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'currency')) {
                $table->string('currency', 10)->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'taxable')) {
                $table->string('taxable')->nullable();
            }
            if (!Schema::hasColumn('quote_settings', 'price_type')) {
                $table->string('price_type')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('quote_settings', function (Blueprint $table) {
            $table->dropColumn([
                'template',
                'language',
                'decimals_quantity',
                'decimals_price',
                'show_tax',
                'contact_partner',
                'seller',
                'bank_account',
                'currency',
                'taxable',
                'price_type'
            ]);
        });
    }
};
