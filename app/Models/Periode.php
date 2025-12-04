<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use HasFactory;

    protected $table = 'periode';

    protected $fillable = [
        'tahun'
    ];

    public function fakta_sasaran_demografi()
    {
        return $this->hasMany(FaktaSasaranDemografi::class);
    }

    public function fakta_kinerja_layanan()
    {
        return $this->hasMany(FaktaKinerjaLayanan::class);
    }
}
