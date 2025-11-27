<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index()
    {
        // Mengambil data penjualan, urutkan dari yang terbaru + Pagination
        $penjualan = Penjualan::with('pelanggan')
                    ->latest('TanggalPenjualan')
                    ->paginate(10); // Menampilkan 10 data per halaman

        return view('riwayat.index', compact('penjualan'));
    }

    public function show($id)
    {
        // Method ini dipanggil via AJAX untuk isi Modal Detail
        $transaksi = Penjualan::with(['pelanggan', 'detail.produk'])
                    ->findOrFail($id);
                    
        return response()->json($transaksi);
    }
}