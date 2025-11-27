@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-3xl font-bold text-white">Riwayat Transaksi</h2>
        <p class="text-gray-400 mt-1">Laporan penjualan dan detail struk.</p>
    </div>

    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-left text-gray-300">
            <thead class="text-xs uppercase bg-white/5 text-gray-400 border-b border-white/5">
                <tr>
                    <th class="px-6 py-4">No. Invoice</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Pelanggan</th>
                    <th class="px-6 py-4">Total Belanja</th>
                    <th class="px-6 py-4 text-center">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($penjualan as $p)
                <tr class="hover:bg-white/5 transition-colors group">
                    <td class="px-6 py-4 font-mono text-purple-300">
                        #INV-{{ str_pad($p->PenjualanID, 5, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-white font-medium">{{ \Carbon\Carbon::parse($p->TanggalPenjualan)->format('d M Y') }}</span>
                            <span class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($p->created_at)->format('H:i') }} WIB
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @if($p->pelanggan)
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center text-xs font-bold">
                                    {{ substr($p->pelanggan->NamaPelanggan, 0, 1) }}
                                </div>
                                <span class="text-sm text-gray-300">{{ $p->pelanggan->NamaPelanggan }}</span>
                            </div>
                        @else
                            <span class="px-2 py-1 rounded bg-gray-700 text-gray-400 text-xs">Umum</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-500">
                            Rp {{ number_format($p->TotalHarga, 0, ',', '.') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="showDetail({{ $p->PenjualanID }})" 
                            class="relative inline-flex items-center justify-center px-4 py-2 overflow-hidden font-bold text-white transition-all duration-300 bg-indigo-600 rounded-lg group hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-gray-900">
                            <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-white rounded-full group-hover:w-56 group-hover:h-56 opacity-10"></span>
                            <span class="relative flex items-center gap-2">
                                <i class="fas fa-eye"></i> Detail
                            </span>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-file-invoice-dollar text-2xl opacity-50"></i>
                            </div>
                            <p>Belum ada riwayat transaksi.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="p-4 border-t border-white/5">
            {{ $penjualan->links() }} 
        </div>
    </div>
</div>

<div id="detailModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity no-print" onclick="closeModal()"></div>
    
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative transform overflow-hidden rounded-2xl glass shadow-2xl transition-all w-full max-w-md border border-white/10 bg-gray-900 print-reset">
            
            <div id="printableArea">
                <div class="p-6 border-b border-white/10 flex justify-between items-center bg-purple-900/20 header-struk">
                    <div>
                        <h3 class="text-lg font-bold text-white">Detail Transaksi</h3>
                        <p class="text-xs text-purple-300 font-mono mt-1" id="modalInvoiceNo">#Loading...</p>
                    </div>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-white no-print">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="p-6 bg-gray-900 text-sm body-struk">
                    <div class="grid grid-cols-2 gap-4 mb-6 pb-4 border-b border-gray-700">
                        <div>
                            <p class="text-gray-500 text-xs uppercase mb-1">Pelanggan</p>
                            <p class="text-white font-bold text-base" id="modalPelanggan">-</p>
                            <p class="text-xs text-gray-500 mt-1" id="modalTanggal">-</p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-500 text-xs uppercase mb-1">Metode Pembayaran</p>
                            <span id="modalPayment" class="px-2 py-1 rounded bg-gray-700 text-white font-mono text-xs inline-block mt-1">
                                -
                            </span>
                        </div>
                    </div>

                    <div class="flex justify-between text-gray-500 text-xs uppercase mb-2">
                        <span>Item</span>
                        <span>Total</span>
                    </div>

                    <div class="space-y-3" id="modalItems">
                        <div class="text-center text-gray-500 text-sm">Mengambil data...</div>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-gray-700 mt-4">
                        <span class="text-gray-400 font-bold text-base">Total Tagihan</span>
                        <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-500" id="modalTotal">Rp 0</span>
                    </div>

                    <div class="hidden print:block text-center text-xs mt-8 text-black border-t border-dashed border-gray-400 pt-4">
                        <p>Terima kasih telah berbelanja!</p>
                        <p>Barang yang dibeli tidak dapat ditukar.</p>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-gray-800/50 flex justify-center no-print border-t border-white/10">
                <button onclick="window.print()" class="px-6 py-2 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold shadow-lg transition-all flex items-center gap-2">
                    <i class="fas fa-print"></i> Cetak Struk
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Pagination Style */
    nav[role="navigation"] span, nav[role="navigation"] a {
        background-color: rgba(255,255,255,0.05) !important;
        border-color: rgba(255,255,255,0.1) !important;
        color: #9ca3af !important;
    }
    nav[role="navigation"] span[aria-current="page"] span {
        background-color: #9333ea !important;
        color: white !important;
        border-color: #9333ea !important;
    }

    /* === CSS KHUSUS PRINT (DIPERBAIKI) === */
    @media print {
        /* 1. Sembunyikan SEMUA elemen body */
        body * {
            visibility: hidden;
        }

        /* 2. Reset Container Modal agar tidak memotong kertas */
        #detailModal {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            height: 100% !important;
            overflow: visible !important;
            z-index: 9999 !important;
            background: white !important; /* Latar Putih */
            visibility: visible; /* Container modal harus visible agar anaknya visible */
        }

        /* 3. Reset Efek Tailwind pada Panel Modal (Matikan Transform & Overflow) */
        .print-reset {
            transform: none !important;
            position: static !important;
            overflow: visible !important;
            width: 100% !important;
            max-width: 100% !important;
            background: white !important;
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }

        /* 4. Tampilkan Area Struk */
        #printableArea, #printableArea * {
            visibility: visible;
        }
        
        #printableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            color: black !important; /* Teks Hitam */
        }

        /* 5. Paksa Warna Teks jadi Hitam agar terlihat di kertas */
        .text-white, .text-gray-400, .text-gray-500, .text-purple-300 {
            color: black !important;
        }
        
        /* 6. Hilangkan Background Gelap */
        .bg-gray-900, .bg-gray-800, .glass, .bg-purple-900\/20 {
            background-color: transparent !important;
        }

        /* 7. Hilangkan elemen no-print */
        .no-print {
            display: none !important;
        }
        
        /* Reset border warna */
        .border-gray-700, .border-white\/10 {
            border-color: #000 !important;
        }
    }
