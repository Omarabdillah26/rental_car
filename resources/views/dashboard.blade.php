<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Welcome Message -->
            <div class="bg-gradient-to-r from-brand-600 to-brand-800 rounded-3xl p-8 text-white shadow-xl shadow-brand-500/20 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="flex items-center justify-between relative z-10">
                    <div>
                        <h1 class="font-display text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
                        <p class="text-brand-100 text-lg">Ready to explore our premium collection?</p>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Cars -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-4 rounded-2xl bg-brand-50 text-brand-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-slate-500">Total Cars</p>
                            <p class="text-2xl font-bold text-slate-900 font-display">{{ \App\Models\Car::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Available Cars -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-4 rounded-2xl bg-accent-50 text-accent-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-slate-500">Available</p>
                            <p class="text-2xl font-bold text-slate-900 font-display">{{ \App\Models\Car::where('status', 'available')->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Active Bookings -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-4 rounded-2xl bg-indigo-50 text-indigo-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11M9 11h6"></path>
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-slate-500">Active Bookings</p>
                            <p class="text-2xl font-bold text-slate-900 font-display">{{ \App\Models\Booking::where('status', 'active')->orWhere('status', 'pending')->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="p-4 rounded-2xl bg-amber-50 text-amber-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <div class="ml-5">
                            <p class="text-sm font-medium text-slate-500">Monthly Revenue</p>
                            <p class="text-2xl font-bold text-slate-900 font-display">${{ \App\Models\Booking::whereMonth('created_at', now()->month)->sum('total_price') ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Quick Actions -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 h-full">
                    <h3 class="text-xl font-display font-bold text-slate-900 mb-6">Quick Actions</h3>
                    <div class="space-y-4">
                        <a href="{{ url('/cars') }}" class="group flex items-center p-4 bg-slate-50 rounded-2xl hover:bg-brand-50 transition-all border border-transparent hover:border-brand-100">
                            <div class="p-3 rounded-xl bg-white text-brand-600 shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-bold text-slate-900">Browse Cars</h4>
                                <p class="text-sm text-slate-500">Explore our premium collection</p>
                            </div>
                            <svg class="w-5 h-5 ml-auto text-slate-400 group-hover:text-brand-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>

                        <a href="{{ url('/bookings') }}" class="group flex items-center p-4 bg-slate-50 rounded-2xl hover:bg-brand-50 transition-all border border-transparent hover:border-brand-100">
                            <div class="p-3 rounded-xl bg-white text-indigo-600 shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10a2 2 0 002 2h4a2 2 0 002-2V11M9 11h6"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="font-bold text-slate-900">View Bookings</h4>
                                <p class="text-sm text-slate-500">Manage your reservations</p>
                            </div>
                            <svg class="w-5 h-5 ml-auto text-slate-400 group-hover:text-brand-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 h-full">
                    <h3 class="text-xl font-display font-bold text-slate-900 mb-6">Recent Activity</h3>
                    <div class="space-y-4">
                        @php
                            $recentBookings = \App\Models\Booking::with(['car', 'user'])->latest()->take(4)->get();
                        @endphp

                        @forelse($recentBookings as $booking)
                            <div class="flex items-center p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm text-brand-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                                <div class="ml-4 flex-1 min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">
                                        {{ $booking->car->name ?? 'Unknown Car' }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ $booking->start_date->format('M j') }} - {{ $booking->end_date->format('M j') }}
                                    </p>
                                </div>
                                <div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                        @if($booking->status === 'active')
                                            bg-emerald-100 text-emerald-700
                                        @elseif($booking->status === 'finished')
                                            bg-blue-100 text-blue-700
                                        @elseif($booking->status === 'pending')
                                            bg-amber-100 text-amber-700
                                        @elseif($booking->status === 'cancel')
                                            bg-red-100 text-red-700
                                        @else
                                            bg-gray-100 text-gray-700
                                        @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <p class="text-slate-500 font-medium">No recent bookings</p>
                            </div>
                        @endforelse
                    </div>

                    @if($recentBookings->count() > 0)
                        <div class="mt-8 text-center">
                            <a href="{{ url('/bookings') }}" class="inline-flex items-center text-brand-600 hover:text-brand-700 font-bold text-sm">
                                View Full History
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
