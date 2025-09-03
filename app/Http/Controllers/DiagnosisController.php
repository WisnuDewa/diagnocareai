<?php

namespace App\Http\Controllers;

use App\Models\Symptom;
use App\Models\DiagnosisHistory;
use App\Services\DiagnosisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Gemini\Laravel\Facades\Gemini;

class DiagnosisController extends Controller
{
    protected $diagnosisService;

    public function __construct(DiagnosisService $diagnosisService)
    {
        $this->diagnosisService = $diagnosisService;
    }

    public function index()
    {
        $symptoms = Symptom::all();
        return view('diagnosis.index', compact('symptoms'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'symptoms' => 'required|array|min:1',
            'symptoms.*' => 'exists:symptoms,id'
        ]);

        $selectedSymptoms = $request->symptoms;
        $diagnosisResults = $this->diagnosisService->diagnose($selectedSymptoms);
        $symptomNames = $this->diagnosisService->getSymptomNames($selectedSymptoms);

        $diagnosisNames = [];
        foreach($diagnosisResults as $result) {
            unset($result['disease']['created_at'], $result['disease']['updated_at']);
            
            $diagnosisNames['disease'] = $result['disease'];
            $diagnosisNames['confidence'] = $result['confidence'];
        }

        
        $formattedSymptomps = json_encode($symptomNames);
        $formattedDiagnosis = json_encode($diagnosisNames);
        $geminiResult = 'Terdapat kesalahan!';

        $prompt = "Kamu adalah asisten kesehatan virtual yang bertugas menjelaskan hasil diagnosis penyakit kepada pasien dalam bahasa alami, sopan, dan mudah dimengerti.

        Berikut ini adalah data gejala yang dipilih pengguna dan hasil diagnosis dari sistem:

        [Gejala: $formattedSymptomps]
        [Diagnosa: $formattedDiagnosis]

        Tugas kamu adalah menyusun ringkasan diagnosis dalam bentuk paragraf yang menjelaskan:

        1. Ringkasan singkat tentang gejala pengguna.
        2. Menyebutkan kemungkinan penyakit utama (penyakit dengan persentase tertinggi).
        3. Penjelasan singkat mengenai penyakit tersebut.
        4. Memberikan rekomendasi pengobatan atau tindakan awal secara umum.
        5. Akhiri dengan saran apakah perlu memeriksakan diri ke dokter atau cukup perawatan mandiri, berdasarkan tingkat keparahan penyakit.

        Gaya bahasa: ramah, profesional, mudah dipahami oleh orang awam.

        Contoh format output:
        “Berdasarkan gejala yang Anda pilih seperti demam, batuk, dan lemas, sistem mendeteksi kemungkinan terbesar Anda mengalami Flu. Flu adalah infeksi virus yang menyerang saluran pernapasan dan sering ditandai dengan demam, sakit tenggorokan, dan kelelahan. Disarankan untuk banyak istirahat, minum air putih, dan konsumsi vitamin C. Jika gejala tidak membaik dalam 2-3 hari, sebaiknya konsultasikan ke dokter.”

        Silakan hasilkan ringkasan diagnosis sekarang.
        ";
        
        try {
            $response = Gemini::geminiFlash()
            ->generateContent($prompt);

            $geminiResult = $response->text();
        } catch (\Exception $e) {
            return response()->json(['error' => "Error communicating with Gemini API: " . $e->getMessage()], 500);
        }

        // Save diagnosis history
        DiagnosisHistory::create([
            'user_id' => Auth::id(),
            'selected_symptoms' => $selectedSymptoms,
            'diagnosis_results' => $diagnosisResults,
            'ai_result' => $geminiResult,
        ]);

        return view('diagnosis.result', compact('diagnosisResults', 'symptomNames', 'selectedSymptoms', 'geminiResult'));
    }

    public function artikel()
    {
        return view('diagnosis.artikel');
    }

    public function analisis()
    {
        return view('diagnosis.analisis');
    }

    public function history()
    {
        $histories = DiagnosisHistory::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('diagnosis.history', compact('histories'));
    }

    public function show($history)  
    {
        $historyData = DiagnosisHistory::find($history);
        
        $selectedSymptoms = $this->diagnosisService->getSymptomNames($historyData->selected_symptoms);
        $diagnosisResults = $this->diagnosisService->diagnose($historyData->selected_symptoms);

        return view('diagnosis.show', compact('historyData', 'selectedSymptoms', 'diagnosisResults'));
    }
}