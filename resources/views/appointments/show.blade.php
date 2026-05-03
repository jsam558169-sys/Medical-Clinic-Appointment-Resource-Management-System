@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 flex items-center gap-1 w-max transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Appointment Desk
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Appointment Summary
            </h2>
            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                {{ $appointment->status }}
            </span>
        </div>

        <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-6 text-sm">
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Patient</span>
                <strong class="text-gray-900 text-base">{{ $appointment->patient->name }}</strong>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Doctor</span>
                <strong class="text-gray-900 text-base">Dr. {{ $appointment->doctor->name }}</strong>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Room</span>
                <strong class="text-indigo-600 text-base flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m3-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    {{ $appointment->room->name ?? 'Unassigned' }}
                </strong>
            </div>
            <div>
                <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Schedule</span>
                <strong class="text-gray-900 text-base">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</strong>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg shadow-sm flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <strong class="font-medium">{{ session('success') }}</strong>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg shadow-sm flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
        </svg>
        <strong class="font-medium">{{ $errors->first() }}</strong>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-indigo-100 bg-indigo-50">
                    <h3 class="font-bold text-indigo-900 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Log Used Medical Supplies
                    </h3>
                </div>
                <form action="{{ route('appointments.consume', $appointment->id) }}" method="POST" class="p-6">
                    @csrf

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Select Item Used</label>
                        <select name="inventory_id" required class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors bg-gray-50 focus:bg-white">
                            <option value="">-- Choose Item --</option>
                            @foreach($inventories as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->item_name }} ({{ $item->stock_level }} left)
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" required class="block w-32 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors bg-gray-50 focus:bg-white text-center font-bold">
                    </div>

                    <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        Log Usage to Appointment
                    </button>
                </form>
            </div>
        </div>

        <div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden h-full flex flex-col">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800">Supplies Consumed</h3>
                    <span class="bg-gray-200 text-gray-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $appointment->items->count() }} Items</span>
                </div>
                <div class="p-6 flex-1">
                    @if($appointment->items->count() > 0)
                    <ul class="space-y-3">
                        @foreach($appointment->items as $usedItem)
                        <li class="flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg shadow-sm hover:border-gray-300 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="bg-gray-50 p-2 rounded-md border border-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </div>
                                <span class="font-bold text-gray-800">{{ $usedItem->item_name }}</span>
                            </div>
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-sm font-bold rounded-md border border-indigo-100">
                                {{ $usedItem->pivot->quantity }}x
                            </span>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <div class="flex flex-col items-center justify-center py-10 text-center h-full">
                        <div class="p-3 bg-gray-50 rounded-full mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-600">No resources have been logged yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection