<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Inventory;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 1. KPIs
        $totalPatients = Patient::count();
        $pendingAppointmentsCount = Appointment::where('status', 'Pending')->count();
        $todaysRevenue = Appointment::whereDate('appointment_date', $today)
            ->where('status', 'Completed')
            ->sum('total_fee');

        // 2. Action Alerts (Low Stock)
        $lowStockItems = Inventory::where('stock_level', '<=', 20)->get();

        // 3. Today's Itinerary
        $todaysAppointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', $today)
            ->orderBy('start_time', 'asc')
            ->get();

        return view('dashboard', compact(
            'totalPatients',
            'pendingAppointmentsCount',
            'todaysRevenue',
            'lowStockItems',
            'todaysAppointments'
        ));
    }
}
