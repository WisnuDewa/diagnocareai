<?php

namespace App\Services;

use App\Models\Rule;
use App\Models\Symptom;

class DiagnosisService
{
    public function diagnose(array $selectedSymptoms)
    {
        // Pastikan semua selectedSymptoms jadi integer
        $selectedSymptoms = array_map('intval', $selectedSymptoms);

        $rules = Rule::with('disease')->get();

        $possibleDiseases = [];

        foreach ($rules as $rule) {
            // Cast required_symptoms ke array jika belum
            $requiredSymptoms = $rule->required_symptoms ?? [];
            $requiredSymptoms = is_array($requiredSymptoms) ? $requiredSymptoms : json_decode($requiredSymptoms, true);
            $requiredSymptoms = array_map('intval', $requiredSymptoms);

            $matchingSymptoms = array_intersect($selectedSymptoms, $requiredSymptoms);

            if (count($requiredSymptoms) === 0) {
                continue; // skip jika rule kosong
            }

            $matchPercentage = count($matchingSymptoms) / count($requiredSymptoms) * 100;

            if ($matchPercentage >= 50) { // Minimal 50% match
                // Confidence dihitung proporsional dari persentase kecocokan dan confidence level rule
                $confidence = min(100, $matchPercentage * ($rule->confidence_level / 100));

                $possibleDiseases[] = [
                    'disease' => $rule->disease,
                    'confidence' => round($confidence, 2),
                    'matching_symptoms' => $matchingSymptoms,
                    'required_symptoms' => $requiredSymptoms,
                ];
            }
        }

        // Urutkan hasil berdasarkan confidence terbesar
        usort($possibleDiseases, function($a, $b) {
            return $b['confidence'] <=> $a['confidence'];
        });

        return $possibleDiseases;
    }

    public function getSymptomNames(array $symptomIds)
    {
        return Symptom::whereIn('id', $symptomIds)->pluck('name', 'id')->toArray();
    }
}