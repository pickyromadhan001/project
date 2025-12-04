<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Desa extends Model
{
    use HasFactory;

    protected $table = 'desa';

    protected $fillable = [
        'id_desa_bps',
        'id_desa_kemendagri',
        'kecamatan_id',
        'puskesmas_id',
        'nama_desa',
        'latitude',
        'longitude',
        'geom'
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function puskesmas()
    {
        return $this->belongsTo(Puskesmas::class);
    }

    public function fakta_sasaran_demografi()
    {
        return $this->hasMany(FaktaSasaranDemografi::class);
    }

    public function fakta_kinerja_layanan()
    {
        return $this->hasMany(FaktaKinerjaLayanan::class);
    }
}
