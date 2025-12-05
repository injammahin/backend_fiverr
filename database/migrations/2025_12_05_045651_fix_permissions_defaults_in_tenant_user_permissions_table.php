<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // FIX: Set NULL values to default before altering
        DB::statement("UPDATE tenant_user_permissions SET can_upload_receipts = 0 WHERE can_upload_receipts IS NULL;");
        DB::statement("UPDATE tenant_user_permissions SET can_approve_bookings = 0 WHERE can_approve_bookings IS NULL;");

        // FIX: Convert both fields to NOT NULL DEFAULT 0 (NO DBAL NEEDED)
        DB::statement("ALTER TABLE tenant_user_permissions MODIFY can_upload_receipts TINYINT(1) NOT NULL DEFAULT 0;");
        DB::statement("ALTER TABLE tenant_user_permissions MODIFY can_approve_bookings TINYINT(1) NOT NULL DEFAULT 0;");
    }

    public function down()
    {
        // Rollback (still without DBAL)
        DB::statement("ALTER TABLE tenant_user_permissions MODIFY can_upload_receipts TINYINT(1) NULL;");
        DB::statement("ALTER TABLE tenant_user_permissions MODIFY can_approve_bookings TINYINT(1) NULL;");
    }
};
