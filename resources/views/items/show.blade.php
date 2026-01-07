@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Detail Barang</h1>
        <a href="{{ route('items.index') }}"
           class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300">
            ← Kembali
        </a>
    </div>

    <!-- CARD DETAIL -->
    <div class="bg-white rounded-xl shadow p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- IMAGE -->
        <div class="flex justify-center">
            <img
                src="{{ $item->image ? asset('storage/'.$item->image) : 'https://via.placeholder.com/300' }}"
                class="w-64 h-64 object-cover rounded-lg shadow">
        </div>

        <!-- INFO -->
        <div class="md:col-span-2 space-y-4">
            <h2 class="text-xl font-bold">{{ $item->name }}</h2>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Kode Barang</p>
                    <p class="font-medium">{{ $item->code }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Kategori</p>
                    <p class="font-medium">{{ $item->category->name }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Supplier</p>
                    <p class="font-medium">{{ $item->supplier->name }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Harga</p>
                    <p class="font-medium">Rp {{ number_format($item->price,0,',','.') }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Stok Saat Ini</p>
                    <span class="px-3 py-1 text-sm rounded-full
                        {{ $item->stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                        {{ $item->stock }}
                    </span>
                </div>
            </div>

            <div>
                <p class="text-gray-500">Deskripsi</p>
                <p class="text-sm">{{ $item->description ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- FORM BARANG KELUAR -->
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Transaksi Barang Keluar</h3>

        <form action="{{ route('stock.out') }}" method="POST" class="flex items-end gap-4">
            @csrf

            <input type="hidden" name="item_id" value="{{ $item->id }}">

            <div>
                <label class="text-sm text-gray-600">Jumlah</label>
                <input type="number" name="quantity" min="1"
                       class="w-32 border rounded-lg px-3 py-2"
                       required>
            </div>

            <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                Keluarkan
            </button>
        </form>

        @error('quantity')
            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

</div>
@endsection
