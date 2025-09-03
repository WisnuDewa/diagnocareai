<?php

namespace App\Policies;

use App\Models\DiagnosisHistory;
use App\Models\User;

class DiagnosisHistoryPolicy
{
    public function view(User $user, DiagnosisHistory $diagnosisHistory)
    {
        return $user->id === $diagnosisHistory->user_id;
    }
}