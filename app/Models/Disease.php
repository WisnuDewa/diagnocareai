<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'treatment_recommendation',
    ];

    public function rules()
    {
        return $this->hasMany(Rule::class);
    }
}