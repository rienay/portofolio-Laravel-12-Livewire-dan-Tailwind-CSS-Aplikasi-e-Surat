<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'kabupaten_desa',
        'kecamatan_desa',
        'nama_desa',
        'alamat_kantor_desa',
        'telepon_desa',
        'nama_kepala_desa',
        'logo_desa',
    ];

    /**
     * Relasi One to Many ke Letter
     */
    public function letters()
    {
        return $this->hasMany(Letter::class);
    }
}
