<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pejabat')) {
            Schema::create('pejabat', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 150);
                $table->string('nip', 50)->nullable();
                $table->string('jabatan', 150);
                $table->string('pangkat', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->string('email', 100)->nullable();
                $table->string('kode', 50)->nullable();
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pejabat');
    }
};

