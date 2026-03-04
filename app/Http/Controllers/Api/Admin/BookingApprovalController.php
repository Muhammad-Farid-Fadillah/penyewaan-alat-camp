<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Booking;
use App\Models\CampingEquipment;

class BookingApprovalController extends Controller
{
    /**
     * Approve booking dan kurangi stok
     */
    public function approve($id)
    {
        DB::beginTransaction();

        try {
            $booking = Booking::with('details')->lockForUpdate()->findOrFail($id);

            // Cegah approve ganda
            if ($booking->status !== 'pending') {
                return response()->json([
                    'message' => 'Booking sudah diproses'
                ], 422);
            }

            // Kurangi stok tiap alat
            foreach ($booking->details as $detail) {

                $equipment = CampingEquipment::lockForUpdate()
                    ->findOrFail($detail->camping_equipment_id);

                if ($equipment->stock < $detail->quantity) {
                    throw new \Exception("Stok {$equipment->name} tidak mencukupi");
                }

                $equipment->decrement('stock', $detail->quantity);
            }

            $booking->update([
                'status' => 'approved'
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Booking berhasil disetujui'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => 'Gagal approve booking',
                'error'   => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Tolak booking
     */
    public function reject($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return response()->json([
                'message' => 'Booking sudah diproses'
            ], 422);
        }

        $booking->update([
            'status' => 'rejected'
        ]);

        return response()->json([
            'message' => 'Booking berhasil ditolak'
        ]);
    }
}
