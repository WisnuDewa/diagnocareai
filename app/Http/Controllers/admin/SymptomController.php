<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Symptom;
use Illuminate\Http\Request;

class SymptomController extends Controller
{
    public function index() {
        $search = request("search");
        $symptoms = Symptom::where("name","like","%". $search ."%")->latest()->paginate(10);

        return view("admin.contents.symptom", compact("symptoms"));
    }

    public function create() {
        return view("admin.contents.symptom-create");
    }

    public function store(Request $request) {
        $request->validate([
            "name"=> "required|string",
            "description"=> "required|string",
        ]);

        $data = $request->all();
        
        Symptom::create($data);

        return redirect()->route("admin-symptom.index")->with("success","Data gejala berhasil dibuat");
    }

    public function edit(Symptom $symptom) {
        return view("admin.contents.symptom-edit", compact("symptom"));
    }

    public function update(Request $request, Symptom $symptom) {
        $request->validate([
            "name" => 'required|string|unique:symptoms,name,' . $symptom->id,
            "description" => "required|string",
        ]);

        $data = $request->all();
        $symptom->update($data);

        return redirect()->route("admin-symptom.index")->with("success","Data gejala berhasil diperbarui");
    }

    public function destroy(Symptom $symptom) {
        $symptom->delete();
        
        return redirect()->route("admin-symptom.index")->with("success","Data gejala berhasil dihapus");
    }
}