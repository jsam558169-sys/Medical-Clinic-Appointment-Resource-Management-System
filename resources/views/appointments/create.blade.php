@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 flex items-center gap-1 w-max transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Appointment Desk
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-900">Book an Appointment</h2>
            <p class="text-sm text-gray-500 mt-1">Schedule a consultation between a patient and a doctor in a specific room.</p>
        </div>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 p-4 m-6 mb-0 rounded-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-red-800">Booking Failed:</h3>
                    <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('appointments.store') }}" method="POST" class="p-6 sm:p-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Select Patient <span class="text-red-500">*</span></label>
                    <select name="patient_id" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white py-2.5 transition-colors">
                        <option value="">-- Choose a Patient --</option>
                        @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} ({{ $patient->category }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 border-t border-gray-100 pt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Select Doctor <span class="text-red-500">*</span></label>
                    <select name="doctor_id" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white py-2.5 transition-colors">
                        <option value="">-- Choose a Doctor --</option>
                        @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                            Dr. {{ $doctor->name }} ({{ $doctor->specialization }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                    <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white py-2.5 transition-colors">
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Assign Room <span class="text-red-500">*</span></label>
                    <select name="room_id" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white py-2.5 transition-colors">
                        <option value="">-- Choose a Room --</option>
                        @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                            {{ $room->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Start Time <span class="text-red-500">*</span></label>
                    <input type="time" name="start_time" value="{{ old('start_time') }}" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white py-2.5 transition-colors">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">End Time <span class="text-red-500">*</span></label>
                    <input type="time" name="end_time" value="{{ old('end_time') }}" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white py-2.5 transition-colors">
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Consultation Type <span class="text-red-500">*</span></label>
                    <select name="consultation_type" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white py-2.5 transition-colors">
                        <option value="regular">Regular Checkup</option>
                        <option value="specialized">Specialized Consultation</option>
                    </select>
                </div>

                <div class="border-t border-gray-100 pt-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Additional Service Charges <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-medium">₱</span>
                        </div>
                        <input type="number" step="0.01" name="additional_charges" value="{{ old('additional_charges', '0.00') }}" class="pl-8 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-50 focus:bg-white py-2.5 transition-colors">
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-200 flex items-center justify-end gap-3">
                <a href="{{ route('appointments.index') }}" class="px-5 py-2.5 border border-gray-300 rounded-lg shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Book Appointment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection