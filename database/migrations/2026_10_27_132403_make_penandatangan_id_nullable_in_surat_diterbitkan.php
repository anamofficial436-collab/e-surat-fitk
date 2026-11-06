<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('surat_diterbitkan')) {
            Schema::table('surat_diterbitkan', function (Blueprint $table) {
                $table->unsignedBigInteger('penandatangan_id')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('surat_diterbitkan')) {
            Schema::table('surat_diterbitkan', function (Blueprint $table) {
                $table->unsignedBigInteger('penandatangan_id')->nullable(false)->change();
            });
        }
    }
};
