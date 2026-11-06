<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('jenis_surat', function (Blueprint $table) {
        $table->id();
        $table->string('kode_jenis')->unique();
        $table->string('nama_jenis');
        $table->text('deskripsi')->nullable();
        $table->string('format_nomor');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surat');
    }
};

