@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900 flex items-center gap-3 tracking-tight">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                Clinic Command Center
            </h2>
            <p class="mt-1 text-sm text-gray-500">Here is a quick overview of what is happening at the clinic today.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center justify-between transition-all duration-200 hover:shadow-md hover:border-blue-300">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Patients</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $totalPatients }}</p>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-50 to-white rounded-xl shadow-sm border border-red-100 p-6 flex items-center justify-between transition-all duration-200 hover:shadow-md hover:border-red-300">
            <div>
                <h3 class="text-sm font-semibold text-red-800 uppercase tracking-wider mb-1">Pending Actions</h3>
                <p class="text-3xl font-bold text-red-600 flex items-baseline gap-1">
                    {{ $pendingAppointmentsCount }} <span class="text-sm font-medium text-red-400">Appts</span>
                </p>
            </div>
            <div class="p-3 bg-red-100 text-red-600 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-50 to-white rounded-xl shadow-sm border border-green-100 p-6 flex items-center justify-between transition-all duration-200 hover:shadow-md hover:border-green-300">
            <div>
                <h3 class="text-sm font-semibold text-green-800 uppercase tracking-wider mb-1">Today's Revenue</h3>
                <p class="text-3xl font-bold text-green-600">
                    <span class="text-2xl">₱</span>{{ number_format($todaysRevenue, 2) }}
                </p>
            </div>
            <div class="p-3 bg-green-100 text-green-600 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">Today's Itinerary</h3>
                    <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">View All</a>
                </div>

                <div class="overflow-x-auto flex-1">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-white">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Time</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Patient</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Doctor & Room</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($todaysAppointments as $appointment)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                    {{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $appointment->patient->name }}</div>
                                    <div class="text-xs text-gray-500 capitalize">{{ $appointment->consultation_type }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">Dr. {{ $appointment->doctor->name }}</div>
                                    <div class="text-xs font-medium text-indigo-600 flex items-center gap-1 mt-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        {{ $appointment->room->name ?? 'Room Pending' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @php
                                    $statusClass = match(strtolower($appointment->status)) {
                                    'completed' => 'bg-green-100 text-green-800 border-green-200',
                                    'pending', 'scheduled' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                    'in progress' => 'bg-orange-100 text-orange-800 border-orange-200',
                                    default => 'bg-gray-100 text-gray-800 border-gray-200',
                                    };
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $statusClass }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <p class="text-sm text-gray-500 font-medium">No appointments scheduled for today.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden h-full">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <h3 class="text-lg font-bold text-gray-800">Inventory Alerts</h3>
                    </div>
                    @if($lowStockItems->count() > 0)
                    <span class="bg-red-100 text-red-800 text-xs font-bold px-2.5 py-0.5 rounded-full">{{ $lowStockItems->count() }}</span>
                    @endif
                </div>

                <div class="p-6">
                    @if($lowStockItems->count() > 0)
                    <ul class="space-y-4">
                        @foreach($lowStockItems as $item)
                        <li class="p-4 rounded-lg border {{ $item->stock_level == 0 ? 'border-red-200 bg-red-50' : 'border-orange-200 bg-orange-50' }} transition-transform hover:-translate-y-0.5">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-gray-800">{{ $item->item_name }}</p>
                                    <p class="text-xs font-medium mt-1 {{ $item->stock_level == 0 ? 'text-red-600' : 'text-orange-600' }}">
                                        {{ $item->stock_level == 0 ? 'Critically Out of Stock' : 'Running Low' }}
                                    </p>
                                </div>
                                <div class="text-2xl font-black {{ $item->stock_level == 0 ? 'text-red-400' : 'text-orange-400' }}">
                                    {{ $item->stock_level }}
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>

                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <a href="{{ route('inventories.index') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150">
                            Manage Inventory &rarr;
                        </a>
                    </div>

                    @else
                    <div class="flex flex-col items-center justify-center py-10 text-center h-full">
                        <div class="p-4 bg-green-50 rounded-full mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-green-800 font-bold">All Clear</p>
                        <p class="text-sm text-green-600 mt-1">Medical supplies are adequately stocked.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection