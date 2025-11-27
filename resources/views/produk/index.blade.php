@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-white">Stok Produk</h2>
            <p class="text-gray-400 mt-1">Kelola daftar menu dan inventaris toko.</p>
        </div>
        <button onclick="openModal('add')" 
            class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl text-white font-bold shadow-lg shadow-purple-500/30 hover:opacity-90 transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Produk
        </button>
    </div>

    @if(session('success'))
    <div class="p-4 mb-4 text-sm text-green-400 bg-green-900/30 border border-green-500/30 rounded-lg" role="alert">
        <span class="font-medium">Berhasil!</span> {{ session('success') }}
    </div>
    @endif

    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-left text-gray-300">
            <thead class="text-xs uppercase bg-white/5 text-gray-400 border-b border-white/5">
                <tr>
                    <th class="px-6 py-4">Nama Produk</th>
                    <th class="px-6 py-4">Harga (Rp)</th>
                    <th class="px-6 py-4 text-center">Stok</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($produk as $item)
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4 font-medium text-white">{{ $item->NamaProduk }}</td>
                    <td class="px-6 py-4 text-purple-300">Rp {{ number_format($item->Harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $item->Stok > 10 ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' }}">
                            {{ $item->Stok }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="openModal('edit', {{ $item }})" 
                                class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white transition-all flex items-center justify-center">
                                <i class="fas fa-edit"></i>
                            </button>
                            
                            <form action="{{ route('produk.destroy', $item->ProdukID) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-box-open text-4xl mb-3 opacity-30"></i>
                        <p>Belum ada data produk.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="productModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-2xl glass text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-white/10">
            <div class="px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <h3 class="text-xl font-bold leading-6 text-white mb-4" id="modalTitle">Tambah Produk</h3>
                
                <form id="productForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="methodField" value="POST">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Nama Produk</label>
                            <input type="text" name="NamaProduk" id="NamaProduk" required
                                class="w-full bg-gray-900/50 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-purple-500 transition-colors">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Harga (Rp)</label>
                                <input type="number" name="Harga" id="Harga" required
                                    class="w-full bg-gray-900/50 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-purple-500 transition-colors">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-1">Stok Awal</label>
                                <input type="number" name="Stok" id="Stok" required
                                    class="w-full bg-gray-900/50 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-purple-500 transition-colors">
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" onclick="closeModal()" 
                            class="px-4 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-white transition-colors">
                            Batal
                        </button>
                        <button type="submit" 
                            class="px-4 py-2 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold transition-colors shadow-lg shadow-purple-500/20">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal(mode, data = null) {
        const modal = document.getElementById('productModal');
        const form = document.getElementById('productForm');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');

        // Reset Form
        form.reset();
        modal.classList.remove('hidden');

        if (mode === 'edit') {
            title.innerText = 'Edit Produk';
            methodField.value = 'PUT';
            form.action = `/produk/${data.ProdukID}`;
            
            // Isi data ke input
            document.getElementById('NamaProduk').value = data.NamaProduk;
            document.getElementById('Harga').value = data.Harga;
            document.getElementById('Stok').value = data.Stok;
        } else {
            title.innerText = 'Tambah Produk Baru';
            methodField.value = 'POST';
            form.action = "{{ route('produk.store') }}";
        }
    }

    function closeModal() {
        document.getElementById('productModal').classList.add('hidden');
    }
</script>
@endsection