<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Disease;
use App\Models\Rule;
use App\Models\Symptom;
use Illuminate\Http\Request;

class DiseaseController extends Controller
{
    public function index() {
        $search = request("search");

        $diseases = Disease::where('name', 'like', "%$search%")->latest()->paginate(10);

        return view('admin.contents.disease', [
            'diseases' => $diseases
        ]);
    }

    public function create() {
        $symptoms = Symptom::get();
        return view('admin.contents.disease-create', compact('symptoms'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|unique:diseases,name',
            'description' => 'required|string',
            'treatment_recommendation' => 'required|string',
            'symptoms' => 'required|array',
            'confidence_level' => 'required'
        ]);

        $required_symptoms = array_map('intval', $request->symptoms);

        $disease = Disease::create($request->all());
        $disease->rules()->create([
            'disease_id' => $disease->id,
            'required_symptoms' => $required_symptoms,
            'confidence_level' => $request->confidence_level,
        ]);

        return redirect()->route('admin-disease.index')->with('success', 'Data penyakit berhasil ditambahkan');
    }

    public function edit(Disease $disease) {
        $symptoms = Symptom::get();
        $selected_symptoms = Rule::where('disease_id', $disease->id)->pluck('required_symptoms')->first();

        $disease->first();

        return view('admin.contents.disease-edit', [
            'disease' => $disease,
            'symptoms'=> $symptoms,
            'selected_symptoms' => $selected_symptoms,
        ]);
    }

    public function update(Request $request, Disease $disease) {
        $request->validate([
            'name' => 'required|string|unique:diseases,name,' . $disease->id,
            'description' => 'required|string',
            'treatment_recommendation' => 'required|string',
            'symptoms' => 'required|array',
            'confidence_level' => 'required'
        ]);

        $required_symptoms = array_map('intval', $request->symptoms);

        $disease->update($request->all());
        $disease->rules()->update([
            'disease_id' => $disease->id,
            'required_symptoms' => $required_symptoms,
            'confidence_level' => $request->confidence_level,
        ]);

        return redirect()->route('admin-disease.index')->with('success', 'Data penyakit berhasil ditambahkan');
    }

    public function destroy(Disease $disease) {
        $disease->delete();

        return redirect()->route('admin-disease.index')->with('success','Data berhasil dihapus');
    }
}