<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('surat_diterbitkan')) {
            Schema::table('surat_diterbitkan', function (Blueprint $table) {
                if (!Schema::hasColumn('surat_diterbitkan', 'pengajuan_id')) {
                    $table->unsignedBigInteger('pengajuan_id')->nullable()->after('pengajuan_surat_id');
                }
                if (!Schema::hasColumn('surat_diterbitkan', 'pejabat_id')) {
                    $table->unsignedBigInteger('pejabat_id')->nullable()->after('penandatangan_id');
                }
                if (!Schema::hasColumn('surat_diterbitkan', 'qr_kode')) {
                    $table->string('qr_kode', 100)->nullable()->after('qr_code_hash');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('surat_diterbitkan')) {
            Schema::table('surat_diterbitkan', function (Blueprint $table) {
                $table->dropColumn(['pengajuan_id', 'pejabat_id', 'qr_kode']);
            });
        }
    }
};
