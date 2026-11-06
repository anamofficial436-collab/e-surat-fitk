<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pejabat;
use App\Models\Penandatangan;
use Illuminate\Http\Request;

class PejabatController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama'    => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:150'],
            'nip'     => ['nullable', 'string', 'max:50'],
            'pangkat' => ['nullable', 'string', 'max:100'],
            'alamat'  => ['nullable', 'string'],
            'email'   => ['nullable', 'email', 'max:100'],
            'kode'    => ['nullable', 'string', 'max:50'],
        ]);

        $pejabat = Pejabat::create([
            'nama'    => strip_tags(trim((string)$request->nama)),
            'jabatan' => strip_tags(trim((string)$request->jabatan)),
            'nip'     => $request->nip ? preg_replace('/[^0-9]/', '', trim((string)$request->nip)) : null,
            'pangkat' => $request->pangkat ? strip_tags(trim((string)$request->pangkat)) : null,
            'alamat'  => $request->alamat ? strip_tags(trim((string)$request->alamat)) : null,
            'email'   => $request->email ? trim((string)$request->email) : null,
            'kode'    => $request->kode ? strtoupper(preg_replace('/[^A-Za-z0-9_\-]/', '', trim((string)$request->kode))) : null,
            'aktif'   => true,
        ]);

        if ($pejabat->nip) {
            Penandatangan::updateOrCreate(
                ['nip' => $pejabat->nip],
                [
                    'nama'             => $pejabat->nama,
                    'jabatan'          => $pejabat->jabatan,
                    'pangkat_golongan' => $pejabat->pangkat,
                    'is_active'        => true,
                ]
            );
        }

        return back()->with('success', 'Pejabat penandatangan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'    => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:150'],
            'nip'     => ['nullable', 'string', 'max:50'],
            'pangkat' => ['nullable', 'string', 'max:100'],
            'alamat'  => ['nullable', 'string'],
            'email'   => ['nullable', 'email', 'max:100'],
            'kode'    => ['nullable', 'string', 'max:50'],
        ]);

        $pejabat = Pejabat::findOrFail($id);
        $oldNip = $pejabat->nip;

        $pejabat->update([
            'nama'    => strip_tags(trim((string)$request->nama)),
            'jabatan' => strip_tags(trim((string)$request->jabatan)),
            'nip'     => $request->nip ? preg_replace('/[^0-9]/', '', trim((string)$request->nip)) : null,
            'pangkat' => $request->pangkat ? strip_tags(trim((string)$request->pangkat)) : null,
            'alamat'  => $request->alamat ? strip_tags(trim((string)$request->alamat)) : null,
            'email'   => $request->email ? trim((string)$request->email) : null,
            'kode'    => $request->kode ? strtoupper(preg_replace('/[^A-Za-z0-9_\-]/', '', trim((string)$request->kode))) : null,
        ]);

        if ($pejabat->nip) {
            Penandatangan::updateOrCreate(
                ['nip' => $oldNip ?: $pejabat->nip],
                [
                    'nama'             => $pejabat->nama,
                    'nip'              => $pejabat->nip,
                    'jabatan'          => $pejabat->jabatan,
                    'pangkat_golongan' => $pejabat->pangkat,
                    'is_active'        => (bool)$pejabat->aktif,
                ]
            );
        }

        return back()->with('success', 'Data pejabat berhasil diperbarui.');
    }

    public function toggleAktif($id)
    {
        $pejabat = Pejabat::findOrFail($id);
        $pejabat->update(['aktif' => !$pejabat->aktif]);

        if ($pejabat->nip) {
            Penandatangan::where('nip', $pejabat->nip)->update(['is_active' => (bool)$pejabat->aktif]);
        }

        $status = $pejabat->aktif ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Pejabat berhasil {$status}.");
    }

    public function destroy($id)
    {
        $pejabat = Pejabat::findOrFail($id);
        if ($pejabat->nip) {
            Penandatangan::where('nip', $pejabat->nip)->delete();
        }
        $pejabat->delete();

        return back()->with('success', 'Pejabat berhasil dihapus.');
    }
}
