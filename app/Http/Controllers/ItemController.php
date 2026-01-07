<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['category', 'supplier'])->get();
        return view('items.index', compact('items'));
    }

    public function pdf()
    {
        $items = Item::with(['category', 'supplier'])->get();

        activity()
            ->causedBy(auth()->user())
            ->log('Mencetak PDF daftar barang');

        return Pdf::loadView('items.pdf', compact('items'))
            ->setPaper('A4', 'portrait')
            ->download('daftar-barang.pdf');
    }

    public function create()
    {
        return view('items.create', [
            'categories' => Category::all(),
            'suppliers'  => Supplier::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'        => 'required|string|max:100',
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
            'description' => 'nullable|string'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item = Item::create(collect($data)->except('stock')->toArray());

        if ($data['stock'] > 0) {
            StockMovement::create([
                'item_id'  => $item->id,
                'type'     => 'IN',
                'quantity' => $data['stock'],
            ]);
        }

        activity()
            ->causedBy(auth()->user())
            ->performedOn($item)
            ->log('Menambahkan barang: ' . $item->name);

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Item $item)
    {
        return view('items.edit', [
            'item'       => $item,
            'categories' => Category::all(),
            'suppliers'  => Supplier::all(),
        ]);
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'code'        => 'required|string|max:100',
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:2048',
            'description' => 'nullable|string'
        ]);

        if ($request->hasFile('image')) {
            if ($item->image) {
                \Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($item)
            ->log('Mengubah barang: ' . $item->name);

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(Item $item)
    {
        if ($item->image) {
            \Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        activity()
            ->causedBy(auth()->user())
            ->performedOn($item)
            ->log('Menghapus barang: ' . $item->name);

        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus');
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }
}
