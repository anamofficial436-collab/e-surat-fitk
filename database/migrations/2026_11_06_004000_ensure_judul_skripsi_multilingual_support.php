<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengajuan_surat', function (Blueprint $table) {
            if (!Schema::hasColumn('pengajuan_surat', 'judul_skripsi')) {
                $table->text('judul_skripsi')
                    ->collation('utf8mb4_unicode_ci')
                    ->nullable()
                    ->after('judul_kegiatan');
            }
        });

        // Pastikan kedua kolom menggunakan utf8mb4_unicode_ci untuk teks multi-bahasa (ID, EN, Arab)
        try {
            DB::statement("ALTER TABLE pengajuan_surat MODIFY judul_kegiatan TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL");
            DB::statement("ALTER TABLE pengajuan_surat MODIFY judul_skripsi TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL");
            // Sinkronkan data yang sudah ada
            DB::statement("UPDATE pengajuan_surat SET judul_skripsi = judul_kegiatan WHERE judul_skripsi IS NULL AND judul_kegiatan IS NOT NULL");
        } catch (\Throwable $e) {
            // Abaikan jika database SQLite dalam unit testing
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan_surat', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuan_surat', 'judul_skripsi')) {
                $table->dropColumn('judul_skripsi');
            }
        });
    }
};

