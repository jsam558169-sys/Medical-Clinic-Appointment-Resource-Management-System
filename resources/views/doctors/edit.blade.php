@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('doctors.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Doctor Manager
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Edit Doctor: {{ $doctor->name }}</h2>
            <p class="text-sm text-gray-500 mt-1">Update the medical professional's details and availability.</p>
        </div>

        @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 m-6 mb-0">
            <div class="flex">
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Please fix the following errors:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('doctors.update', $doctor->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Doctor's Name <span class="text-red-500">*</span></label>
                    <div class="mt-1 flex rounded-md shadow-sm">
                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                            Dr.
                        </span>
                        <input type="text" name="name" value="{{ $doctor->name }}" required class="flex-1 block w-full rounded-none rounded-r-md border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Specialization <span class="text-red-500">*</span></label>
                    <input type="text" name="specialization" value="{{ $doctor->specialization }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Clinic Schedule</label>
                    <select name="clinic_schedule" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-white">
                        <option value="" disabled {{ empty($doctor->clinic_schedule) ? 'selected' : '' }}>Select a schedule...</option>

                        <optgroup label="Standard Full Days">
                            <option value="Mon-Wed-Fri 9AM-5PM" {{ $doctor->clinic_schedule == 'Mon-Wed-Fri 9AM-5PM' ? 'selected' : '' }}>Mon-Wed-Fri 9AM-5PM</option>
                            <option value="Tue-Thu-Sat 9AM-5PM" {{ $doctor->clinic_schedule == 'Tue-Thu-Sat 9AM-5PM' ? 'selected' : '' }}>Tue-Thu-Sat 9AM-5PM</option>
                            <option value="Mon-Fri 8AM-5PM" {{ $doctor->clinic_schedule == 'Mon-Fri 8AM-5PM' ? 'selected' : '' }}>Mon-Fri 8AM-5PM</option>
                            <option value="Mon-Fri 9AM-6PM" {{ $doctor->clinic_schedule == 'Mon-Fri 9AM-6PM' ? 'selected' : '' }}>Mon-Fri 9AM-6PM</option>
                        </optgroup>

                        <optgroup label="Morning Shifts">
                            <option value="Mon-Wed-Fri 8AM-12PM" {{ $doctor->clinic_schedule == 'Mon-Wed-Fri 8AM-12PM' ? 'selected' : '' }}>Mon-Wed-Fri 8AM-12PM</option>
                            <option value="Tue-Thu-Sat 8AM-12PM" {{ $doctor->clinic_schedule == 'Tue-Thu-Sat 8AM-12PM' ? 'selected' : '' }}>Tue-Thu-Sat 8AM-12PM</option>
                            <option value="Mon-Fri 8AM-12PM" {{ $doctor->clinic_schedule == 'Mon-Fri 8AM-12PM' ? 'selected' : '' }}>Mon-Fri 8AM-12PM</option>
                            <option value="Sat-Sun 8AM-12PM" {{ $doctor->clinic_schedule == 'Sat-Sun 8AM-12PM' ? 'selected' : '' }}>Sat-Sun 8AM-12PM</option>
                        </optgroup>

                        <optgroup label="Afternoon & Evening Shifts">
                            <option value="Mon-Wed-Fri 1PM-5PM" {{ $doctor->clinic_schedule == 'Mon-Wed-Fri 1PM-5PM' ? 'selected' : '' }}>Mon-Wed-Fri 1PM-5PM</option>
                            <option value="Tue-Thu-Sat 1PM-5PM" {{ $doctor->clinic_schedule == 'Tue-Thu-Sat 1PM-5PM' ? 'selected' : '' }}>Tue-Thu-Sat 1PM-5PM</option>
                            <option value="Mon-Fri 1PM-5PM" {{ $doctor->clinic_schedule == 'Mon-Fri 1PM-5PM' ? 'selected' : '' }}>Mon-Fri 1PM-5PM</option>
                            <option value="Mon-Fri 5PM-9PM" {{ $doctor->clinic_schedule == 'Mon-Fri 5PM-9PM' ? 'selected' : '' }}>Mon-Fri 5PM-9PM</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Regular Checkup Rate <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">₱</span>
                        </div>
                        <input type="number" step="0.01" name="regular_rate" value="{{ $doctor->regular_rate }}" required class="pl-7 block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Specialized Consultation Rate <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">₱</span>
                        </div>
                        <input type="number" step="0.01" name="specialized_rate" value="{{ $doctor->specialized_rate }}" required class="pl-7 block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Current Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-white">
                        <option value="Available" {{ $doctor->status == 'Available' ? 'selected' : '' }}>Available</option>
                        <option value="On Leave" {{ $doctor->status == 'On Leave' ? 'selected' : '' }}>On Leave</option>
                        <option value="Fully Booked" {{ $doctor->status == 'Fully Booked' ? 'selected' : '' }}>Fully Booked</option>
                    </select>
                </div>
            </div>

            <div class="mt-8 pt-5 border-t border-gray-200 flex items-center justify-end gap-3">
                <a href="{{ route('doctors.index') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Update Doctor
                </button>
            </div>
        </form>
    </div>
</div>
@endsection