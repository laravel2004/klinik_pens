<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataEkstraksi extends Model
{
    protected $table = 'data_ekstraksi';

    protected $fillable = [
        'pasien_id',
        'disease_name',
        'possible_diseases',
        'nama',
        'original_text',
        'response_text',
        'diagnosis_text',
        'drug_recommendations',
    ];

    protected $casts = [
        'response_text' => 'array',
        'drug_recommendations' => 'array',
        'possible_diseases' => 'array',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }
}
