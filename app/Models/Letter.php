<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'desa_profile_id',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'status_perkawinan',
        'agama',
        'pekerjaan',
        'nik',
        'alamat',
        'nomor',
        'tahun',
        'keperluan',
        'tanggal_surat',
        'user_id',
        'status',
        'jenis_surat',
        'approved_by'
    ];
}
