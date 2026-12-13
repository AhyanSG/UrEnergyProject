<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 100);
            $table->string('divisi', 50)->nullable();
            $table->string('lokasi', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('persyaratan')->nullable();
            $table->enum('status', ['buka', 'penuh'])->default('buka');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};
