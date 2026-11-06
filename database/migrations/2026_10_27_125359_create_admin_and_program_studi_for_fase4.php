<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admin')) {
            Schema::create('admin', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('nama', 150);
                $table->string('jabatan', 150)->nullable();
                $table->boolean('is_super_admin')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('program_studi')) {
            Schema::create('program_studi', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 150)->unique();
                $table->string('gelar', 100)->nullable();
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        // Seed data admin dari tabel users jika belum ada
        $adminUsers = DB::table('users')->where('role', 'like', '%admin%')->get();
        foreach ($adminUsers as $u) {
            $exists = DB::table('admin')->where('user_id', $u->id)->exists();
            if (!$exists) {
                DB::table('admin')->insert([
                    'user_id' => $u->id,
                    'nama' => $u->name ?? 'Admin TU FITK',
                    'jabatan' => 'Staf Tata Usaha FITK',
                    'is_super_admin' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Seed data program_studi dari tabel prodi jika tabel program_studi kosong
        if (DB::table('program_studi')->count() === 0 && Schema::hasTable('prodi')) {
            $prodis = DB::table('prodi')->get();
            foreach ($prodis as $p) {
                DB::table('program_studi')->insertOrIgnore([
                    'id' => $p->id,
                    'nama' => $p->nama_prodi,
                    'gelar' => 'S.Pd',
                    'aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin');
        Schema::dropIfExists('program_studi');
    }
};
