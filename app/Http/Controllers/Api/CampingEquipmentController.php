<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\CampingEquipment;
use App\Models\Category;

class CampingEquipmentController extends Controller
{
    /**
     * PUBLIC
     * Menampilkan semua alat camping
     */
    public function index()
    {
        return CampingEquipment::with('category')
            ->latest()
            ->get();
    }

    /**
     * PUBLIC
     * Detail alat berdasarkan slug
     */
    public function show(string $slug)
    {
        return CampingEquipment::with('category')
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /**
     * ADMIN
     * Menambahkan alat camping
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string|max:150',
            'description'   => 'nullable|string',
            'price_per_day' => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'image'         => 'nullable|string'
        ]);

        $data['slug'] = Str::slug($data['name']);

        return response()->json(
            CampingEquipment::create($data),
            201
        );
    }

    /**
     * ADMIN
     * Update alat camping
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $equipment = CampingEquipment::findOrFail($id);

        $data = $request->validate([
            'category_id'   => 'sometimes|exists:categories,id',
            'name'          => 'sometimes|string|max:150',
            'description'   => 'nullable|string',
            'price_per_day' => 'sometimes|numeric|min:0',
            'stock'         => 'sometimes|integer|min:0',
            'image'         => 'nullable|string'
        ]);

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $equipment->update($data);

        return response()->json($equipment);
    }

    /**
     * ADMIN
     * Hapus alat camping
     */
    public function destroy($id)
    {
        $this->authorizeAdmin();

        CampingEquipment::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Alat camping berhasil dihapus'
        ]);
    }

    /**
     * Helper authorization admin
     */
    private function authorizeAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }
}
