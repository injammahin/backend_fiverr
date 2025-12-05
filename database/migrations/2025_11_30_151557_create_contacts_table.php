<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            // BASIC DATA
            $table->foreignId('tenant_id')->after('id')->constrained();
            $table->string('contact_no')->nullable();
            $table->enum('type', ['private', 'business'])->default('private');

            // PRIVATE FIELDS
            $table->string('opening_formula')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();

            // BUSINESS FIELDS
            $table->string('business_name')->nullable();
            $table->string('business_addition')->nullable();

            // ADDRESS
            $table->string('street')->nullable();
            $table->string('house_no')->nullable();
            $table->string('address_addition')->nullable();
            $table->string('postcode')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();

            // ADDITIONAL INFORMATION
            $table->string('partner')->nullable();
            $table->string('owner')->nullable();
            $table->string('correspondence_type')->nullable();
            $table->string('language')->nullable();
            $table->text('remarks')->nullable();
            $table->string('category')->nullable();
            $table->string('sector')->nullable();

            // MORE CONTACT INFORMATION
            $table->string('employees')->nullable();
            $table->string('commercial_reg')->nullable();
            $table->string('vat_no')->nullable();
            $table->string('vat_ident')->nullable();
            $table->string('greeting')->nullable();
            $table->date('birth_date')->nullable();

            // COMMUNICATION
            $table->string('email')->nullable();
            $table->string('email2')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone2')->nullable();
            $table->string('mobile')->nullable();
            $table->string('fax')->nullable();
            $table->string('website')->nullable();
            $table->string('skype')->nullable();

            $table->unsignedBigInteger('user_id'); // owner of the contact

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
