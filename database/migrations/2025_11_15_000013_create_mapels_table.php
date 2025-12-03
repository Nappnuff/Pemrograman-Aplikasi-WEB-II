<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mapels', function (Blueprint $table) {
            $table->id();
            $table->string('name');            // Nama mata pelajaran
            $table->string('code')->unique();  // Kode mapel, misal: MTK01
            $table->text('description')->nullable(); // Deskripsi
            $table->integer('grade_level');    // Tingkat kelas (1–6 atau 7–12 sesuai sekolah)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mapels');
    }
};
