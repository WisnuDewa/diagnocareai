<?php

namespace Database\Seeders;

use App\Models\Rule;
use App\Models\Disease;
use Illuminate\Database\Seeder;

class RuleSeeder extends Seeder
{
    public function run()
    {
        $rules = [
            // Pilek Biasa: Bersin, Hidung Berair, Sakit Kepala
            ['disease' => 'Pilek Biasa', 'symptoms' => [1, 2, 5], 'confidence' => 85],
            
            // Flu Ringan: Demam, Lemas, Sakit Kepala, Nyeri Otot
            ['disease' => 'Flu Ringan', 'symptoms' => [3, 4, 5, 7], 'confidence' => 90],
            
            // Alergi Rinitis: Bersin, Hidung Berair
            ['disease' => 'Alergi Rinitis', 'symptoms' => [1, 2], 'confidence' => 80],
            
            // Gastroenteritis: Mual, Lemas, Demam
            ['disease' => 'Gastroenteritis', 'symptoms' => [9, 4, 3], 'confidence' => 85],
            
            // Faringitis Viral: Sakit Tenggorokan, Demam, Sakit Kepala
            ['disease' => 'Faringitis Viral', 'symptoms' => [11, 3, 5], 'confidence' => 85],
            
            // Bronkitis Akut: Batuk, Sesak Nafas, Kelelahan
            ['disease' => 'Bronkitis Akut', 'symptoms' => [6, 8, 10], 'confidence' => 90],
            
            // Sinusitis Akut: Sakit Kepala, Hidung Berair, Demam
            ['disease' => 'Sinusitis Akut', 'symptoms' => [5, 2, 3], 'confidence' => 85],
            
            // Influenza: Demam, Nyeri Otot, Kelelahan, Sakit Kepala
            ['disease' => 'Influenza', 'symptoms' => [3, 7, 10, 5], 'confidence' => 95],
            
            // Pneumonia Bakterial: Sesak Nafas, Demam, Batuk, Kelelahan
            ['disease' => 'Pneumonia Bakterial', 'symptoms' => [8, 3, 6, 10], 'confidence' => 95],
            
            // DBD Stadium Awal: Demam, Nyeri Otot, Sakit Kepala, Lemas
            ['disease' => 'DBD Stadium Awal', 'symptoms' => [3, 7, 5, 4], 'confidence' => 90],
            
            // Asma Akut: Sesak Nafas, Batuk
            ['disease' => 'Asma Akut', 'symptoms' => [8, 6], 'confidence' => 95],
            
            // Campak: Ruam Kulit, Demam, Batuk, Hidung Berair
            ['disease' => 'Campak (Measles)', 'symptoms' => [12, 3, 6, 2], 'confidence' => 95],
        ];

        foreach ($rules as $ruleData) {
            $disease = Disease::where('name', $ruleData['disease'])->first();
            if ($disease) {
                Rule::create([
                    'disease_id' => $disease->id,
                    'required_symptoms' => $ruleData['symptoms'],
                    'confidence_level' => $ruleData['confidence'],
                ]);
            }
        }
    }
}