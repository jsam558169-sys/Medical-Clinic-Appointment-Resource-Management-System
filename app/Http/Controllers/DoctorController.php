<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // 1. List all doctors
    public function index()
    {
        $doctors = Doctor::all();
        return view('doctors.index', compact('doctors'));
    }

    // 2. Show the Add Doctor Form
    public function create()
    {
        return view('doctors.create');
    }

    // 3. Store the New Doctor Data
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'clinic_schedule' => 'nullable|string|max:255',
            'regular_rate' => 'required|numeric|min:0',
            'specialized_rate' => 'required|numeric|min:0',
            'status' => 'required|in:Available,On Leave,Fully Booked',
        ]);

        Doctor::create($request->all());

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully!');
    }

    // 4. Show the Edit Form
    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    // 5. Update the Doctor Data
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'clinic_schedule' => 'nullable|string|max:255',
            'regular_rate' => 'required|numeric|min:0',
            'specialized_rate' => 'required|numeric|min:0',
            'status' => 'required|in:Available,On Leave,Fully Booked',
        ]);

        $doctor->update($request->all());

        return redirect()->route('doctors.index')->with('success', 'Doctor details updated!');
    }
}
