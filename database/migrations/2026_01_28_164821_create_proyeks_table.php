<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('proyeks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ID mahasiswa yang buat
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('kategori');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('draft');
            $table->string('file_path')->nullable(); // Path file yang diupload
            $table->text('feedback')->nullable(); // Feedback dari admin
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('proyeks');
    }
};