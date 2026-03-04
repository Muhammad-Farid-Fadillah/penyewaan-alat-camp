<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // ✅ DI SINI SAJA
use Carbon\Carbon;

use App\Models\Booking;
use App\Models\CampingEquipment;

class BookingController extends Controller
{
    /**
     * Riwayat booking user
     */
    public function index()
    {
        return view('pages.bookings.index', [
            'bookings' => Booking::where('user_id', auth()->id())
                ->latest()
                ->get()
        ]);
    }

    /**
     * Form booking
     */
    public function create(CampingEquipment $equipment)
    {
        return view('pages.bookings.create', [
            'equipment' => $equipment
        ]);
    }

    /**
     * Simpan booking
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => 'required|exists:camping_equipments,id',
            'start_date'   => 'required|date|after_or_equal:today',
            'end_date'     => 'required|date|after:start_date',
            'quantity'     => 'required|integer|min:1',
        ]);

        $equipment = CampingEquipment::findOrFail($data['equipment_id']);

        if ($equipment->stock < $data['quantity']) {
            return back()->withErrors('Stok tidak mencukupi');
        }

        $days = Carbon::parse($data['start_date'])
            ->diffInDays(Carbon::parse($data['end_date']));

        $total = $equipment->price_per_day * $data['quantity'] * $days;

        DB::transaction(function () use ($equipment, $data, $total) {

            Booking::create([
                'user_id'        => auth()->id(),
                'equipment_id'   => $equipment->id,
                'equipment_name' => $equipment->name,
                'price'          => $equipment->price_per_day,
                'quantity'       => $data['quantity'],
                'start_date'     => $data['start_date'],
                'end_date'       => $data['end_date'],
                'total_price'    => $total,
                'status'         => 'pending',
            ]);

            $equipment->decrement('stock', $data['quantity']);
        });

        return redirect()->route('user.bookings.index')
            ->with('success', 'Booking berhasil dibuat');
    }
}
