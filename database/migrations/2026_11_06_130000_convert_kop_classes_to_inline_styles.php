<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Konversi CSS class-based KOP (.kop, .kop-logo, .kop-teks, dll.)
     * menjadi INLINE STYLE penuh agar Quill editor bisa render tanpa bergantung stylesheet eksternal.
     *
     * Quill.js menyaring (strip) class attribute yang tidak dikenalnya,
     * sehingga <div class="kop"> tidak akan di-render dengan benar.
     * Solusi: ganti semua class KOP dengan inline style equivalentnya.
     */
    public function up(): void
    {
        $records = DB::table('jenis_surat')
            ->whereNotNull('content_template')
            ->where('content_template', '!=', '')
            ->get(['id', 'content_template']);

        foreach ($records as $row) {
            $html = $row->content_template;

            // Urutan penting: class kombinasi dulu, baru class tunggal
            $html = str_replace(
                '<div class="kop-nama kop-nama-1">',
                '<div style="font-weight:bold; font-size:12.5pt; line-height:1.25;">',
                $html
            );
            $html = str_replace(
                '<div class="kop-nama">',
                '<div style="font-weight:bold; font-size:11pt; line-height:1.25;">',
                $html
            );
            $html = str_replace(
                '<div class="kop-alamat">',
                '<div style="font-size:8.5pt; line-height:1.3; margin-top:3px;">',
                $html
            );
            $html = str_replace(
                '<div class="kop-teks">',
                '<div style="flex:1; text-align:center; line-height:1.3;">',
                $html
            );
            $html = str_replace(
                '<div class="kop">',
                '<div style="display:flex; align-items:flex-start; gap:14px; border-bottom:3px double #000000; padding-bottom:10px; margin-bottom:14px;">',
                $html
            );
            $html = str_replace(
                '<img class="kop-logo"',
                '<img style="width:76px; height:auto; flex-shrink:0;"',
                $html
            );

            // Simpan kembali jika ada perubahan
            if ($html !== $row->content_template) {
                DB::table('jenis_surat')
                    ->where('id', $row->id)
                    ->update(['content_template' => $html]);
            }
        }
    }

    public function down(): void
    {
        // Tidak di-rollback karena perubahan bersifat equivalen (hanya style representation)
    }
};

