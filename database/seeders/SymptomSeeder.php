<?php

namespace Database\Seeders;

use App\Models\Symptom;
use Illuminate\Database\Seeder;

class SymptomSeeder extends Seeder
{
    public function run()
    {
        $symptoms = [
            ['name' => 'Bersin', 'description' => 'Bersin berulang kali'],
            ['name' => 'Hidung Berair', 'description' => 'Keluarnya cairan dari hidung'],
            ['name' => 'Demam', 'description' => 'Suhu tubuh tinggi di atas 37.5°C'],
            ['name' => 'Lemas', 'description' => 'Merasa tidak bertenaga'],
            ['name' => 'Sakit Kepala', 'description' => 'Nyeri pada kepala'],
            ['name' => 'Batuk', 'description' => 'Batuk kering atau berdahak'],
            ['name' => 'Nyeri Otot', 'description' => 'Nyeri pada otot tubuh'],
            ['name' => 'Sesak Nafas', 'description' => 'Kesulitan bernapas'],
            ['name' => 'Mual', 'description' => 'Rasa ingin muntah'],
            ['name' => 'Kelelahan', 'description' => 'Merasa sangat lelah'],
            ['name' => 'Sakit Tenggorokan', 'description' => 'Nyeri pada tenggorokan'],
            ['name' => 'Ruam Kulit', 'description' => 'Bintik-bintik merah pada kulit'],
        ];

        foreach ($symptoms as $symptom) {
            Symptom::create($symptom);
        }
    }
}