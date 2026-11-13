<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\Pejabat;
use App\Models\PersyaratanBerkas;
use App\Services\SuratService;
use Illuminate\Http\Request;

class JenisSuratController extends Controller
{
    public function index()
    {
        $jenisSuratList = JenisSurat::withCount(['pengajuan', 'persyaratan'])
            ->orderBy('aktif', 'desc')
            ->orderBy('urutan', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $pejabatList = Pejabat::orderByDesc('aktif')->orderBy('id')->get();

        return view('admin.jenis-surat.index', compact('jenisSuratList', 'pejabatList'));
    }

    public function create()
    {
        return view('admin.jenis-surat.create');
    }

    public function edit($id)
    {
        $jenis = JenisSurat::withCount(['pengajuan', 'persyaratan'])->findOrFail($id);

        // Jamin kotak editor TIDAK BOLEH KOSONG saat dibuka admin
        if (empty($jenis->content_template) || trim($jenis->content_template) === '' || $jenis->content_template === '<p><br></p>') {
            $jenis->content_template = SuratService::getDefaultContentTemplateFor($jenis);
        }

        return view('admin.jenis-surat.edit', compact('jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'kategori'      => ['required', 'in:PERORANGAN,KELOMPOK'],
            'layout_surat'  => ['required', 'string', 'max:50'],
            'penandatangan' => ['required', 'string', 'max:100'],
        ]);

        $fieldRelevan = $request->input('field_relevan', []);
        $fieldRelevanStr = is_array($fieldRelevan) ? implode(',', $fieldRelevan) : '';

        $alurSteps = [];
        if ($request->has('approval_dosen_pa')) $alurSteps[] = 'dosen_pa';
        if ($request->has('approval_kajur'))    $alurSteps[] = 'kajur';
        if ($request->has('approval_dekan'))    $alurSteps[] = 'dekan';

        JenisSurat::create([
            'nama' => trim($request->nama),
            'content_template' => $request->content_template,
            'kop_nama' => $request->kop_nama,
            'kop_alamat' => $request->kop_alamat,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'layout_surat' => $request->layout_surat,
            'penandatangan' => $request->penandatangan,
            'field_relevan' => $fieldRelevanStr,
            'tampilkan_tujuan_surat' => $request->has('tampilkan_tujuan_surat'),
            'label_tujuan' => $request->label_tujuan,
            'tampilkan_keperluan' => $request->has('tampilkan_keperluan'),
            'opsi_keperluan' => $request->opsi_keperluan,
            'format_nomor' => $request->format_nomor ?: ($jenis->format_nomor ?: config('surat.format_nomor_default')),
            'instruksi_berkas' => $request->instruksi_berkas,
            'template_isi' => $request->template_isi,
            'konsiderans_menimbang' => $request->konsiderans_menimbang,
            'konsiderans_mengingat' => $request->konsiderans_mengingat,
            'diktum_keputusan' => $request->diktum_keputusan,
            'tembusan' => $request->tembusan,
            'butuh_persetujuan' => $request->has('butuh_persetujuan'),
            'approval_dosen_pa' => $request->has('approval_dosen_pa'),
            'approval_kajur'    => $request->has('approval_kajur'),
            'approval_dekan'    => $request->has('approval_dekan'),
            'alur_persetujuan'  => json_encode($alurSteps ?: ['dosen_pa', 'kajur', 'dekan']),
            'keterangan_persetujuan' => $request->keterangan_persetujuan,
            'aktif' => true,
        ]);

        return redirect()->route('admin.jenis-surat.index')->with('success', 'Jenis surat baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'kategori'      => ['required', 'in:PERORANGAN,KELOMPOK'],
            'layout_surat'  => ['required', 'string', 'max:50'],
            'penandatangan' => ['required', 'string', 'max:100'],
        ]);

        $jenis = JenisSurat::findOrFail($id);

        $fieldRelevan = $request->input('field_relevan', []);
        $fieldRelevanStr = is_array($fieldRelevan) ? implode(',', $fieldRelevan) : '';

        $alurSteps = [];
        if ($request->has('approval_dosen_pa')) $alurSteps[] = 'dosen_pa';
        if ($request->has('approval_kajur'))    $alurSteps[] = 'kajur';
        if ($request->has('approval_dekan'))    $alurSteps[] = 'dekan';

        $contentTemplate = $request->content_template;
        if (empty($contentTemplate) || trim($contentTemplate) === '' || $contentTemplate === '<p><br></p>') {
            $contentTemplate = SuratService::getDefaultContentTemplateFor($jenis);
        }

        $jenis->update([
            'nama' => trim($request->nama),
            'content_template' => $contentTemplate,
            'kop_nama' => $request->kop_nama,
            'kop_alamat' => $request->kop_alamat,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'layout_surat' => $request->layout_surat,
            'penandatangan' => $request->penandatangan,
            'field_relevan' => $fieldRelevanStr,
            'tampilkan_tujuan_surat' => $request->has('tampilkan_tujuan_surat'),
            'label_tujuan' => $request->label_tujuan,
            'tampilkan_keperluan' => $request->has('tampilkan_keperluan'),
            'opsi_keperluan' => $request->opsi_keperluan,
            'format_nomor' => $request->format_nomor ?: ($jenis->format_nomor ?: config('surat.format_nomor_default')),
            'instruksi_berkas' => $request->instruksi_berkas,
            'template_isi' => $request->template_isi,
            'konsiderans_menimbang' => $request->konsiderans_menimbang,
            'konsiderans_mengingat' => $request->konsiderans_mengingat,
            'diktum_keputusan' => $request->diktum_keputusan,
            'tembusan' => $request->tembusan,
            'butuh_persetujuan' => $request->has('butuh_persetujuan'),
            'approval_dosen_pa' => $request->has('approval_dosen_pa'),
            'approval_kajur'    => $request->has('approval_kajur'),
            'approval_dekan'    => $request->has('approval_dekan'),
            'alur_persetujuan'  => json_encode($alurSteps ?: ['dosen_pa', 'kajur', 'dekan']),
            'keterangan_persetujuan' => $request->keterangan_persetujuan,
        ]);

        return redirect()->route('admin.jenis-surat.index')->with('success', 'Jenis surat berhasil diperbarui.');
    }

