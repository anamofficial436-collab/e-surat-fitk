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
        Schema::table('jenis_surat', function (Blueprint $table) {
            if (!Schema::hasColumn('jenis_surat', 'kop_nama')) {
                $table->text('kop_nama')->nullable()->after('nama');
            }
            if (!Schema::hasColumn('jenis_surat', 'kop_alamat')) {
                $table->text('kop_alamat')->nullable()->after('kop_nama');
            }
            if (!Schema::hasColumn('jenis_surat', 'konsiderans_menimbang')) {
                $table->text('konsiderans_menimbang')->nullable()->after('template_isi');
            }
            if (!Schema::hasColumn('jenis_surat', 'konsiderans_mengingat')) {
                $table->text('konsiderans_mengingat')->nullable()->after('konsiderans_menimbang');
            }
            if (!Schema::hasColumn('jenis_surat', 'diktum_keputusan')) {
                $table->text('diktum_keputusan')->nullable()->after('konsiderans_mengingat');
            }
            if (!Schema::hasColumn('jenis_surat', 'tembusan')) {
                $table->text('tembusan')->nullable()->after('diktum_keputusan');
            }
        });

        // Set default kop awal dari config surat
        $defaultKopNama = "KEMENTERIAN AGAMA REPUBLIK INDONESIA\nUNIVERSITAS ISLAM NEGERI\nSIBER SYEKH NURJATI CIREBON\nFAKULTAS ILMU TARBIYAH DAN KEGURUAN";
        $defaultKopAlamat = "Alamat: Jl. Perjuangan By Pass Sunyaragi Telp. (0231) 481264 Faks. (0231) 489926 Cirebon 45132\nWebsite: web.syekhnurjati.ac.id/fitk   E-mail: fitk@syekhnurjati.ac.id";

        $defaultMengingat = "1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;\n2. Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;\n3. Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;\n4. Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;\n5. Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor 53 Tahun 2023 Tentang Penjaminan Mutu Pendidikan Tinggi;\n6. Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja Universitas Islam Negeri Siber Syekh Nurjati Cirebon;\n7. Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta Universitas Islam Negeri Siber Syekh Nurjati Cirebon;";

        $tembusanSK = "1. Rektor UIN Siber Syekh Nurjati Cirebon;\n2. Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;\n3. Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;\n4. Wakil Dekan Bidang Akademik Fakultas llmu Tarbiyah dan Keguruan:\n5. Ketua Jurusan {program_studi} Fakultas llmu Tarbiyah dan Keguruan.\n6. Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;";

        $tembusanMutasi = "1. Wakil Rektor I Bid. Akademik UIN Siber Syekh Nurjati Cirebon;\n2. Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;";

        // Update semua jenis_surat dengan kop default jika kosong
        DB::table('jenis_surat')->whereNull('kop_nama')->orWhere('kop_nama', '')->update([
            'kop_nama' => $defaultKopNama,
            'kop_alamat' => $defaultKopAlamat,
        ]);

        // Cuti
        DB::table('jenis_surat')->where('kode_jenis', 'SKCUTIKULI')->orWhere('nama', 'like', '%Cuti Kuliah%')->update([
            'layout_surat' => 'SK_CUTI',
            'konsiderans_mengingat' => $defaultMengingat,
            'tembusan' => $tembusanSK,
        ]);

        // Aktif
        DB::table('jenis_surat')->where('kode_jenis', 'SKAKTIFSET')->orWhere('nama', 'like', '%Aktif Setelah Cuti%')->update([
            'layout_surat' => 'SK_AKTIF',
            'konsiderans_mengingat' => $defaultMengingat,
            'tembusan' => $tembusanSK,
        ]);

        // Mutasi
        DB::table('jenis_surat')->where('kode_jenis', 'SURATPENGA')->orWhere('nama', 'like', '%Mutasi%')->update([
            'layout_surat' => 'SK_MUTASI',
            'tembusan' => $tembusanMutasi,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_surat', function (Blueprint $table) {
            $table->dropColumn([
                'kop_nama',
                'kop_alamat',
                'konsiderans_menimbang',
                'konsiderans_mengingat',
                'diktum_keputusan',
                'tembusan',
            ]);
        });
    }
};
