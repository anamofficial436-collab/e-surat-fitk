<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\Penandatangan;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * MasterController — Pengelolaan data master prodi, jenis surat, dan penandatangan.
 * Telah dimodernisasi sesuai standar Laravel 13 & PHP 8.3+.
 */
class MasterController extends Controller
{
    // === PRODI ===
    public function prodiIndex(): View
    {
        $prodi = Prodi::all();
        return view('admin.prodi.index', compact('prodi'));
    }

    public function prodiStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_prodi'   => ['required', 'string', 'max:50', 'unique:prodi,kode_prodi'],
            'nama_prodi'   => ['required', 'string', 'max:150'],
            'jurusan'      => ['required', 'string', 'max:150'],
            'nama_kaprodi' => ['required', 'string', 'max:150'],
            'nip_kaprodi'  => ['required', 'string', 'max:50'],
        ]);

        Prodi::create($validated);
        return redirect()->back()->with('success', 'Data Prodi berhasil ditambahkan.');
    }

    // === JENIS SURAT ===
    public function jenisSuratIndex(): View
    {
        $jenisSurat = JenisSurat::all();
        return view('admin.jenis_surat.index', compact('jenisSurat'));
    }

    public function jenisSuratStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_jenis'   => ['required', 'string', 'max:50', 'unique:jenis_surat,kode_jenis'],
            'nama_jenis'   => ['required', 'string', 'max:150'],
            'format_nomor' => ['required', 'string', 'max:255'],
        ]);

        JenisSurat::create($validated);
        return redirect()->back()->with('success', 'Jenis Surat berhasil ditambahkan.');
    }

    // === PENANDATANGAN ===
    public function penandatanganIndex(): View
    {
        $penandatangan = Penandatangan::all();
        return view('admin.penandatangan.index', compact('penandatangan'));
    }

    public function penandatanganStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'    => ['required', 'string', 'max:150'],
            'nip'     => ['required', 'string', 'max:50'],
            'jabatan' => ['required', 'string', 'max:150'],
        ]);

        Penandatangan::create($validated);
        return redirect()->back()->with('success', 'Data Penandatangan berhasil ditambahkan.');
    }
}
