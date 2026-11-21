<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();
        });

        Schema::create('kriteria', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama');
            $table->enum('jenis', ['benefit', 'cost'])->default('benefit');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // Hanya menyimpan segitiga atas matriks (kriteria1 sebelum kriteria2); sisanya dihitung sebagai kebalikan.
        Schema::create('perbandingan_ahp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria1_id')->constrained('kriteria')->cascadeOnDelete();
            $table->foreignId('kriteria2_id')->constrained('kriteria')->cascadeOnDelete();
            $table->double('nilai');
            $table->timestamps();
            $table->unique(['kriteria1_id', 'kriteria2_id']);
        });

        Schema::create('bobot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id')->unique()->constrained('kriteria')->cascadeOnDelete();
            $table->double('nilai');
            $table->timestamps();
        });

        Schema::create('calon_atlet', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->cascadeOnDelete();
            $table->string('kode', 10);
            $table->string('nama');
            $table->string('riot_id')->nullable();
            $table->string('role')->nullable();
            $table->timestamps();
            $table->unique(['periode_id', 'kode']);
        });

        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calon_atlet_id')->constrained('calon_atlet')->cascadeOnDelete();
            $table->foreignId('kriteria_id')->constrained('kriteria')->cascadeOnDelete();
            $table->double('nilai');
            $table->timestamps();
            $table->unique(['calon_atlet_id', 'kriteria_id']);
        });

        Schema::create('hasil_topsis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_id')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('calon_atlet_id')->constrained('calon_atlet')->cascadeOnDelete();
            $table->double('d_plus');
            $table->double('d_minus');
            $table->double('preferensi');
            $table->unsignedInteger('ranking');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_topsis');
        Schema::dropIfExists('nilai');
        Schema::dropIfExists('calon_atlet');
        Schema::dropIfExists('bobot');
        Schema::dropIfExists('perbandingan_ahp');
        Schema::dropIfExists('kriteria');
        Schema::dropIfExists('periode');
    }
};
