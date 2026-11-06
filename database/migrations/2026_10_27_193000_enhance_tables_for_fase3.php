<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom pada jenis_surat
        Schema::table('jenis_surat', function (Blueprint $table) {
            if (!Schema::hasColumn('jenis_surat', 'nama')) {
                $table->string('nama', 150)->nullable()->after('kode_jenis');
            }
            if (!Schema::hasColumn('jenis_surat', 'template_isi')) {
                $table->text('template_isi')->nullable();
            }
            if (!Schema::hasColumn('jenis_surat', 'kategori')) {
                $table->enum('kategori', ['PERORANGAN', 'KELOMPOK'])->default('PERORANGAN');
            }
            if (!Schema::hasColumn('jenis_surat', 'field_relevan')) {
                $table->string('field_relevan', 255)->nullable();
            }
            if (!Schema::hasColumn('jenis_surat', 'tampilkan_tujuan_surat')) {
                $table->boolean('tampilkan_tujuan_surat')->default(true);
            }
            if (!Schema::hasColumn('jenis_surat', 'label_tujuan')) {
                $table->string('label_tujuan', 100)->nullable();
            }
            if (!Schema::hasColumn('jenis_surat', 'tampilkan_keperluan')) {
                $table->boolean('tampilkan_keperluan')->default(true);
            }
            if (!Schema::hasColumn('jenis_surat', 'opsi_keperluan')) {
                $table->text('opsi_keperluan')->nullable();
            }
            if (!Schema::hasColumn('jenis_surat', 'layout_surat')) {
                $table->string('layout_surat', 30)->default('UMUM');
            }
            if (!Schema::hasColumn('jenis_surat', 'penandatangan')) {
                $table->enum('penandatangan', ['DEKAN', 'WADEK1'])->default('DEKAN');
            }
            if (!Schema::hasColumn('jenis_surat', 'instruksi_berkas')) {
                $table->text('instruksi_berkas')->nullable();
            }
            if (!Schema::hasColumn('jenis_surat', 'aktif')) {
                $table->boolean('aktif')->default(true);
            }
            if (!Schema::hasColumn('jenis_surat', 'urutan')) {
                $table->integer('urutan')->default(0);
            }
        });

        // 2. Tambah kolom pada pengajuan_surat
        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->string('status', 50)->default('DIAJUKAN')->change();

            if (!Schema::hasColumn('pengajuan_surat', 'tujuan_surat')) {
                $table->string('tujuan_surat', 255)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'keterangan')) {
                $table->text('keterangan')->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'mata_kuliah')) {
                $table->string('mata_kuliah', 150)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'kelas')) {
                $table->string('kelas', 50)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'dosen_pengampu')) {
                $table->string('dosen_pengampu', 150)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'lokasi_kegiatan')) {
                $table->string('lokasi_kegiatan', 255)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'alamat_kegiatan')) {
                $table->string('alamat_kegiatan', 255)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'tanggal_mulai')) {
                $table->date('tanggal_mulai')->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'judul_kegiatan')) {
                $table->text('judul_kegiatan')->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'pembimbing_1')) {
                $table->string('pembimbing_1', 150)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'pembimbing_2')) {
                $table->string('pembimbing_2', 150)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'semester')) {
                $table->string('semester', 10)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'alamat')) {
                $table->string('alamat', 255)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'semester_jenis')) {
                $table->string('semester_jenis', 10)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'nama_beasiswa')) {
                $table->string('nama_beasiswa', 150)->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'tanggal_munaqosah')) {
                $table->date('tanggal_munaqosah')->nullable();
            }
            if (!Schema::hasColumn('pengajuan_surat', 'tanggal_yudisium')) {
                $table->date('tanggal_yudisium')->nullable();
            }
        });

        // 3. Tambah kolom pada persyaratan_surat
        Schema::table('persyaratan_surat', function (Blueprint $table) {
            if (!Schema::hasColumn('persyaratan_surat', 'nama')) {
                $table->string('nama', 255)->nullable();
            }
            if (!Schema::hasColumn('persyaratan_surat', 'varian')) {
                $table->string('varian', 100)->nullable();
            }
            if (!Schema::hasColumn('persyaratan_surat', 'wajib')) {
                $table->boolean('wajib')->default(true);
            }
            if (!Schema::hasColumn('persyaratan_surat', 'urutan')) {
                $table->integer('urutan')->default(0);
            }
        });

        // 4. Tambah kolom pada berkas_pengajuan
        Schema::table('berkas_pengajuan', function (Blueprint $table) {
            if (!Schema::hasColumn('berkas_pengajuan', 'pengajuan_id')) {
                $table->unsignedBigInteger('pengajuan_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('berkas_pengajuan', 'nama_file')) {
                $table->string('nama_file', 255)->nullable();
            }
            if (!Schema::hasColumn('berkas_pengajuan', 'path')) {
                $table->string('path', 255)->nullable();
            }
            if (!Schema::hasColumn('berkas_pengajuan', 'label')) {
                $table->string('label', 150)->nullable();
            }
            if (!Schema::hasColumn('berkas_pengajuan', 'tipe_file')) {
                $table->string('tipe_file', 100)->nullable();
            }
            if (!Schema::hasColumn('berkas_pengajuan', 'ukuran_bytes')) {
                $table->unsignedBigInteger('ukuran_bytes')->default(0);
            }
            if (!Schema::hasColumn('berkas_pengajuan', 'status')) {
                $table->string('status', 30)->default('MENUNGGU');
            }
            if (!Schema::hasColumn('berkas_pengajuan', 'uploaded_at')) {
                $table->timestamp('uploaded_at')->nullable();
            }
            // Ubah persyaratan_surat_id jadi nullable agar mendukung mode generic berkas
            $table->unsignedBigInteger('persyaratan_surat_id')->nullable()->change();
        });

        // 5. Tambah tabel pengajuan_anggota (jika belum ada)
        if (!Schema::hasTable('pengajuan_anggota')) {
            Schema::create('pengajuan_anggota', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pengajuan_id');
                $table->string('nama', 150);
                $table->string('nim', 30);
                $table->integer('urutan')->default(0);
                $table->timestamps();

                $table->foreign('pengajuan_id')
                    ->references('id')->on('pengajuan_surat')
                    ->onDelete('cascade');
            });
        }

        // 6. Tambah tabel revisi (jika belum ada)
        if (!Schema::hasTable('revisi')) {
            Schema::create('revisi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pengajuan_id');
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->text('catatan');
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();

                $table->foreign('pengajuan_id')
                    ->references('id')->on('pengajuan_surat')
                    ->onDelete('cascade');
            });
        }

        // 7. Tambah tabel status_log (jika belum ada)
        if (!Schema::hasTable('status_log')) {
            Schema::create('status_log', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pengajuan_id');
                $table->string('status', 50);
                $table->text('catatan')->nullable();
                $table->timestamps();

                $table->foreign('pengajuan_id')
                    ->references('id')->on('pengajuan_surat')
                    ->onDelete('cascade');
            });
        }

        // 8. Tambah tabel pengaturan (key-value store standar)
        if (!Schema::hasTable('pengaturan')) {
            Schema::create('pengaturan', function (Blueprint $table) {
                $table->string('key', 100)->primary();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        // 9. Tambah kolom avatar pada tabel mahasiswa jika belum ada
        Schema::table('mahasiswa', function (Blueprint $table) {
            if (!Schema::hasColumn('mahasiswa', 'avatar')) {
                $table->string('avatar', 255)->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('mahasiswa', 'tempat_lahir')) {
                $table->string('tempat_lahir', 100)->nullable();
            }
            if (!Schema::hasColumn('mahasiswa', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_log');
        Schema::dropIfExists('revisi');
        Schema::dropIfExists('pengajuan_anggota');
    }
};
