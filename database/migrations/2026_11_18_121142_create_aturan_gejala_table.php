<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan_gejala', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel aturans
            $table->foreignId('aturan_id')
                ->constrained('aturans')
                ->onDelete('cascade');

            // Foreign key ke tabel gejalas
            $table->foreignId('gejala_id')
                ->constrained('gejalas')
                ->onDelete('cascade');

            $table->timestamps();

            // Cegah duplikasi kombinasi aturan + gejala
            $table->unique(['aturan_id', 'gejala_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_gejala');
    }
};
