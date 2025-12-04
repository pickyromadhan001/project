<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaktaSasaranDemografi extends Model
{
    use HasFactory;

    protected $table = 'fakta_sasaran_demografi';

    protected $fillable = [
        'desa_id',
        'periode_id',
        'jumlah_penduduk',
        'jumlah_keluarga',
        'remaja_putri',
        'ibu_hamil',
        'ibu_nifas',
        'calon_pengantin',
        'ibu_hamil_kek',
        'anak_0_59_bln',
        'kasus_diare_balita',
        'gizi_buruk_0_23_bln',
        'gizi_kurang_0_23_bln',
        'gizi_buruk_24_59_bln',
        'gizi_kurang_24_59_bln'
    ];

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
