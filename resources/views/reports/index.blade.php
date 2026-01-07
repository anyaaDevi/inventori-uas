@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <h1 class="text-2xl font-semibold">📊 Laporan Keuangan</h1>

    <!-- FILTER -->
    <form method="GET" class="flex gap-4 bg-white p-4 rounded-xl shadow">
        <div>
            <label class="text-sm">Dari</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                   class="border rounded px-3 py-2">
        </div>

        <div>
            <label class="text-sm">Sampai</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                   class="border rounded px-3 py-2">
        </div>

        <div class="flex items-end gap-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                Filter
            </button>

            <a href="{{ route('reports.pdf', request()->all()) }}"
               class="bg-gray-700 text-white px-4 py-2 rounded-lg">
                PDF
            </a>
        </div>
    </form>

    <!-- SUMMARY -->
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-green-100 p-4 rounded-xl">
            <p class="text-sm">Pendapatan</p>
            <p class="text-xl font-bold text-green-700">
                Rp {{ number_format($income,0,',','.') }}
            </p>
        </div>

        <div class="bg-red-100 p-4 rounded-xl">
            <p class="text-sm">Pengeluaran</p>
            <p class="text-xl font-bold text-red-700">
                Rp {{ number_format($expense,0,',','.') }}
            </p>
        </div>

        <div class="bg-blue-100 p-4 rounded-xl">
            <p class="text-sm">Laba Bersih</p>
            <p class="text-xl font-bold text-blue-700">
                Rp {{ number_format($income - $expense,0,',','.') }}
            </p>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Barang</th>
                    <th class="px-6 py-3">Tipe</th>
                    <th class="px-6 py-3 text-right">Qty</th>
                    <th class="px-6 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($transactions as $t)
                <tr>
                    <td class="px-6 py-3">{{ $t->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-3">{{ $t->item->name ?? '-' }}</td>
                    <td class="px-6 py-3">
                        <span class="{{ $t->type === 'OUT' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $t->type }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-right">{{ $t->quantity }}</td>
                    <td class="px-6 py-3 text-right">
                        Rp {{ number_format($t->quantity * ($t->item->price ?? 0),0,',','.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
