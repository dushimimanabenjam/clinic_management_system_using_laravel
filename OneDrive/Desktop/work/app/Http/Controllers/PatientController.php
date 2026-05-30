<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $patients = Patient::when($request->search, function ($query, $search) {
            $query->where('id', $search)
                ->orWhere('name', 'like', "%{$search}%");
        })->get();

        return view('patient.index', compact('patients'));
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function create()
    {
        return view('patient.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone_number' => 'required',
        ]);

        Patient::create($request->only(['name', 'phone_number']));

        return redirect()->route('patient.index')->with('success', 'Patient created successfully.');
    }

    public function edit(Patient $patient)
    {
        return view('patient.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name' => 'required',
            'phone_number' => 'required',
        ]);

        $patient->update($request->only(['name', 'phone_number']));

        return redirect()->route('patient.index')->with('success', 'Patient updated successfully.');
    }

    public function confirmDelete(Patient $patient)
    {
        return view('patient.delete', compact('patient'));
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patient.index')->with('success', 'Patient deleted successfully.');
    }
}
