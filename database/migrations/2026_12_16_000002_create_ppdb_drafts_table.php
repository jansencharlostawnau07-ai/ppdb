<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_drafts', function (Blueprint $table) {
            $table->id();
            $table->string('session_key')->unique();
            $table->string('nomor_pendaftaran')->nullable();
            $table->text('data')->nullable(); // JSON data per step
            $table->integer('step')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_drafts');
    }
};
