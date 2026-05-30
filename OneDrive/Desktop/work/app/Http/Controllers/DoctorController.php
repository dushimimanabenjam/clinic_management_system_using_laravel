<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $doctors = Doctor::when($request->search, function ($query, $search) {
            $query->where('id', $search)
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('specialization', 'like', "%{$search}%");
        })->get();

        return view('doctor.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'specialization' => 'required',
        ]);

        Doctor::create($request->only(['name', 'specialization']));

        return redirect()->route('doctor.index')->with('success', 'Doctor created successfully.');
    }

    public function show(Doctor $doctor)
    {
        return view('doctor.show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctor.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required',
            'specialization' => 'required',
        ]);

        $doctor->update($request->only(['name', 'specialization']));

        return redirect()->route('doctor.index')->with('success', 'Doctor updated successfully.');
    }

    public function confirmDelete(Doctor $doctor)
    {
        return view('doctor.delete', compact('doctor'));
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('doctor.index')->with('success', 'Doctor deleted successfully.');
    }
}
