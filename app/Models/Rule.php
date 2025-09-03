<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    protected $fillable = [
        'disease_id',
        'required_symptoms',
        'confidence_level',
    ];

    protected $casts = [
        'required_symptoms' => 'array', // Pastikan ini ada supaya otomatis jadi array
    ];

    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }
}