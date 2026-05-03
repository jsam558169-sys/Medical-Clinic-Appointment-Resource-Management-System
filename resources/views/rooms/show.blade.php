@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('rooms.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Treatment Rooms
        </a>
    </div>

    @php
    $occupancy = $currentAppointments->count();
    $capacity = $room->max_capacity ?? 1;
    $isFull = $occupancy >= $capacity;
    $pct = $capacity > 0 ? round(($occupancy / $capacity) * 100) : 0;
    $barColor = $pct >= 100 ? 'bg-red-500' : ($pct >= 75 ? 'bg-yellow-400' : 'bg-green-500');
    $barWidth = min($pct, 100) . '%';
    @endphp

    {{-- Room Header Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $room->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Max capacity: <span class="font-semibold text-gray-700">{{ $capacity }} patients</span></p>
            </div>
            <div class="flex items-center gap-3">
                @if($isFull)
                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">Full</span>
                @elseif($occupancy > 0)
                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">In Use</span>
                @else
                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                @endif
                <a href="{{ route('rooms.edit', $room->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    Edit Room
                </a>
            </div>
        </div>

        {{-- Occupancy Bar --}}
        <div class="mt-5">
            <div class="flex justify-between text-sm text-gray-600 mb-1">
                <span>Current Occupancy</span>
                <span class="font-semibold">{{ $occupancy }} / {{ $capacity }}</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="{{ $barColor }} h-3 rounded-full transition-all" style="width: {{ $barWidth }}"></div>
            </div>
            <p class="text-xs text-gray-400 mt-1">{{ $pct }}% occupied — based on <span class="font-medium">Ongoing</span> appointments</p>
        </div>
    </div>

    {{-- Current Patients Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <h3 class="text-base font-semibold text-gray-800">Patients Currently in This Room</h3>
            <span class="ml-auto text-xs font-semibold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">
                {{ $occupancy }} Ongoing
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Patient Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Doctor</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Appt. Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($currentAppointments as $appt)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                            {{ $appt->patient->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $appt->patient->contact_number ?? '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $cat = $appt->patient->category ?? null; @endphp
                            @if($cat)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $cat === 'Senior'  ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $cat === 'PWD'     ? 'bg-orange-100 text-orange-800' : '' }}
                                    {{ $cat === 'Child'   ? 'bg-green-100 text-green-800'  : '' }}
                                    {{ $cat === 'Regular' ? 'bg-gray-100 text-gray-700'    : '' }}">
                                {{ $cat }}
                            </span>
                            @else
                            <span class="text-gray-400 text-sm">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $appt->doctor->name ?? '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}
                            <span class="text-gray-400 text-xs ml-1">
                                {{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                            No patients with an <span class="font-semibold">Ongoing</span> appointment are currently in this room.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection