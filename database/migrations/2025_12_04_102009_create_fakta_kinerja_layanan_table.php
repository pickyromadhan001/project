<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faktakinerjalayanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('desa_id')->constrained('desa')->cascadeOnDelete();
            $table->foreignId('periode_id')->constrained('periode')->cascadeOnDelete();

            // Indikator 01–31
            $table->decimal('pers_ibu_hamil_kek_gizi', 5, 2)->nullable(); // 01
            $table->decimal('pers_ibu_hamil_ttd', 5, 2)->nullable(); // 02
            $table->decimal('pers_ibu_hamil_makanan_beragam', 5, 2)->nullable(); // 03
            $table->decimal('pers_ibu_hamil_anc6', 5, 2)->nullable(); // 04
            $table->decimal('pers_pelayanan_kb_pascapersalinan', 5, 2)->nullable(); // 05
            $table->decimal('pers_inisiasi_menyusui_dini', 5, 2)->nullable(); // 06
            $table->decimal('pers_asi_0_5_bln', 5, 2)->nullable(); // 07
            $table->decimal('pers_mp_asi_6_23_bln', 5, 2)->nullable(); // 08
            $table->decimal('pers_asi_6_23_bln', 5, 2)->nullable(); // 09
            $table->decimal('pers_baduta_gizi_buruk', 5, 2)->nullable(); // 10
            $table->decimal('pers_baduta_dipantau', 5, 2)->nullable(); // 11
            $table->decimal('pers_baduta_gizi_kurang', 5, 2)->nullable(); // 12
            $table->decimal('pers_imunisasi_rutin', 5, 2)->nullable(); // 13
            $table->decimal('pers_oralit_zinc_6_23_bln', 5, 2)->nullable(); // 14
            $table->decimal('pers_popm_cacingan_6_23_bln', 5, 2)->nullable(); // 15
            $table->decimal('pers_balita_gizi_buruk', 5, 2)->nullable(); // 16
            $table->decimal('pers_balita_dipantau', 5, 2)->nullable(); // 17
            $table->decimal('pers_balita_gizi_kurang', 5, 2)->nullable(); // 18
            $table->decimal('pers_oralit_zinc_24_59_bln', 5, 2)->nullable(); // 19
            $table->decimal('pers_pneumonia_balita', 5, 2)->nullable(); // 20
            $table->decimal('pers_popm_cacingan_balita', 5, 2)->nullable(); // 21
            $table->decimal('pers_remaja_putri_ttd', 5, 2)->nullable(); // 22
            $table->decimal('pers_remaja_putri_anemia', 5, 2)->nullable(); // 23
            $table->decimal('cakupan_calon_pengantin_periksa', 5, 2)->nullable(); // 24
            $table->decimal('pers_bimbingan_perkawinan', 5, 2)->nullable(); // 25
            $table->decimal('pers_air_minum_aman', 5, 2)->nullable(); // 26
            $table->decimal('pers_sanitasi_aman', 5, 2)->nullable(); // 27
            $table->decimal('kepemilikan_jkn', 5, 2)->nullable(); // 28
            $table->decimal('pers_pendampingan_tpk', 5, 2)->nullable(); // 29
            $table->decimal('pers_akta_kia', 5, 2)->nullable(); // 30
            $table->decimal('pers_program_pekarangan', 5, 2)->nullable(); // 31

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faktakinerjalayanan');
    }
};
