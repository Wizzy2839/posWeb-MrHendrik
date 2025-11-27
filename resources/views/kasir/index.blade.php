@extends('layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row gap-6 h-[calc(100vh-8rem)]">
    
    <div class="lg:w-2/3 flex flex-col gap-4">
        <div class="glass p-4 rounded-xl flex gap-3">
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-4 top-3.5 text-gray-400"></i>
                <input type="text" id="searchProduct" placeholder="Cari produk..." 
                    class="w-full bg-gray-800/50 border border-gray-700 rounded-lg py-3 pl-12 text-white focus:outline-none focus:border-purple-500 transition-colors">
            </div>
        </div>

        <div class="overflow-y-auto pr-2 custom-scrollbar flex-1">
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4" id="productGrid">
                @foreach($produk as $item)
                <div class="glass p-4 rounded-xl hover:bg-white/5 transition-all cursor-pointer group product-item"
                     onclick="addToCart({{ $item->ProdukID }}, '{{ $item->NamaProduk }}', {{ $item->Harga }}, {{ $item->Stok }})"
                     data-name="{{ strtolower($item->NamaProduk) }}">
                    
                    <div class="h-24 bg-gradient-to-br from-gray-700 to-gray-800 rounded-lg mb-3 flex items-center justify-center text-3xl">
                        📦
                    </div>
                    <h4 class="font-bold text-white truncate">{{ $item->NamaProduk }}</h4>
                    <div class="flex justify-between items-end mt-2">
                        <div>
                            <p class="text-xs text-gray-400">Stok: {{ $item->Stok }}</p>
                            <p class="text-purple-400 font-bold">Rp {{ number_format($item->Harga, 0, ',', '.') }}</p>
                        </div>
                        <button class="w-8 h-8 rounded-full bg-purple-600 flex items-center justify-center text-white shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform">
                            <i class="fas fa-plus text-xs"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:w-1/3 flex flex-col h-full">
        <div class="glass rounded-xl flex flex-col h-full overflow-hidden border border-white/10 relative">
            
            <div class="p-5 border-b border-white/10 bg-gray-800/50">
                <h3 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-shopping-cart text-purple-400"></i> Keranjang Belanja
                </h3>
                
                <div class="mt-4">
                    <label class="text-xs text-gray-400 block mb-1">Pelanggan</label>
                    <select id="pelangganID" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-purple-500">
                        <option value="">Umum (Guest)</option>
                        @foreach($pelanggan as $p)
                        <option value="{{ $p->PelangganID }}">{{ $p->NamaPelanggan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar" id="cartList">
                <div id="emptyCart" class="text-center text-gray-500 mt-10">
                    <i class="fas fa-basket-shopping text-4xl mb-3 opacity-30"></i>
                    <p class="text-sm">Keranjang kosong</p>
                </div>
            </div>

            <div class="p-5 bg-gray-900/80 border-t border-white/10 backdrop-blur-xl">
                
                <div class="mb-4">
                    <label class="text-xs text-gray-400 block mb-2">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment" value="cash" class="peer hidden" checked>
                            <div class="px-2 py-2 rounded-lg border border-gray-700 text-center text-xs text-gray-300 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-500 transition-all">
                                <i class="fas fa-money-bill block mb-1"></i> Tunai
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment" value="qris" class="peer hidden">
                            <div class="px-2 py-2 rounded-lg border border-gray-700 text-center text-xs text-gray-300 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-500 transition-all">
                                <i class="fas fa-qrcode block mb-1"></i> QRIS
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="payment" value="transfer" class="peer hidden">
                            <div class="px-2 py-2 rounded-lg border border-gray-700 text-center text-xs text-gray-300 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-500 transition-all">
                                <i class="fas fa-university block mb-1"></i> Transfer
                            </div>
                        </label>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-400">Total Tagihan</span>
                    <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500" id="grandTotal">Rp 0</span>
                </div>

                <button onclick="processCheckout()" id="btnCheckout" disabled
                    class="w-full py-4 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold shadow-lg shadow-purple-500/30 hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed transition-all flex justify-center items-center gap-2">
                    <i class="fas fa-print"></i> Proses Pembayaran
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Inisialisasi Keranjang
    let cart = [];

    // 1. Format Rupiah (Lebih Aman)
    const formatRupiah = (number) => {
        if (isNaN(number)) return 'Rp 0';
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number);
    }

    // 2. Tambah ke Keranjang (DIPERBAIKI)
    function addToCart(id, name, price, stock) {
        // Pastikan tipe data konsisten agar pencarian ID tidak gagal
        const safeId = parseInt(id);
        const safePrice = parseFloat(price);
        const safeStock = parseInt(stock);

        // Cari apakah produk sudah ada di keranjang
        const existingItem = cart.find(item => item.id === safeId);

        // Hitung jumlah saat ini
        let currentQty = existingItem ? existingItem.qty : 0;

        // Cek Stok sebelum menambah
        if (currentQty + 1 > safeStock) {
            alert('Stok produk tidak mencukupi! Sisa stok: ' + safeStock);
            return;
        }

        if (existingItem) {
            // Jika produk sudah ada, update qty dan subtotal
            existingItem.qty += 1;
            existingItem.subtotal = existingItem.qty * safePrice;
        } else {
            // Jika produk belum ada, masukkan data baru
            cart.push({
                id: safeId,
                name: name,
                price: safePrice,
                qty: 1,
                subtotal: safePrice
            });
        }

        // Render ulang tampilan
        renderCart();
    }

    // 3. Render Tampilan Keranjang (DIPERBAIKI)
    function renderCart() {
        const cartList = document.getElementById('cartList');
        const emptyCart = document.getElementById('emptyCart');
        const grandTotalEl = document.getElementById('grandTotal');
        const btnCheckout = document.getElementById('btnCheckout');

        // Kosongkan list dulu (Penting: Error di sini bikin tampilan hilang)
        cartList.innerHTML = '';

        let total = 0;

        if (cart.length === 0) {
            // Tampilkan pesan kosong jika tidak ada item
            if(emptyCart) {
                cartList.appendChild(emptyCart);
                emptyCart.style.display = 'block';
            } else {
                cartList.innerHTML = '<div class="text-center text-gray-500 mt-10">Keranjang Kosong</div>';
            }
            if(btnCheckout) btnCheckout.disabled = true;
            grandTotalEl.innerText = formatRupiah(0);
        } else {
            // Sembunyikan pesan kosong
            if(emptyCart) emptyCart.style.display = 'none';
            if(btnCheckout) btnCheckout.disabled = false;

            // Loop setiap item di keranjang
            cart.forEach((item, index) => {
                total += item.subtotal;

                // Buat elemen HTML
                const itemHtml = `
                    <div class="flex justify-between items-center bg-white/5 p-3 rounded-lg border border-white/5 mb-2 slide-in">
                        <div class="flex-1">
                            <h5 class="text-sm font-medium text-white truncate max-w-[150px]">${item.name}</h5>
                            <p class="text-xs text-purple-300">${formatRupiah(item.price)}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <button onclick="updateQty(${index}, -1)" class="w-7 h-7 rounded-lg bg-gray-700 hover:bg-red-500 text-white flex items-center justify-center transition-colors shadow-lg">
                                <i class="fas fa-minus text-xs"></i>
                            </button>
                            <span class="text-sm font-bold text-white w-6 text-center">${item.qty}</span>
                            <button onclick="updateQty(${index}, 1)" class="w-7 h-7 rounded-lg bg-gray-700 hover:bg-green-500 text-white flex items-center justify-center transition-colors shadow-lg">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        </div>
                    </div>
                `;
                cartList.innerHTML += itemHtml;
            });

            grandTotalEl.innerText = formatRupiah(total);
        }
    }

    // 4. Update Qty (+/-) pada Keranjang Kanan
    function updateQty(index, change) {
        const item = cart[index];
        
        // Cek stok lagi saat tombol plus di keranjang ditekan (Opsional, tapi aman)
        // Kita asumsikan stok max tidak disimpan di array cart untuk hemat memori, 
        // tapi jika ingin strict, parameter stok harus masuk ke objek cart.
        
        if (item.qty + change <= 0) {
            // Hapus item jika qty jadi 0
            cart.splice(index, 1);
        } else {
            item.qty += change;
            item.subtotal = item.qty * item.price;
        }
        renderCart();
    }

    // 5. Fitur Search
    const searchInput = document.getElementById('searchProduct');
    if(searchInput){
        searchInput.addEventListener('input', function(e) {
            const keyword = e.target.value.toLowerCase();
            const items = document.querySelectorAll('.product-item');
            
            items.forEach(item => {
                const name = item.getAttribute('data-name');
                if (name.includes(keyword)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    // 6. Proses Checkout
    async function processCheckout() {
        if(!confirm('Apakah yakin ingin memproses transaksi ini?')) return;

        const totalBayar = cart.reduce((sum, item) => sum + item.subtotal, 0);
        const pelangganID = document.getElementById('pelangganID').value;
        const paymentMethodEl = document.querySelector('input[name="payment"]:checked');
        const paymentMethod = paymentMethodEl ? paymentMethodEl.value : 'cash';

        const btn = document.getElementById('btnCheckout');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
        btn.disabled = true;

        try {
            const response = await fetch("{{ route('kasir.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    cart: cart,
                    total_bayar: totalBayar,
                    pelanggan_id: pelangganID,
                    metode_pembayaran: paymentMethod
                })
            });

            const result = await response.json();

            if (result.status === 'success') {
                alert('Transaksi Berhasil!');
                cart = [];
                renderCart();
                window.location.reload(); 
            } else {
                alert('Gagal: ' + result.message);
            }

        } catch (error) {
            console.error(error);
            alert('Terjadi kesalahan sistem');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }
</script>
@endsection