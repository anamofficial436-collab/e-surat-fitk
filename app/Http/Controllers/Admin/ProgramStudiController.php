<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index()
    {
        $prodiList = ProgramStudi::withCount('mahasiswa')
            ->with(['mahasiswa' => function($q) {
                $q->select('id', 'nim', 'nama_lengkap', 'prodi_id', 'semester', 'nomor_hp')
                    ->orderByRaw('CAST(semester AS UNSIGNED) ASC')
                    ->orderBy('nama_lengkap', 'asc');
            }])
            ->orderBy('aktif', 'desc')
            ->orderBy('nama', 'asc')
            ->get();

        return view('admin.program-studi.index', compact('prodiList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:program_studi,nama'],
            'gelar' => ['nullable', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama program studi wajib diisi.',
            'nama.unique' => 'Nama program studi sudah terdaftar.',
        ]);

        ProgramStudi::create([
            'nama' => trim($request->nama),
            'gelar' => trim($request->gelar) ?: null,
            'aktif' => true,
        ]);

        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $prodi = ProgramStudi::findOrFail($id);

        $request->validate([
            'gelar' => ['nullable', 'string', 'max:255'],
        ]);

        $prodi->update([
            'gelar' => trim($request->gelar) ?: null,
        ]);

        return redirect()->route('admin.program-studi.index')->with('success', 'Gelar lulusan program studi berhasil diperbarui.');
    }

    public function toggleAktif($id)
    {
        $prodi = ProgramStudi::findOrFail($id);
        $prodi->update(['aktif' => !$prodi->aktif]);

        $status = $prodi->aktif ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.program-studi.index')->with('success', "Program studi berhasil {$status}.");
    }

    public function destroy($id)
    {
        $prodi = ProgramStudi::withCount('mahasiswa')->findOrFail($id);
        if ($prodi->mahasiswa_count > 0) {
            return back()->with('error', 'Tidak dapat menghapus program studi yang memiliki mahasiswa terdaftar. Nonaktifkan saja jika tidak lagi digunakan.');
        }

        $prodi->delete();
        return redirect()->route('admin.program-studi.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
