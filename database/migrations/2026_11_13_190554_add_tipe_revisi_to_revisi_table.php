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
        Schema::table('revisi', function (Blueprint $table) {
            if (!Schema::hasColumn('revisi', 'tipe_revisi')) {
                $table->string('tipe_revisi', 20)->default('SEMUA')->after('admin_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('revisi', function (Blueprint $table) {
            if (Schema::hasColumn('revisi', 'tipe_revisi')) {
                $table->dropColumn('tipe_revisi');
            }
        });
    }
};
