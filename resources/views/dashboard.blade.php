@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-bold text-white">Dashboard Overview</h2>
            <p class="text-gray-400 mt-1">Selamat datang kembali, Admin.</p>
        </div>
        <div class="glass px-4 py-2 rounded-lg text-sm text-purple-300">
            {{ now()->format('l, d F Y') }}
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glass p-6 rounded-2xl relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-500/20 rounded-full blur-xl group-hover:bg-purple-500/30 transition-all"></div>
            <div class="relative z-10">
                <p class="text-gray-400 text-sm font-medium">Total Pendapatan</p>
                <h3 class="text-3xl font-bold text-white mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                <div class="mt-4 flex items-center text-green-400 text-sm">
                    <i class="fas fa-arrow-up mr-1"></i>
                    <span>Semua waktu</span>
                </div>
            </div>
        </div>

        <div class="glass p-6 rounded-2xl relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/20 rounded-full blur-xl group-hover:bg-blue-500/30 transition-all"></div>
            <div class="relative z-10">
                <p class="text-gray-400 text-sm font-medium">Produk Terjual</p>
                <h3 class="text-3xl font-bold text-white mt-2">{{ $totalProdukTerjual }} <span class="text-lg text-gray-500">Items</span></h3>
                <div class="mt-4 flex items-center text-blue-400 text-sm">
                    <i class="fas fa-box mr-1"></i>
                    <span>Akumulasi stok keluar</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="glass p-6 rounded-2xl lg:col-span-1 h-full">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <i class="fas fa-receipt text-purple-400"></i> Transaksi Hari Ini
            </h3>
            <div class="overflow-y-auto max-h-[300px] pr-2 space-y-3 custom-scrollbar">
                @forelse($transaksiHariIni as $transaksi)
                <div class="p-3 rounded-xl bg-white/5 border border-white/5 hover:bg-white/10 transition-colors">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-white font-semibold">Order #{{ $transaksi->PenjualanID }}</p>
                            <p class="text-xs text-gray-400">{{ $transaksi->pelanggan->NamaPelanggan ?? 'Umum' }}</p>
                        </div>
                        <span class="text-purple-300 font-bold text-sm">Rp {{ number_format($transaksi->TotalHarga, 0, ',', '.') }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-500 py-8">
                    Belum ada transaksi hari ini.
                </div>
                @endforelse
            </div>
        </div>

        <div class="glass p-6 rounded-2xl lg:col-span-2">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                <i class="fas fa-chart-line text-pink-400"></i> Statistik 7 Hari Terakhir
            </h3>
            <div class="relative h-[300px] w-full">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($chartValues) !!},
                borderColor: '#c084fc', // purple-400
                backgroundColor: 'rgba(192, 132, 252, 0.1)',
                borderWidth: 2,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#c084fc',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#9ca3af' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af' }
                }
            }
        }
    });
</script>
@endsection