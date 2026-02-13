<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-display font-bold text-2xl text-slate-800 leading-tight">
                {{ __('My Bookings') }}
            </h2>
            <a href="{{ url('/cars') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-700 active:bg-brand-900 focus:outline-none focus:border-brand-900 focus:ring ring-brand-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg shadow-brand-500/20">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Book a Car
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                @if($bookings->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-20 h-20 bg-brand-50 text-brand-300 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-display font-bold text-slate-900 mb-2">No Bookings Yet</h3>
                        <p class="text-slate-500 mb-8 max-w-sm mx-auto">You haven't made any bookings yet. Browse our fleet and find your perfect ride today.</p>
                        <a href="{{ url('/cars') }}" class="inline-flex items-center px-6 py-3 bg-white border border-slate-200 rounded-xl font-semibold text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-all">
                            Browse Fleet
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100">
                                    <th class="p-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Car Info</th>
                                    <th class="p-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Customer</th>
                                    <th class="p-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Duration</th>
                                    <th class="p-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Total Price</th>
                                    <th class="p-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th class="p-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($bookings as $booking)
                                <tr class="group hover:bg-slate-50/50 transition-colors">
                                    <td class="p-6">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 bg-gradient-to-br from-brand-100 to-brand-50 rounded-lg flex items-center justify-center text-brand-600 mr-4 font-bold text-lg">
                                                {{ substr($booking->car->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900">{{ $booking->car->name }}</div>
                                                <div class="text-xs text-slate-500">{{ $booking->car->brand ?? 'Brand' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6 text-sm font-medium text-slate-700">
                                        {{ $booking->user->name }}
                                    </td>
                                    <td class="p-6">
                                        <div class="text-sm font-medium text-slate-900">
                                            {{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }}
                                        </div>
                                        <div class="text-xs text-slate-500">
                                            to {{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}
                                        </div>
                                    </td>
                                    <td class="p-6 text-sm font-bold text-slate-900 font-display">
                                        Rp {{ number_format($booking->total_price) }}
                                    </td>
                                    <td class="p-6">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                            @if($booking->status === 'active')
                                                bg-emerald-100 text-emerald-700 border border-emerald-200
                                            @elseif($booking->status === 'finished')
                                                bg-blue-100 text-blue-700 border border-blue-200
                                            @elseif($booking->status === 'pending')
                                                bg-amber-100 text-amber-700 border border-amber-200
                                            @elseif($booking->status === 'cancel')
                                                bg-red-100 text-red-700 border border-red-200
                                            @else
                                                bg-gray-100 text-gray-700
                                            @endif">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="p-6 text-right">
                                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="#" class="p-2 text-slate-400 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-all" title="View Details">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
