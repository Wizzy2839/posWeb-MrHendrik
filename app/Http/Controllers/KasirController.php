<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KasirController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        $pelanggan = Pelanggan::all();
        
        return view('kasir.index', compact('produk', 'pelanggan'));
    }

    public function store(Request $request)
        {
            // Validasi
            $request->validate([
                'cart' => 'required|array',
                'total_bayar' => 'required|numeric',
                'pelanggan_id' => 'nullable',
                'metode_pembayaran' => 'required|string' // Pastikan ini ada
            ]);

            try {
                DB::beginTransaction();

                // 1. Simpan ke Tabel Penjualan
                $penjualan = new Penjualan();
                $penjualan->TanggalPenjualan = Carbon::now();
                $penjualan->TotalHarga = $request->total_bayar;
                $penjualan->PelangganID = $request->pelanggan_id;
                
                // --- BAGIAN INI YANG MENYIMPAN PAYMENT ---
                // Kita ubah value "cash" menjadi "Tunai" agar rapi di database
                $payment = $request->metode_pembayaran;
                if($payment == 'cash') $payment = 'Tunai';
                if($payment == 'qris') $payment = 'QRIS';
                if($payment == 'transfer') $payment = 'Transfer';
                
                $penjualan->MetodePembayaran = $payment; 
                // -----------------------------------------

                $penjualan->save();

                // 2. Simpan Detail & Kurangi Stok
                foreach ($request->cart as $item) {
                    DetailPenjualan::create([
                        'PenjualanID' => $penjualan->PenjualanID,
                        'ProdukID' => $item['id'],
                        'JumlahProduk' => $item['qty'],
                        'Subtotal' => $item['subtotal']
                    ]);

                    $produk = Produk::find($item['id']);
                    $produk->Stok -= $item['qty'];
                    $produk->save();
                }

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Transaksi berhasil disimpan!'
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
        }
}