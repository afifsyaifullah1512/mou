<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah ENUM status di tabel mous agar include 'expired'
        DB::statement("ALTER TABLE mous MODIFY COLUMN status ENUM('active','inactive','expired') NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        // Kembalikan MOU expired → inactive sebelum drop enum
        DB::statement("UPDATE mous SET status = 'inactive' WHERE status = 'expired'");
        DB::statement("ALTER TABLE mous MODIFY COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active'");
    }
};
