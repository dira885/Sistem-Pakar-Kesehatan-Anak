<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['user', 'admin', 'pakar'])->default('user')->after('email');
            });
        }

        Schema::table('gejalas', function (Blueprint $table) {
            if (!Schema::hasColumn('gejalas', 'kategori')) {
                $table->string('kategori')->default('Demam & Kondisi Umum')->after('nama');
            }
            if (!Schema::hasColumn('gejalas', 'bobot')) {
                $table->integer('bobot')->default(1)->after('kategori');
            }
            if (!Schema::hasColumn('gejalas', 'is_validated')) {
                $table->boolean('is_validated')->default(true)->after('bobot');
            }
        });

        Schema::table('aturans', function (Blueprint $table) {
            if (!Schema::hasColumn('aturans', 'status_validasi')) {
                $table->enum('status_validasi', ['menunggu', 'disetujui', 'revisi'])->default('disetujui')->after('penyakit_id');
            }
            if (!Schema::hasColumn('aturans', 'catatan_pakar')) {
                $table->text('catatan_pakar')->nullable()->after('status_validasi');
            }
        });

        if (!Schema::hasColumn('riwayats', 'user_id')) {
            Schema::table('riwayats', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        //
    }
};
