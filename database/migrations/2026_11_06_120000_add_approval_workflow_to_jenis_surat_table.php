<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jenis_surat', function (Blueprint $table) {
            if (!Schema::hasColumn('jenis_surat', 'butuh_persetujuan')) {
                $table->boolean('butuh_persetujuan')->default(false)->after('layout_surat');
            }
            if (!Schema::hasColumn('jenis_surat', 'alur_persetujuan')) {
                $table->text('alur_persetujuan')->nullable()->after('butuh_persetujuan');
            }
            if (!Schema::hasColumn('jenis_surat', 'approval_dosen_pa')) {
                $table->boolean('approval_dosen_pa')->default(true)->after('alur_persetujuan');
            }
            if (!Schema::hasColumn('jenis_surat', 'approval_kajur')) {
                $table->boolean('approval_kajur')->default(true)->after('approval_dosen_pa');
            }
            if (!Schema::hasColumn('jenis_surat', 'approval_dekan')) {
                $table->boolean('approval_dekan')->default(true)->after('approval_kajur');
            }
            if (!Schema::hasColumn('jenis_surat', 'keterangan_persetujuan')) {
                $table->text('keterangan_persetujuan')->nullable()->after('approval_dekan');
            }
        });

        // Set default untuk SK Cuti, SK Aktif, dan Surat Pengantar Mutasi
        $defaultFlow = json_encode(['dosen_pa', 'kajur', 'dekan']);

        DB::table('jenis_surat')
            ->whereIn('kode_jenis', ['SKCUTIKULI', 'SKAKTIFSET', 'SURATPENGA'])
            ->orWhere('nama', 'like', '%Cuti%')
            ->orWhere('nama', 'like', '%Aktif%')
            ->orWhere('nama', 'like', '%Mutasi%')
            ->update([
                'butuh_persetujuan'     => true,
                'alur_persetujuan'      => $defaultFlow,
                'approval_dosen_pa'     => true,
                'approval_kajur'        => true,
                'approval_dekan'        => true,
                'keterangan_persetujuan'=> 'Wajib verifikasi Dosen PA, Ketua Jurusan (Kajur API Stub), dan Dekan Fakultas sebelum SK resmi diterbitkan.',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_surat', function (Blueprint $table) {
            $table->dropColumnIfExists([
                'butuh_persetujuan',
                'alur_persetujuan',
                'approval_dosen_pa',
                'approval_kajur',
                'approval_dekan',
                'keterangan_persetujuan',
            ]);
        });
    }
};

