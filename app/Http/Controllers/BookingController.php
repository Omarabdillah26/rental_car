<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $carId = $request->query('car_id');
        $car = Car::findOrFail($carId);
        return view('bookings.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $car = Car::findOrFail($request->car_id);

        // Check availability
        $isBooked = Booking::where('car_id', $car->id)
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($request) {
                // If existing booking starts within requested range
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                // Or existing booking ends within requested range
                ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                // Or existing booking covers the requested range entirely
                ->orWhere(function($sub) use ($request) {
                    $sub->where('start_date', '<', $request->start_date)
                        ->where('end_date', '>', $request->end_date);
                });
            })->exists();

        if ($isBooked) {
             return back()->with('error', 'Mobil tidak tersedia pada tanggal tersebut.');
        }

        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate = \Carbon\Carbon::parse($request->end_date);
        $days = $startDate->diffInDays($endDate) + 1; // Inclusive days

        $totalPrice = $days * $car->price_per_day;

        Booking::create([
            'user_id' => auth()->id(),
            'car_id' => $car->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $days,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibuat!');
    }

    public function index()
    {
        $bookings = Booking::with(['car', 'user'])->where('user_id', auth()->id())->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

}
