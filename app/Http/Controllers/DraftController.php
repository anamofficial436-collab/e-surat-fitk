<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use Illuminate\Http\Request;

/**
 * DraftController — Rute PUBLIK unduh draf template lembar persetujuan.
 * Tanpa login, dengan throttle (5 permintaan/menit per IP).
 * Draf adalah view Blade cetak HTML (user tekan Ctrl+P → Save as PDF di browser).
 *
 * Jenis yang didukung: cuti | mutasi | aktif
 */
class DraftController extends Controller
{
    protected array $jenisMap = [
        'cuti'         => 'cetak.lembar-persetujuan-cuti',
        'mutasi'       => 'cetak.lembar-persetujuan-mutasi',
        'aktif'        => 'cetak.lembar-persetujuan-aktif',
        'aktif-kuliah' => 'cetak.lembar-persetujuan-aktif',
    ];

    /**
     * Tampilkan draf lembar persetujuan tanpa data mahasiswa (kosong).
     * Rute: GET /draf/{jenis}  (throttle:5,1 per menit per IP)
     */
    public function show(string $jenis)
    {
        if (! array_key_exists($jenis, $this->jenisMap)) {
            abort(404, 'Jenis draf lembar persetujuan tidak ditemukan.');
        }

        // Cek validasi periode layanan akademik per jenis surat mandiri
        if ($jenis === 'cuti' && Pengaturan::get('periode_cuti_aktif', '1') === '0') {
            return redirect()->back(fallback: route('landing'))->with('error', 'Layanan Lembar Persetujuan Cuti Kuliah sedang DITUTUP / bukan periode cuti sesuai Kalender Akademik Universitas.');
        }
        if ($jenis === 'aktif' && Pengaturan::get('periode_aktif_kembali', '1') === '0') {
            return redirect()->back(fallback: route('landing'))->with('error', 'Layanan Lembar Persetujuan Aktif Kuliah sedang DITUTUP / bukan periode aktif kuliah sesuai Kalender Akademik Universitas.');
        }
        if ($jenis === 'mutasi' && Pengaturan::get('periode_mutasi', '1') === '0') {
            return redirect()->back(fallback: route('landing'))->with('error', 'Layanan Lembar Persetujuan Mutasi Mahasiswa sedang DITUTUP / bukan periode mutasi sesuai Kalender Akademik Universitas.');
        }

        // Template data
        $mahasiswa = null;
        $pejabatDekan = \App\Services\SuratService::getPejabat('DEKAN');
        $dekan = (object) [
            'nama' => $pejabatDekan['nama'] ?? 'Dr. H. Saifuddin, M.Ag',
            'nip'  => $pejabatDekan['nip']  ?? '197201072003121001',
        ];
        $logo = \App\Services\SuratService::logoUrl();
        $kop = \App\Services\SuratService::getKop();

        $kopNama   = array_filter(array_map('trim', explode("\n", $kop['nama'])));
        $kopAlamat = array_filter(array_map('trim', explode("\n", $kop['alamat'])));
        $alasan    = strip_tags(trim((string)request()->input('alasan', '')));

        // Jika user sudah login, ambil data dosen PA dari profil mahasiswa
        $dosenPa = null;
        $kaprodi = null; // Ketua Jurusan / Kaprodi: jika tidak ada di API, biarkan kosong (null)
        if (auth()->check() && auth()->user()->mahasiswa) {
            $mhs = auth()->user()->mahasiswa;
            $dosenPa = (object) [
                'nama' => $mhs->nama_dosen_pa ?? null,
                'nip'  => $mhs->nip_dosen_pa ?? null,
            ];
            $mahasiswa = $mhs;
        }

        return view($this->jenisMap[$jenis], compact('mahasiswa', 'dekan', 'logo', 'kop', 'kopNama', 'kopAlamat', 'alasan', 'dosenPa', 'kaprodi'));
    }

    public function verifikasiSelesai($id)
    {
        $pengajuan = \App\Models\Pengajuan::findOrFail($id);
        $pengajuan->update(['status' => 'SELESAI']);

        \App\Models\StatusLog::create([
            'pengajuan_id' => $pengajuan->id,
            'status' => 'SELESAI',
            'catatan' => 'Verifikasi lembar persetujuan selesai oleh Staf TU',
            'created_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan lembar persetujuan berhasil diverifikasi dan diselesaikan.');
    }
}
