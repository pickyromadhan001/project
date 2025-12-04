<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaktaKinerjaLayanan extends Model
{
    use HasFactory;

    protected $table = 'faktakinerjalayanan';

    protected $fillable = [
        'desa_id',
        'periode_id',
        'pers_ibu_hamil_kek_gizi',
        'pers_ibu_hamil_ttd',
        'pers_ibu_hamil_makanan_beragam',
        'pers_ibu_hamil_anc6',
        'pers_pelayanan_kb_pascapersalinan',
        'pers_inisiasi_menyusui_dini',
        'pers_asi_0_5_bln',
        'pers_mp_asi_6_23_bln',
        'pers_asi_6_23_bln',
        'pers_baduta_gizi_buruk',
        'pers_baduta_dipantau',
        'pers_baduta_gizi_kurang',
        'pers_imunisasi_rutin',
        'pers_oralit_zinc_6_23_bln',
        'pers_popm_cacingan_6_23_bln',
        'pers_balita_gizi_buruk',
        'pers_balita_dipantau',
        'pers_balita_gizi_kurang',
        'pers_oralit_zinc_24_59_bln',
        'pers_pneumonia_balita',
        'pers_popm_cacingan_balita',
        'pers_remaja_putri_ttd',
        'pers_remaja_putri_anemia',
        'cakupan_calon_pengantin_periksa',
        'pers_bimbingan_perkawinan',
        'pers_air_minum_aman',
        'pers_sanitasi_aman',
        'kepemilikan_jkn',
        'pers_pendampingan_tpk',
        'pers_akta_kia',
        'pers_program_pekarangan',
    ];

    // Relasi ke Desa
    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }

    // Relasi ke Periode
    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
