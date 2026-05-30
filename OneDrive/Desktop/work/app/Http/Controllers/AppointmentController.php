<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::when($request->search, function ($query, $search) {
            $query->where('id', $search)
                ->orWhere('patient_name', 'like', "%{$search}%");
        })->get();

        return view('appointment.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        return view('appointments.show', compact('appointment'));
    }

    public function create()
    {
        return view('appointment.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
        ]);

        Appointment::create($request->only(['patient_id', 'doctor_id', 'appointment_date']));

        return redirect()->route('appointment.index')->with('success', 'Appointment created successfully.');
    }

    public function edit(Appointment $appointment)
    {
        return view('appointment.edit', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
        ]);

        $appointment->update($request->only(['patient_id', 'doctor_id', 'appointment_date']));

        return redirect()->route('appointment.index')->with('success', 'Appointment updated successfully.');
    }

    public function confirmDelete(Appointment $appointment)
    {
        return view('appointment.confirm-delete', compact('appointment'));
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointment.index')->with('success', 'Appointment deleted successfully.');
    }
}
