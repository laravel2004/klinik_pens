<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    protected $table = 'pasiens';

    protected $fillable = [
        'no_rekam_medis',
        'nama',
        'jenis_kelamin',
        'umur',
        'tinggi_badan',
        'berat_badan',
        'no_hp',
        'alamat',
    ];

    protected $casts = [
        'umur' => 'integer',
        'tinggi_badan' => 'decimal:2',
        'berat_badan' => 'decimal:2',
    ];

    public function dataEkstraksis(): HasMany
    {
        return $this->hasMany(DataEkstraksi::class, 'pasien_id');
    }
}
