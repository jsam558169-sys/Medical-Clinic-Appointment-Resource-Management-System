<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Room;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // 1. View all appointments
    public function index()
    {
        // 'with' prevents the N+1 query problem by eagerly loading the relationships
        $appointments = Appointment::with(['patient', 'doctor', 'room'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('start_time')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    // 2. Show the booking form
    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::where('status', '!=', 'On Leave')->get(); // Only show available doctors
        $rooms = Room::all();

        return view('appointments.create', compact('patients', 'doctors', 'rooms'));
    }

    // 3. Save the appointment (with conflict check & fee calculation)
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'room_id' => 'nullable|exists:rooms,id',
            'appointment_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'consultation_type' => 'required|in:regular,specialized',
            'additional_charges' => 'nullable|numeric|min:0'
        ]);

        // Check for Doctor Schedule Conflicts
        $hasConflict = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('status', '!=', 'Cancelled') // Cancelled appointments don't cause conflicts
            ->where(function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('start_time', '<', $request->end_time)
                        ->where('end_time', '>', $request->start_time);
                });
            })->exists();

        if ($hasConflict) {
            // We now redirect back to the form with an error instead of returning JSON
            return back()->withErrors(['conflict' => 'Schedule conflict: The doctor is already booked for this time slot.'])->withInput();
        }

        // Calculate the Fee
        $doctor = Doctor::findOrFail($request->doctor_id);
        $baseFee = $request->consultation_type === 'specialized' ? $doctor->specialized_rate : $doctor->regular_rate;
        $totalFee = $baseFee + ($request->additional_charges ?? 0);

        // Save the Appointment
        Appointment::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'room_id' => $request->room_id,
            'appointment_date' => $request->appointment_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'Pending',
            'total_fee' => $totalFee
        ]);

        // Redirect to the index page with a success message
        return redirect()->route('appointments.index')->with('success', 'Appointment successfully booked!');
    }

    // Show the specific appointment details and resource logging form
    public function show(Appointment $appointment)
    {
        // Load the appointment relationships, including the items used
        $appointment->load(['patient', 'doctor', 'room', 'items']);
        // Only fetch inventory items that actually have stock left
        $inventories = \App\Models\Inventory::where('stock_level', '>', 0)->get();

        return view('appointments.show', compact('appointment', 'inventories'));
    }

    // 4. Show the edit form (This was missing in your code)
    public function edit(Appointment $appointment)
    {
        return view('appointments.edit', compact('appointment'));
    }

    // 5. Update appointment status
    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:Pending,Confirmed,Ongoing,Completed,Cancelled'
        ]);

        $appointment->update(['status' => $request->status]);

        return redirect()->route('appointments.index')->with('success', 'Appointment status updated to ' . $request->status . '!');
    }

    // Log resources used during the appointment
    public function consumeResources(Request $request, $appointmentId)
    {
        $request->validate([
            'inventory_id' => 'required|exists:inventories,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $inventoryItem = \App\Models\Inventory::findOrFail($request->inventory_id);

        // REQUIREMENT: Ensure enough materials are available
        if ($inventoryItem->stock_level < $request->quantity) {
            return back()->withErrors(['error' => 'Not enough stock! Only ' . $inventoryItem->stock_level . ' left for ' . $inventoryItem->item_name]);
        }

        $appointment = Appointment::findOrFail($appointmentId);

        // Attach the item to the appointment
        $appointment->items()->attach($request->inventory_id, ['quantity' => $request->quantity]);

        // Deduct from main inventory stock
        $inventoryItem->decrement('stock_level', $request->quantity);

        return back()->with('success', $request->quantity . 'x ' . $inventoryItem->item_name . ' logged successfully!');
    }
}
