<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppdb_registration_id')->constrained()->cascadeOnDelete();
            $table->string('jenis_pembayaran'); // DPP, SPP
            $table->decimal('nominal', 15, 2);
            $table->decimal('diskon_persen', 5, 2)->default(0);
            $table->decimal('nominal_dibayar', 15, 2);
            $table->string('status'); // belum, lunas, partial
            $table->string('bukti_transfer')->nullable();
            $table->string('nomor_kwitansi')->nullable()->unique();
            $table->date('tanggal_kwitansi')->nullable();
            $table->date('batas_pelunasan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
