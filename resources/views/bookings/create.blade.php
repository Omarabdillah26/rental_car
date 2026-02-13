<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Book Vehicle') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <!-- Car Summary Header -->
                    <div class="flex items-center gap-6 mb-8 pb-8 border-b border-slate-100">
                        <div class="w-24 h-24 bg-gradient-to-br from-brand-100 to-brand-50 rounded-2xl flex items-center justify-center text-brand-600">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 19H5V5h14v14z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-brand-600 uppercase tracking-wider mb-1">Selected Vehicle</div>
                            <h3 class="text-3xl font-display font-bold text-slate-900">{{ $car->name }}</h3>
                            <p class="text-slate-500 mt-1">Daily Rate: <span class="text-slate-900 font-bold">Rp {{ number_format($car->price_per_day ?? 0) }}</span></p>
                        </div>
                    </div>

                    <form action="{{ route('bookings.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="car_id" value="{{ $car->id }}">

                        <!-- Form Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Customer Name -->
                            <div class="col-span-2">
                                <label for="customer_name" class="block text-sm font-bold text-slate-700 mb-2">Full Name</label>
                                <input type="text" name="customer_name" id="customer_name" 
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all"
                                    placeholder="Enter your full name" required>
                            </div>

                            <!-- Start Date -->
                            <div>
                                <label for="start_date" class="block text-sm font-bold text-slate-700 mb-2">Pick-up Date</label>
                                <input type="date" name="start_date" id="start_date"
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all"
                                    required>
                            </div>

                            <!-- End Date -->
                            <div>
                                <label for="end_date" class="block text-sm font-bold text-slate-700 mb-2">Return Date</label>
                                <input type="date" name="end_date" id="end_date"
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all"
                                    required>
                            </div>
                        </div>

                        <!-- Summary / Total (Placeholder for JS logic) -->
                        <div class="mt-8 bg-slate-50 rounded-xl p-6 border border-slate-100">
                            <div class="flex items-center gap-3 text-slate-600">
                                <svg class="w-5 h-5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-sm">Total price will be calculated upon confirmation.</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-slate-100">
                            <a href="{{ url()->previous() }}" class="px-6 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition-all">
                                Cancel
                            </a>
                            <button type="submit" class="px-8 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 shadow-lg shadow-brand-500/20 active:scale-95 transition-all">
                                Confirm Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
