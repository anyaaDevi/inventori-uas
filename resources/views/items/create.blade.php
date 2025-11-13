@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Barang</h2>

    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Kode Barang</label>
        <input type="text" name="code" class="form-control mb-2">

        <label>Nama Barang</label>
        <input type="text" name="name" class="form-control mb-2">

        <label>Kategori</label>
        <select name="category_id" class="form-control mb-2">
            @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>

        <label>Supplier</label>
        <select name="supplier_id" class="form-control mb-2">
            @foreach($suppliers as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
            @endforeach
        </select>

        <label>Stock</label>
        <input type="number" name="stock" class="form-control mb-2">

        <label>Gambar</label>
        <input type="file" name="image" class="form-control mb-2">

        <button class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
