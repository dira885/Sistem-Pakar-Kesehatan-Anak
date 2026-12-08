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
        // 1. Tambah kolom role pada tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'admin', 'pakar'])->default('user')->after('email');
        });

        // 2. Buat gejala dinamis (kategori, bobot klinis, dan status validasi pakar)
        Schema::table('gejalas', function (Blueprint $table) {
            $table->string('kategori')->default('Demam & Kondisi Umum')->after('nama');
            $table->integer('bobot')->default(1)->after('kategori');
            $table->boolean('is_validated')->default(true)->after('bobot');
        });

        // 3. Tambah status validasi medis dan catatan pakar pada tabel aturans
        Schema::table('aturans', function (Blueprint $table) {
            $table->enum('status_validasi', ['menunggu', 'disetujui', 'revisi'])->default('disetujui')->after('penyakit_id');
            $table->text('catatan_pakar')->nullable()->after('status_validasi');
        });

        // 4. Hubungkan riwayat konsultasi dengan akun pengguna yang login
        Schema::table('riwayats', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