</style>

<script>
    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
    }

    async function showDetail(id) {
        const modal = document.getElementById('detailModal');
        const listContainer = document.getElementById('modalItems');
        
        modal.classList.remove('hidden');
        listContainer.innerHTML = '<div class="text-center text-gray-500 py-4"><i class="fas fa-circle-notch fa-spin mr-2"></i> Mengambil data...</div>';

        try {
            const response = await fetch("{{ url('/riwayat') }}/" + id);
            if (!response.ok) throw new Error('Network response was not ok');
            const data = await response.json();

            // Isi Data
            document.getElementById('modalInvoiceNo').innerText = '#INV-' + String(data.PenjualanID).padStart(5, '0');
            
            const date = new Date(data.TanggalPenjualan);
            document.getElementById('modalTanggal').innerText = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            
            document.getElementById('modalPelanggan').innerText = data.pelanggan ? data.pelanggan.NamaPelanggan : 'Umum';
            document.getElementById('modalTotal').innerText = formatRupiah(data.TotalHarga);

            // Isi Payment
            const paymentType = data.MetodePembayaran || 'Tunai'; 
            const paymentBadge = document.getElementById('modalPayment');
            paymentBadge.innerText = paymentType.toUpperCase();
            
            // Warna Badge (Hanya visual web, saat print akan hitam)
            if(paymentType.toLowerCase() === 'qris') {
                paymentBadge.className = 'px-2 py-1 rounded bg-blue-600/20 text-blue-400 border border-blue-500/30 text-xs font-bold inline-block mt-1';
            } else if (paymentType.toLowerCase() === 'transfer') {
                paymentBadge.className = 'px-2 py-1 rounded bg-purple-600/20 text-purple-400 border border-purple-500/30 text-xs font-bold inline-block mt-1';
            } else {
                paymentBadge.className = 'px-2 py-1 rounded bg-green-600/20 text-green-400 border border-green-500/30 text-xs font-bold inline-block mt-1';
            }

            // Isi Barang
            listContainer.innerHTML = '';
            if(data.detail && data.detail.length > 0) {
                data.detail.forEach(item => {
                    const namaProduk = item.produk ? item.produk.NamaProduk : '(Produk dihapus)';
                    
                    const row = `
                        <div class="flex justify-between items-center group border-b border-gray-700/50 pb-2 last:border-0">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-gray-800 flex items-center justify-center text-gray-500 text-xs no-print">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div>
                                    <p class="text-white font-medium text-sm">${namaProduk}</p>
                                    <p class="text-xs text-gray-500">
                                        ${item.JumlahProduk} x ${formatRupiah(item.Subtotal / item.JumlahProduk)}
                                    </p>
                                </div>
                            </div>
                            <span class="text-gray-300 font-mono text-sm">${formatRupiah(item.Subtotal)}</span>
                        </div>
                    `;
                    listContainer.innerHTML += row;
                });
            } else {
                listContainer.innerHTML = '<div class="text-center text-gray-500 text-sm">Tidak ada item.</div>';
            }

        } catch (error) {
            console.error(error);
            listContainer.innerHTML = '<div class="text-red-400 text-center text-sm">Gagal memuat data transaksi.</div>';
        }
    }

    function closeModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }
</script>
@endsection