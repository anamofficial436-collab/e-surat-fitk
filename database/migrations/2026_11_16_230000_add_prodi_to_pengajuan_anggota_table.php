<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengajuan_anggota')) {
            Schema::table('pengajuan_anggota', function (Blueprint $table) {
                if (!Schema::hasColumn('pengajuan_anggota', 'prodi')) {
                    $table->string('prodi', 100)->nullable()->after('nim');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengajuan_anggota')) {
            Schema::table('pengajuan_anggota', function (Blueprint $table) {
                if (Schema::hasColumn('pengajuan_anggota', 'prodi')) {
                    $table->dropColumn('prodi');
                }
            });
        }
    }
};
