@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- ===== HEADER ===== -->
    <div>
        <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
        <p class="text-sm text-gray-500">Ringkasan aktivitas inventori</p>
    </div>

    <!-- ===== STAT CARDS ===== -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- TOTAL ITEM -->
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Total Barang</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $totalItems }}
            </h2>
        </div>

        <!-- TOTAL MASUK -->
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Total Barang Masuk</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $totalIn }}
            </h2>
        </div>

        <!-- TOTAL KELUAR -->
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500">Total Barang Keluar</p>
            <h2 class="text-3xl font-bold text-red-600 mt-2">
                {{ $totalOut }}
            </h2>
        </div>

    </div>

    <!-- ===== CHART CARD ===== -->
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            Grafik Barang Keluar per Bulan
        </h2>

        <!-- WAJIB ADA HEIGHT -->
        <div style="height:320px;">
            <canvas id="transactionChart"></canvas>
        </div>
    </div>

</div>

<!-- ===== CHART JS ===== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const rawData = @json($transactionsPerMonth);

    const monthNames = [
        '', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
    ];

    const labels = rawData.map(r => monthNames[r.month]);
    const totals = rawData.map(r => r.total);

    const ctx = document.getElementById('transactionChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Barang Keluar',
                data: totals,
                backgroundColor: '#ef4444'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});
</script>
@endsection
