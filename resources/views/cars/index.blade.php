<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-display font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Our Fleet') }}
            </h2>
            @auth
            <a href="{{ url('/cars/create') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-700 active:bg-brand-900 focus:outline-none focus:border-brand-900 focus:ring ring-brand-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg shadow-brand-500/20">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Add New Car
            </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($cars as $car)
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <!-- Image Placeholder / Car Header -->
                    <div class="h-48 bg-gradient-to-br from-slate-100 to-slate-200 relative overflow-hidden">
                        @if($car->image)
                            <img src="{{ asset('images/' . $car->image) }}" alt="{{ $car->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                        <div class="absolute inset-0 flex items-center justify-center text-slate-300">
                             <svg class="w-20 h-20 group-hover:scale-110 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 19H5V5h14v14z"></path>
                            </svg>
                        </div>
                        @endif
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-brand-600 shadow-sm border border-slate-100">
                            {{ $car->brand }}
                        </div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/50 to-transparent text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                             <p class="font-display font-medium text-sm">{{ $car->plate_number }}</p>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-display font-bold text-slate-900 mb-1 group-hover:text-brand-600 transition-colors">{{ $car->name }}</h3>
                                <div class="flex items-center gap-2">
                                     <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($car->status === 'available')
                                            bg-emerald-100 text-emerald-800
                                        @else
                                            bg-slate-100 text-slate-800
                                        @endif">
                                        {{ ucfirst($car->status ?? 'available') }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-brand-600">Rp {{ number_format($car->price_per_day) }}</div>
                                <div class="text-xs text-slate-500">/ day</div>
                            </div>
                        </div>

                        <!-- Specs Grid -->
                        <div class="grid grid-cols-2 gap-4 mb-6 pt-4 border-t border-slate-50">
                            <div class="flex items-center gap-2 text-sm text-slate-600">
                                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                                </svg>
                                {{ ucfirst($car->transmission ?? 'Manual') }}
                            </div>
                            <div class="flex items-center gap-2 text-sm text-slate-600">
                                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                {{ $car->seats ?? 4 }} Seats
                            </div>
                        </div>

                        <div class="flex gap-3">
                            @auth
                                @if($car->status === 'available')
                                    <a href="{{ url('/bookings/create?car_id=' . $car->id) }}" class="flex-1 flex items-center justify-center px-4 py-2 bg-brand-600 text-white rounded-xl font-semibold text-sm hover:bg-brand-700 transition-colors shadow-lg shadow-brand-500/20">
                                        Rent Now
                                    </a>
                                @else
                                    <button disabled class="flex-1 flex items-center justify-center px-4 py-2 bg-slate-100 text-slate-400 rounded-xl font-semibold text-sm cursor-not-allowed">
                                        Unavailable
                                    </button>
                                @endif
                                
                                <div class="flex gap-2">
                                     <a href="{{ url('/cars/' . $car->id . '/edit') }}" class="flex items-center justify-center w-10 h-10 bg-slate-50 text-slate-600 border border-slate-200 rounded-xl hover:bg-white hover:text-brand-600 hover:border-brand-200 transition-all" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ url('/cars/' . $car->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex items-center justify-center w-10 h-10 bg-slate-50 text-slate-600 border border-slate-200 rounded-xl hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-all" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <div class="w-20 h-20 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 19H5V5h14v14z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-display font-bold text-slate-900 mb-2">No Cars Available</h3>
                    <p class="text-slate-500 mb-8 max-w-sm mx-auto">There are no cars in the fleet yet.</p>
                    @auth
                    <a href="{{ url('/cars/create') }}" class="inline-flex items-center px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 transition-all">
                        Add First Car
                    </a>
                    @endauth
                </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
