<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * PUBLIC
     * List kategori
     */
    public function index()
    {
        return Category::latest()->get();
    }

    /**
     * ADMIN
     * Tambah kategori
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $data['slug'] = Str::slug($data['name']);

        return response()->json(
            Category::create($data),
            201
        );
    }

    /**
     * ADMIN
     * Update kategori
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100'
        ]);

        $data['slug'] = Str::slug($data['name']);

        $category->update($data);

        return response()->json($category);
    }

    /**
     * ADMIN
     * Hapus kategori
     */
    public function destroy($id)
    {
        $this->authorizeAdmin();

        Category::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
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
