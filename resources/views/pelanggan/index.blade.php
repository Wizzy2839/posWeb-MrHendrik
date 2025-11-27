@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-white">Data Pelanggan</h2>
            <p class="text-gray-400 mt-1">Kelola data member untuk kemudahan transaksi.</p>
        </div>
        <button onclick="openModal('add')" 
            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 rounded-xl text-white font-bold shadow-lg shadow-blue-500/30 hover:opacity-90 transition-all flex items-center gap-2">
            <i class="fas fa-user-plus"></i> Tambah Pelanggan
        </button>
    </div>

    @if(session('success'))
    <div class="p-4 text-sm text-green-400 bg-green-900/30 border border-green-500/30 rounded-lg">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
    @endif

    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-left text-gray-300">
            <thead class="text-xs uppercase bg-white/5 text-gray-400 border-b border-white/5">
                <tr>
                    <th class="px-6 py-4">Nama Pelanggan</th>
                    <th class="px-6 py-4">Nomor Telepon</th>
                    <th class="px-6 py-4">Alamat</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($pelanggan as $p)
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4 font-medium text-white">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-xs">
                                {{ substr($p->NamaPelanggan, 0, 1) }}
                            </div>
                            {{ $p->NamaPelanggan }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-cyan-300">
                        <i class="fas fa-phone-alt text-xs mr-2 opacity-50"></i> {{ $p->NomorTelepon }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-400 truncate max-w-xs">{{ $p->Alamat }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button onclick="openModal('edit', {{ $p }})" 
                                class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white transition-all flex items-center justify-center">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('pelanggan.destroy', $p->PelangganID) }}" method="POST" onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-8 text-gray-500">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="customerModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="fixed inset-0 bg-black/70 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="relative transform overflow-hidden rounded-2xl glass shadow-xl transition-all sm:w-full sm:max-w-lg border border-white/10">
            <div class="p-6">
                <h3 class="text-xl font-bold text-white mb-4" id="modalTitle">Tambah Pelanggan</h3>
                
                <form id="customerForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="methodField" value="POST">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Nama Lengkap</label>
                            <input type="text" name="NamaPelanggan" id="NamaPelanggan" required class="glass-input w-full">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Nomor Telepon</label>
                            <input type="number" name="NomorTelepon" id="NomorTelepon" required class="glass-input w-full">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">Alamat</label>
                            <textarea name="Alamat" id="Alamat" rows="3" required class="glass-input w-full"></textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 rounded-lg bg-gray-700 text-white hover:bg-gray-600">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-500 font-bold shadow-lg shadow-blue-500/20">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .glass-input { @apply bg-gray-900/50 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-blue-500 transition-colors; }
</style>

<script>
    function openModal(mode, data = null) {
        const modal = document.getElementById('customerModal');
        const form = document.getElementById('customerForm');
        const title = document.getElementById('modalTitle');
        const methodField = document.getElementById('methodField');

        form.reset();
        modal.classList.remove('hidden');

        if (mode === 'edit') {
            title.innerText = 'Edit Data Pelanggan';
            methodField.value = 'PUT';
            form.action = `/pelanggan/${data.PelangganID}`;
            
            document.getElementById('NamaPelanggan').value = data.NamaPelanggan;
            document.getElementById('NomorTelepon').value = data.NomorTelepon;
            document.getElementById('Alamat').value = data.Alamat;
        } else {
            title.innerText = 'Tambah Pelanggan Baru';
            methodField.value = 'POST';
            form.action = "{{ route('pelanggan.store') }}";
        }
    }

    function closeModal() {
        document.getElementById('customerModal').classList.add('hidden');
    }
</script>
@endsection