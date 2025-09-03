<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiagnosisHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'selected_symptoms',
        'diagnosis_results',
        'ai_result',
    ];

    protected $casts = [
        'selected_symptoms' => 'array',
        'diagnosis_results' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}