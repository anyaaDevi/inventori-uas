@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-800">Daftar Barang</h1>
        <a href="{{ route('items.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Tambah Barang
        </a>
    </div>
    
    <a href="{{ route('items.pdf') }}" class="inline-flex items-center px-4 py-2 mb-4 bg-gray-900 text-white rounded hover:bg-gray-700">
            🖨️ Print PDF
    </a>

    <!-- Table Card -->
    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left">Kode</th>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Kategori</th>
                    <th class="px-6 py-3 text-left">Supplier</th>
                    <th class="px-6 py-3 text-center">Stok</th>
                    <th class="px-6 py-3 text-center">Gambar</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($items as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $item->code }}</td>
                    <td class="px-6 py-4 font-medium">{{ $item->name }}</td>
                    <td class="px-6 py-4">{{ $item->category->name }}</td>
                    <td class="px-6 py-4">{{ $item->supplier->name }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                            {{ $item->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($item->image)
                            <img src="{{ asset('storage/'.$item->image) }}"
                                 class="w-14 h-14 object-cover rounded-lg mx-auto">
                        @else
                            <span class="text-gray-400 text-xs">No Image</span>
                        @endif
                    </td>
                    <!-- FORM BARANG KELUAR -->
                    <td class="px-6 py-4 text-center space-y-2">

                        <form action="{{ route('stock.out') }}" method="POST"
                            class="flex gap-2 justify-center">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <input type="number" name="quantity" min="1" max="{{ $item->stock }}"
                                class="w-20 border rounded px-2 py-1 text-sm" required>
                            <button class="bg-red-600 text-white px-3 py-1 rounded text-xs">
                                Keluar
                            </button>
                        </form>

                        <div class="space-x-2">
                            <a href="{{ route('items.edit', $item->id) }}"
                            class="text-blue-600 hover:underline text-sm">Edit</a>

                            <form action="{{ route('items.destroy', $item->id) }}"
                                method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:underline text-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-400">
                        Belum ada data barang
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
