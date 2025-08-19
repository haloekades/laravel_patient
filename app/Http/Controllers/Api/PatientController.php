<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index()
    {
        return Patient::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'registration_number' => 'required|unique:patients,registration_number',
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date',
        ]);

        $patient = Patient::create($request->all());

        return response()->json($patient, 201);
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);
        return response()->json($patient);
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $validated = $request->validate([
            'registration_number' => 'sometimes|string|max:20|unique:patients,registration_number,' . $patient->id,
            'name' => 'sometimes|string|max:100',
            'birth_date' => 'sometimes|date',
        ]);

        $patient->update($validated);

        return response()->json($patient);
    }

    public function delete($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
