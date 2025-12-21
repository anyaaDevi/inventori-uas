<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemApiController extends Controller
{
    // GET /api/produk
    public function index()
    {
        return response()->json([
            'status' => true,
            'message' => 'Data produk berhasil diambil',
            'data' => Item::all()
        ], 200);
    }

    // POST /api/produk
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string',
            'price' => 'required|integer',
            'stock' => 'required|integer'
        ]);

        $item = Item::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Produk berhasil ditambahkan',
            'data' => $item
        ], 201);
    }

    // DELETE /api/produk/{id}
    public function destroy($id)
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Produk tidak ditemukan',
                'data' => null
            ], 404);
        }

        $item->delete();

        return response()->json([
            'status' => true,
            'message' => 'Produk berhasil dihapus',
            'data' => null
        ], 200);
    }
}
