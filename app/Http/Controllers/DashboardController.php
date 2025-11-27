<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Pendapatan semua penjualan
        $totalPendapatan = Penjualan::sum('TotalHarga');

        // 2. Jumlah produk terjual
        $totalProdukTerjual = DetailPenjualan::sum('JumlahProduk');

        // 3. Riwayat transaksi hari ini
        $transaksiHariIni = Penjualan::with('pelanggan')
                            ->whereDate('TanggalPenjualan', Carbon::today())
                            ->latest('TanggalPenjualan')
                            ->get();

        // 4. Data Diagram 7 hari terakhir
        $chartData = Penjualan::select(
                        DB::raw('DATE(TanggalPenjualan) as date'), 
                        DB::raw('SUM(TotalHarga) as total')
                     )
                     ->where('TanggalPenjualan', '>=', Carbon::now()->subDays(7))
                     ->groupBy('date')
                     ->orderBy('date', 'ASC')
                     ->get();

        $chartLabels = $chartData->pluck('date');
        $chartValues = $chartData->pluck('total');

        return view('dashboard', compact(
            'totalPendapatan', 
            'totalProdukTerjual', 
            'transaksiHariIni',
            'chartLabels',
            'chartValues'
        ));
    }
}
