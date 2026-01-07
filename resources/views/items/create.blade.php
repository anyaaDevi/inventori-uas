@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">

    <h2 class="text-xl font-semibold mb-6">Tambah Barang</h2>

    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="text-sm text-gray-600">Kode Barang</label>
            <input name="code" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
        </div>

        <div>
            <label class="text-sm text-gray-600">Nama Barang</label>
            <input name="name" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm">Kategori</label>
                <select name="category_id" class="w-full border rounded-lg px-4 py-2">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm">Supplier</label>
                <select name="supplier_id" class="w-full border rounded-lg px-4 py-2">
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="text-sm">Stok Awal</label>
            <input type="number" name="stock" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div>
            <label class="text-sm text-gray-600">Harga</label>
            <input type="number"
                name="price"
                min="0"
                step="0.01"
                class="w-full border rounded-lg px-4 py-2"
                required>
        </div>

        <div>
            <label class="text-sm">Gambar Produk</label>
            <input type="file" name="image" class="w-full border rounded-lg px-4 py-2">
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('items.index') }}" class="px-4 py-2 border rounded-lg">Batal</a>
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                Simpan
            </button>
        </div>
    </form>

</div>
@endsection
