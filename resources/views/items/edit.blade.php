@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Barang</h2>

    <form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Kode Barang</label>
        <input type="text" name="code" value="{{ old('code', $item->code) }}" class="form-control mb-2">

        <label>Nama Barang</label>
        <input type="text" name="name" value="{{ old('name', $item->name) }}" class="form-control mb-2">

        <label>Kategori</label>
        <select name="category_id" class="form-control mb-2">
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ $item->category_id == $c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>

        <label>Supplier</label>
        <select name="supplier_id" class="form-control mb-2">
            @foreach($suppliers as $s)
                <option value="{{ $s->id }}" {{ $item->supplier_id == $s->id ? 'selected' : '' }}>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>

        <label>Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $item->stock) }}" class="form-control mb-2">

        <label>Gambar</label>
        <input type="file" name="image" class="form-control mb-2">

        @if($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" width="100" class="mt-2 mb-2">
        @endif

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
