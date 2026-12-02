<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->string('judul_materi', 150);
            $table->text('deskripsi')->nullable();
            $table->string('file_materi');
            $table->string('tipe_file', 15);
            $table->date('tanggal_upload');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran')->onDelete('restrict');
            $table->foreignId('kategori_materi_id')->constrained('kategori_materi')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};