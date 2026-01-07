<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'item_id'  => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = Item::findOrFail($request->item_id);

        // VALIDASI STOK
        $stockIn = StockMovement::where('item_id', $item->id)
            ->where('type', 'IN')
            ->sum('quantity');

        $stockOut = StockMovement::where('item_id', $item->id)
            ->where('type', 'OUT')
            ->sum('quantity');

        $currentStock = $stockIn - $stockOut;

        if ($currentStock < $request->quantity) {
            return response()->json([
                'message' => 'Stok tidak mencukupi',
                'stok_tersedia' => $currentStock
            ], 422);
        }

        // SIMPAN TRANSAKSI
        StockMovement::create([
            'item_id'  => $item->id,
            'type'     => 'OUT',
            'quantity' => $request->quantity,
            'user_id'  => auth()->id()
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil',
            'item' => $item->name,
            'sisa_stok' => $item->stock
        ]);
    }
}
