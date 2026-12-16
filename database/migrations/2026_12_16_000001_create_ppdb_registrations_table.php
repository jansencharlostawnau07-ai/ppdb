<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pendaftaran')->unique();
            $table->string('gelombang');
            $table->string('nama_siswa');
            $table->string('nik')->unique();
            $table->string('nisn')->unique()->nullable();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin');
            $table->string('agama');
            $table->string('kategori_pendaftar'); // YPSB, Suster, Umum
            $table->string('asal_sekolah');
            $table->text('alamat')->nullable();
            $table->string('no_hp');
            $table->string('email')->nullable();
            // Data orang tua / wali
            $table->string('nama_wali')->nullable();
            $table->string('pekerjaan_wali')->nullable();
            $table->string('penghasilan_wali')->nullable();
            $table->string('no_hp_wali')->nullable();
            // Ukuran seragam
            $table->string('ukuran_baju')->nullable();
            $table->string('ukuran_celana')->nullable();
            $table->string('ukuran_sepatu')->nullable();
            // Berkas
            $table->string('foto')->nullable();
            $table->string('ijazah')->nullable();
            $table->string('rapor')->nullable();
            $table->string('bukti_transfer')->nullable();
            // Status
            $table->enum('status', ['pending', 'diverifikasi', 'diterima', 'ditolak'])->default('pending');
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            // Pembayaran & kwitansi
            $table->foreignId('kelas_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('pembayaran_id')->nullable();
            $table->decimal('nominal_dpp', 15, 2)->nullable();
            $table->decimal('nominal_spp', 15, 2)->nullable();
            $table->decimal('diskon_persen', 5, 2)->nullable();
            $table->decimal('total_dibayar', 15, 2)->nullable();
            $table->date('batas_pelunasan')->nullable();
            $table->string('nomor_kwitansi')->nullable()->unique();
            $table->date('tanggal_kwitansi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_registrations');
    }
};
