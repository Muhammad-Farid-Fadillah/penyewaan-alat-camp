<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\CampingEquipment;

class BookingController extends Controller
{
    /**
     * Menampilkan riwayat booking user
     */
    public function index()
    {
        return Booking::where('user_id', auth()->id())
            ->with(['details.equipment'])
            ->latest()
            ->get();
    }

    /**
     * Membuat booking baru
     */
    public function store(Request $request)
    {
        // 1. Validasi request
        $data = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
            'items'      => 'required|array|min:1',
            'items.*.equipment_id' => 'required|exists:camping_equipments,id',
            'items.*.quantity'     => 'required|integer|min:1'
        ]);

        // 2. Hitung durasi (hari)
        $startDate = Carbon::parse($data['start_date']);
        $endDate   = Carbon::parse($data['end_date']);
        $days      = $startDate->diffInDays($endDate) + 1;

        DB::beginTransaction();

        try {
            $totalPrice = 0;

            // 3. Buat booking utama
            $booking = Booking::create([
                'user_id'     => auth()->id(),
                'start_date'  => $data['start_date'],
                'end_date'    => $data['end_date'],
                'total_price'=> 0, // update setelah loop
                'status'      => 'pending'
            ]);

            // 4. Loop item booking
            foreach ($data['items'] as $item) {

                $equipment = CampingEquipment::lockForUpdate()
                    ->findOrFail($item['equipment_id']);

                // 5. Validasi stok
                if ($equipment->stock < $item['quantity']) {
                    throw new \Exception("Stok {$equipment->name} tidak mencukupi");
                }

                $subtotal = $equipment->price_per_day
                            * $item['quantity']
                            * $days;

                // 6. Simpan detail booking
                BookingDetail::create([
                    'booking_id'            => $booking->id,
                    'camping_equipment_id'  => $equipment->id,
                    'quantity'              => $item['quantity'],
                    'price'                 => $equipment->price_per_day
                ]);

                $totalPrice += $subtotal;
            }

            // 7. Update total harga
            $booking->update([
                'total_price' => $totalPrice
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Booking berhasil dibuat',
                'booking' => $booking->load('details.equipment')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Booking gagal',
                'error'   => $e->getMessage()
            ], 422);
        }
    }
}
