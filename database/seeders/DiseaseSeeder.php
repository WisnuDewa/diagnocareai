<?php

namespace Database\Seeders;

use App\Models\Disease;
use Illuminate\Database\Seeder;

class DiseaseSeeder extends Seeder
{
    public function run()
    {
        $diseases = [
            [
                'name' => 'Pilek Biasa',
                'description' => 'Infeksi virus pada saluran pernapasan atas',
                'treatment_recommendation' => 'Istirahat cukup, minum air putih, konsumsi vitamin C'
            ],
            [
                'name' => 'Flu Ringan',
                'description' => 'Infeksi virus influenza ringan',
                'treatment_recommendation' => 'Istirahat, minum obat penurun panas, konsumsi makanan bergizi'
            ],
            [
                'name' => 'Alergi Rinitis',
                'description' => 'Peradangan pada hidung akibat alergi',
                'treatment_recommendation' => 'Hindari alergen, konsumsi antihistamin, gunakan dekongestan'
            ],
            [
                'name' => 'Gastroenteritis',
                'description' => 'Peradangan pada saluran pencernaan',
                'treatment_recommendation' => 'Diet BRAT, rehidrasi, hindari makanan berlemak'
            ],
            [
                'name' => 'Faringitis Viral',
                'description' => 'Peradangan tenggorokan akibat virus',
                'treatment_recommendation' => 'Berkumur air garam, minum air hangat, istirahat'
            ],
            [
                'name' => 'Bronkitis Akut',
                'description' => 'Peradangan pada bronkus',
                'treatment_recommendation' => 'Istirahat, minum banyak cairan, hindari asap rokok'
            ],
            [
                'name' => 'Sinusitis Akut',
                'description' => 'Peradangan pada rongga sinus',
                'treatment_recommendation' => 'Dekongestan, kompres hangat, istirahat'
            ],
            [
                'name' => 'Influenza',
                'description' => 'Infeksi virus influenza',
                'treatment_recommendation' => 'Antiviral (jika perlu), istirahat, banyak minum'
            ],
            [
                'name' => 'Pneumonia Bakterial',
                'description' => 'Infeksi bakteri pada paru-paru',
                'treatment_recommendation' => 'Segera konsultasi dokter, mungkin perlu antibiotik'
            ],
            [
                'name' => 'DBD Stadium Awal',
                'description' => 'Demam berdarah dengue tahap awal',
                'treatment_recommendation' => 'Segera ke dokter, monitoring ketat, banyak minum'
            ],
            [
                'name' => 'Asma Akut',
                'description' => 'Serangan asma akut',
                'treatment_recommendation' => 'Gunakan inhaler, hindari trigger, segera ke dokter jika berat'
            ],
            [
                'name' => 'Campak (Measles)',
                'description' => 'Infeksi virus measles',
                'treatment_recommendation' => 'Isolasi, istirahat, vitamin A, konsultasi dokter'
            ],
        ];

        foreach ($diseases as $disease) {
            Disease::create($disease);
        }
    }
}