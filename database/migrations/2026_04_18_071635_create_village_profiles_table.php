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
        Schema::create('village_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('kabupaten_desa')->nullable(); // Kabupaten tempat desa berada
            $table->string('kecamatan_desa')->nullable(); // Kecamatan tempat desa berada
            $table->string('nama_desa');                  // Nama desa
            $table->string('alamat_kantor_desa')->nullable(); // Alamat kantor desa
            $table->string('telepon_desa')->nullable();   // Nomor telepon desa
            $table->string('nama_kepala_desa')->nullable(); // Nama kepala desa
            $table->string('logo_desa')->nullable();      // Path logo desa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('village_profiles');
    }
};