    public function toggleAktif($id)
    {
        $jenis = JenisSurat::findOrFail($id);
        $newStatus = !$jenis->aktif;
        $jenis->update([
            'aktif' => $newStatus,
            'is_active' => $newStatus,
        ]);

        $status = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.jenis-surat.index')->with('success', "Jenis surat {$jenis->nama} berhasil {$status}.");
    }

    public function destroy($id)
    {
        $jenis = JenisSurat::withCount('pengajuan')->findOrFail($id);
        if ($jenis->pengajuan_count > 0) {
            return back()->with('error', 'Tidak dapat menghapus jenis surat yang sudah memiliki pengajuan mahasiswa. Nonaktifkan saja jika tidak lagi digunakan.');
        }

        $jenis->persyaratan()->delete();
        $jenis->delete();

        return redirect()->route('admin.jenis-surat.index')->with('success', 'Jenis surat berhasil dihapus.');
    }

    public function persyaratan($id)
    {
        $jenis = JenisSurat::with('persyaratan')->findOrFail($id);
        $daftar = $jenis->persyaratan()->orderByRaw('varian IS NOT NULL, varian, urutan, id')->get();
        $opsi = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)$jenis->opsi_keperluan))));

        return view('admin.jenis-surat.persyaratan', compact('jenis', 'daftar', 'opsi'));
    }

    public function tambahPersyaratan(Request $request, $id)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $jenis = JenisSurat::findOrFail($id);

        PersyaratanBerkas::create([
            'jenis_surat_id' => $jenis->id,
            'nama' => trim($request->nama),
            'varian' => $request->varian ?: null,
            'urutan' => $request->urutan ?: ($jenis->persyaratan()->count() + 1),
            'wajib' => $request->has('wajib'),
        ]);

        return back()->with('success', 'Persyaratan berkas berhasil ditambahkan.');
    }

    public function hapusPersyaratan($id)
    {
        $p = PersyaratanBerkas::findOrFail($id);
        $p->delete();

        return back()->with('success', 'Persyaratan berkas berhasil dihapus.');
    }
}
