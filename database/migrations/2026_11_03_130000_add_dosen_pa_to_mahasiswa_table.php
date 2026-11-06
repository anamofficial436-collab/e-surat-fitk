<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom data Dosen Pembimbing Akademik (PA) ke tabel mahasiswa.
     * Sumber data: endpoint API profil (/api/v2/profil) atau input admin.
     */
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            if (!Schema::hasColumn('mahasiswa', 'nama_dosen_pa')) {
                $table->string('nama_dosen_pa')->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('mahasiswa', 'nip_dosen_pa')) {
                $table->string('nip_dosen_pa')->nullable()->after('nama_dosen_pa');
            }
            // Tambahan field biodata yang mungkin perlu disimpan dari API
            if (!Schema::hasColumn('mahasiswa', 'tempat_lahir')) {
                $table->string('tempat_lahir')->nullable()->after('tahun_masuk');
            }
            if (!Schema::hasColumn('mahasiswa', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            }
            if (!Schema::hasColumn('mahasiswa', 'avatar')) {
                $table->string('avatar')->nullable()->after('nip_dosen_pa');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropColumnIfExists('nama_dosen_pa');
            $table->dropColumnIfExists('nip_dosen_pa');
            $table->dropColumnIfExists('tempat_lahir');
            $table->dropColumnIfExists('tanggal_lahir');
            $table->dropColumnIfExists('avatar');
        });
    }
};

