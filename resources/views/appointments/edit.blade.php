@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 flex items-center gap-1 w-max transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Appointment Desk
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Update Appointment Status</h2>
        </div>

        <div class="p-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-100 grid grid-cols-2 md:grid-cols-4 gap-6">
            <div>
                <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">Patient</p>
                <p class="text-base font-bold text-gray-900">{{ $appointment->patient->name }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">Doctor</p>
                <p class="text-base font-bold text-gray-900">Dr. {{ $appointment->doctor->name }}</p>
            </div>
            <div>
                <p class="text-xs font-bold text-indigo-600 uppercase tracking-wider mb-1">Location</p>
                <p class="text-base font-bold text-gray-900 flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    {{ $appointment->room->name ?? 'Unassigned' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">Date</p>
                <p class="text-base font-bold text-gray-900">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</p>
            </div>
        </div>

        <form action="{{ route('appointments.update', $appointment->id) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')

            <div class="max-w-md">
                <label class="block text-sm font-bold text-gray-700 mb-2">Change Current Status</label>
                <select name="status" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white transition-colors text-base py-2.5">
                    <option value="Pending" {{ $appointment->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Confirmed" {{ $appointment->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="Ongoing" {{ $appointment->status == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="Completed" {{ $appointment->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="Cancelled" {{ $appointment->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <p class="mt-2 text-xs text-gray-500">Updating the status will reflect immediately on the Command Center.</p>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    Save Changes
                </button>
                <a href="{{ route('appointments.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection