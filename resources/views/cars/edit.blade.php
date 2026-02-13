<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Edit Car') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <form method="POST" action="{{ url('/cars/' . $car->id) }}" class="space-y-6" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Form Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div class="col-span-2">
                                <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Car Name</label>
                                <input type="text" name="name" id="name" value="{{ $car->name }}"
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all"
                                    required>
                            </div>

                            <!-- Image -->
                            <div class="col-span-2">
                                <label for="image" class="block text-sm font-bold text-slate-700 mb-2">Car Image</label>
                                @if($car->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('images/' . $car->image) }}" alt="{{ $car->name }}" class="w-32 h-32 object-cover rounded-lg">
                                    </div>
                                @endif
                                <input type="file" name="image" id="image" 
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all">
                            </div>

                            <!-- Brand -->
                            <div>
                                <label for="brand" class="block text-sm font-bold text-slate-700 mb-2">Brand</label>
                                <input type="text" name="brand" id="brand" value="{{ $car->brand }}"
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all"
                                    required>
                            </div>

                            <!-- Plate Number -->
                            <div>
                                <label for="plate_number" class="block text-sm font-bold text-slate-700 mb-2">License Plate</label>
                                <input type="text" name="plate_number" id="plate_number" value="{{ $car->plate_number }}"
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all"
                                    required>
                            </div>

                            <!-- Price -->
                            <div>
                                <label for="price_per_day" class="block text-sm font-bold text-slate-700 mb-2">Price per Day (Rp)</label>
                                <input type="number" name="price_per_day" id="price_per_day" value="{{ $car->price_per_day }}"
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all"
                                    required>
                            </div>

                            <!-- Transmission -->
                            <div>
                                <label for="transmission" class="block text-sm font-bold text-slate-700 mb-2">Transmission</label>
                                <select name="transmission" id="transmission" class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all">
                                    <option value="manual" {{ $car->transmission == 'manual' ? 'selected' : '' }}>Manual</option>
                                    <option value="auto" {{ $car->transmission == 'auto' ? 'selected' : '' }}>Automatic</option>
                                </select>
                            </div>

                            <!-- Seats -->
                            <div>
                                <label for="seats" class="block text-sm font-bold text-slate-700 mb-2">Seats</label>
                                <input type="number" name="seats" id="seats" value="{{ $car->seats }}"
                                    class="w-full rounded-xl border-slate-200 focus:border-brand-500 focus:ring-brand-500 shadow-sm transition-all"
                                    required>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-slate-100">
                            <a href="{{ url('/cars') }}" class="px-6 py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50 transition-all">
                                Cancel
                            </a>
                            <button type="submit" class="px-8 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 shadow-lg shadow-brand-500/20 active:scale-95 transition-all">
                                Update Car
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
