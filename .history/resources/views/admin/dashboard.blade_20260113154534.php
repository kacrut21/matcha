@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-blue-500">
        <p class="text-xs text-gray-400 font-bold uppercase">Omset Hari Ini</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($salesToday, 0, ',', '.') }}</h3>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-red-500">
        <p class="text-xs text-gray-400 font-bold uppercase">Biaya Hari Ini</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($expenseToday, 0, ',', '.') }}</h3>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-green-500">
        <p class="text-xs text-gray-400 font-bold uppercase">Profit Hari Ini</p>
        <h3 class="text-2xl font-bold text-green-600 mt-1">Rp {{ number_format($profitToday, 0, ',', '.') }}</h3>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-purple-500">
        <p class="text-xs text-gray-400 font-bold uppercase">Total Menu</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalMenus }} Item</h3>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold text-gray-700 mb-4">Grafik 7 Hari Terakhir</h3>
    <div class="relative h-80 w-full">
        <canvas id="revenueChart"></canvas>
    </div>
</div>

<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($dates) !!}, // Data Tanggal dari Controller
            datasets: [
                {
                    label: 'Pemasukan',
                    data: {!! json_encode($salesData) !!}, // Data Penjualan
                    backgroundColor: 'rgba(59, 130, 246, 0.5)', // Biru
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                },
                {
                    label: 'Pengeluaran',
                    data: {!! json_encode($expenseData) !!}, // Data Pengeluaran
                    backgroundColor: 'rgba(239, 68, 68, 0.5)', // Merah
                    borderColor: 'rgba(239, 68, 68, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [2, 4] }
                },
                x: {
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endsection
