<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah enum dengan raw SQL (karena Laravel tidak bisa ubah enum langsung via Blueprint)
        $driver = Schema::getConnection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE ekyc_registrations MODIFY COLUMN status ENUM('draft', 'submitted', 'accepted','rejected') DEFAULT 'draft'");
        } else {
            // SQLite (dan beberapa driver lain) tidak mendukung MODIFY COLUMN.
            // Untuk development lokal yang memakai SQLite, lewati perubahan ini supaya migrasi tidak gagal.
        }
    }

    public function down(): void
    {
        // Rollback ke enum semula
        $driver = Schema::getConnection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE ekyc_registrations MODIFY COLUMN status ENUM('draft', 'submitted') DEFAULT 'draft'");
        } else {
            // Tidak ada aksi untuk SQLite.
        }
    }
};
