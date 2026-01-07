<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockTransactionController extends Controller
{
    public function storeOut(Request $request)
    {
        $request->validate([
            'item_id'  => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($item->stock < $request->quantity) {
            return back()->withErrors('Stok tidak mencukupi');
        }

        $movement = StockMovement::create([
            'item_id'  => $item->id,
            'type'     => 'OUT',
            'quantity' => $request->quantity,
            'user_id'  => auth()->id()
        ]);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($item)
            ->withProperties([
                'quantity' => $request->quantity,
                'type' => 'OUT'
            ])
            ->log("Transaksi barang keluar");

        return back()->with('success', 'Barang berhasil dikeluarkan');
    }
}
