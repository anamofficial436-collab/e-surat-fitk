<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_diterbitkan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_surat_id')->constrained('pengajuan_surat')->onDelete('cascade');
            $table->foreignId('penandatangan_id')->constrained('penandatangan')->onDelete('restrict');
            $table->string('nomor_surat')->unique();
            $table->date('tanggal_surat');
            $table->string('qr_code_hash')->unique();
            $table->string('file_pdf_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_diterbitkan');
    }
};