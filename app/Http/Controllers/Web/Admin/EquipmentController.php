<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampingEquipment;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class EquipmentController extends Controller
{
    public function index()
    {
        return view('admin.equipments.index', [
            'equipments' => CampingEquipment::with('category')->get()
        ]);
    }

    public function create()
    {
        return view('admin.equipments.create', [
            'categories' => Category::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price_per_day' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('equipments', 'public');
        }

        $data['slug'] = Str::slug($data['name']);

        CampingEquipment::create($data);

        return redirect()->route('admin.equipments.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }


    public function edit($id)
    {
        return view('admin.equipments.edit', [
            'equipment' => CampingEquipment::findOrFail($id),
            'categories' => Category::all()
        ]);
    }

    public function update(Request $request, CampingEquipment $equipment)
    {
        $data = $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'price_per_day' => 'required',
            'stock' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($equipment->image) {
                Storage::disk('public')->delete($equipment->image);
            }

            $data['image'] = $request->file('image')
                ->store('equipments', 'public');
        }

        $data['slug'] = Str::slug($data['name']);

        $equipment->update($data);

        return redirect()->route('admin.equipments.index')
            ->with('success', 'Alat berhasil diperbarui');
    }


    public function destroy($id)
    {
        CampingEquipment::findOrFail($id)->delete();

        return back();
    }
}
