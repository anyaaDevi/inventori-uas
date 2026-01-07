@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Dashboard User</h1>

<div class="grid grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-xl shadow">
        <p class="text-gray-500 text-sm">Total Barang</p>
        <p class="text-3xl font-bold">{{ $totalItems }}</p>
    </div>

    <div class="bg-green-50 p-6 rounded-xl shadow">
        <p class="text-gray-500 text-sm">Total Barang Masuk</p>
        <p class="text-3xl font-bold text-green-600">{{ $totalIn }}</p>
    </div>

    <div class="bg-red-50 p-6 rounded-xl shadow">
        <p class="text-gray-500 text-sm">Total Barang Keluar</p>
        <p class="text-3xl font-bold text-red-600">{{ $totalOut }}</p>
    </div>
</div>
@endsection