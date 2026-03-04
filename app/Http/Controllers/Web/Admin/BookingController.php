<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CampingEquipment;

class BookingController extends Controller
{
    public function index()
    {
        return view('admin.bookings.index', [
            'bookings' => Booking::with('user')->latest()->get()
        ]);
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back();
        }

        $equipment = CampingEquipment::find($booking->equipment_id);

        if (!$equipment || $equipment->stock < $booking->quantity) {
            return back()->withErrors('Stok tidak mencukupi');
        }

        $equipment->decrement('stock', $booking->quantity);

        $booking->update([
            'status' => 'approved'
        ]);

        return back()->with('success', 'Booking disetujui');
    }

    public function reject(Booking $booking)
    {
        $booking->update([
            'status' => 'rejected'
        ]);

        return back();
    }
}
