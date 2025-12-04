<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fakta_sasaran_demografi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('desa_id')->constrained('desa')->cascadeOnDelete();
            $table->foreignId('periode_id')->constrained('periode')->cascadeOnDelete();
            $table->integer('jumlah_penduduk')->nullable();
            $table->integer('jumlah_keluarga')->nullable();
            $table->integer('remaja_putri')->nullable();
            $table->integer('ibu_hamil')->nullable();
            $table->integer('ibu_nifas')->nullable();
            $table->integer('calon_pengantin')->nullable();
            $table->integer('ibu_hamil_kek')->nullable();
            $table->integer('anak_0_59_bln')->nullable();
            $table->integer('kasus_diare_balita')->nullable();
            $table->integer('gizi_buruk_0_23_bln')->nullable();
            $table->integer('gizi_kurang_0_23_bln')->nullable();
            $table->integer('gizi_buruk_24_59_bln')->nullable();
            $table->integer('gizi_kurang_24_59_bln')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fakta_sasaran_demografi');
    }
};
