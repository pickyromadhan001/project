<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $table = 'kecamatan';

    protected $fillable = [
        'kabupaten_id',
        'nama_kecamatan',
        'latitude',
        'longitude',
        'geom'
    ];

    // Relasi ke kabupaten
    public function kabupaten()
    {
        return $this->belongsTo(Kabupaten::class);
    }

    // Kecamatan memiliki banyak desa
    public function desa()
    {
        return $this->hasMany(Desa::class);
    }

    // Kecamatan memiliki banyak puskesmas melalui desa
    public function puskesmas()
    {
        return $this->hasMany(Puskesmas::class);
    }
}
