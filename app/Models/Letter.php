<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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

    /**
     * Relasi ke profil desa.
     */
    public function villageProfile()
    {
        return $this->belongsTo(VillageProfile::class, 'desa_profile_id');
    }

    /**
     * Relasi ke user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Otomatis generate UUID saat create
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    /**
     * Gunakan UUID di URL route model binding
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
