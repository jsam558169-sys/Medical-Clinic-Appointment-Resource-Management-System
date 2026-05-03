<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // 1. View Directory with Appointment Counts
    public function index()
    {
        // withCount('appointments') automatically creates an 'appointments_count' property
        $patients = Patient::withCount('appointments')->get();
        return view('patients.index', compact('patients'));
    }

    // 2. Show the Registration Form
    public function create()
    {
        return view('patients.create');
    }

    // 3. Store the New Patient Data
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'contact_number' => 'required|string|max:20',
            'category' => 'required|string',
            'allergies' => 'nullable|string',
            'medical_notes' => 'nullable|string',
        ]);

        Patient::create($request->all());

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully!');
    }

    // 4. Show the Edit Form
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    // 5. Update the Patient Data
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'contact_number' => 'required|string|max:20',
            'category' => 'required|string',
            'allergies' => 'nullable|string',
            'medical_notes' => 'nullable|string',
        ]);

        $patient->update($request->all());

        return redirect()->route('patients.index')->with('success', 'Patient profile updated!');
    }
}
