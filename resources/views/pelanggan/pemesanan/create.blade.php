@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('pelanggan.paket.index') }}" class="text-gray-600 hover:text-gray-800 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Buat Pesanan Catering</h1>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pelanggan.pemesanan.store') }}" method="POST">
            @csrf

            <!-- Paket Selection -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pilih Paket Catering *</h3>
                
                <div id="paketContainer">
                    @if($selectedPaket)
                    <div class="paket-item border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Paket</label>
                                <select name="paket_id[0]" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" disabled>
                                    <option value="{{ $selectedPaket->id }}">{{ $selectedPaket->nama_paket }} - Rp {{ number_format($selectedPaket->harga_paket, 0, ',', '.') }}</option>
                                </select>
                                <input type="hidden" name="paket_id[0]" value="{{ $selectedPaket->id }}">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Paket *</label>
                                <input type="number" 
                                       name="jumlah_paket[0]" 
                                       value="1" 
                                       min="1" 
                                       required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div class="flex items-end">
                                <button type="button" onclick="removePaket(this)" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="paket-item border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Paket *</label>
                                <select name="paket_id[0]" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                                    <option value="">Pilih Paket</option>
                                    @foreach($pakets as $paket)
                                    <option value="{{ $paket->id }}">{{ $paket->nama_paket }} - Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Paket *</label>
                                <input type="number" 
                                       name="jumlah_paket[0]" 
                                       value="1" 
                                       min="1" 
                                       required 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div class="flex items-end">
                                <button type="button" onclick="removePaket(this)" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <button type="button" 
                        onclick="addPaket()" 
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Tambah Paket Lain
                </button>
            </div>

            <!-- Tanggal Pesanan -->
            <div class="mb-6">
                <label for="tgl_pesanan" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Pesanan *</label>
                <input type="date" 
                       name="tgl_pesanan" 
                       id="tgl_pesanan" 
                       value="{{ old('tgl_pesanan') ?? date('Y-m-d') }}" 
                       min="{{ date('Y-m-d') }}" 
                       required 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <p class="text-xs text-gray-500 mt-1">Pilih tanggal kapan catering akan dikirim</p>
            </div>

            <!-- ... bagian metode pembayaran ... -->
<div class="mb-6">
    <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran *</label>
    
    @error('id_jenis_bayar')
        <p class="text-red-600 text-sm mb-2">{{ $message }}</p>
    @enderror
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($jenisPembayarans as $jenis)
            <label class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-indigo-500 transition 
                {{ old('id_jenis_bayar') == $jenis->id_jenis_pembayaran ? 'border-indigo-600 bg-indigo-50' : '' }}">
                <input type="radio" 
                       name="id_jenis_bayar" 
                       value="{{ $jenis->id_jenis_pembayaran }}" 
                       class="hidden peer"
                       {{ old('id_jenis_bayar') == $jenis->id_jenis_pembayaran ? 'checked' : '' }}
                       required>
                
                <div class="flex items-start space-x-3">
                    <div class="mt-1">
                        <svg class="w-5 h-5 text-indigo-600 peer-checked:block hidden" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900 mb-2">{{ $jenis->metode_pembayaran }}</h4>
                        <div class="space-y-2">
                            @foreach($jenis->detailJenisPembayarans as $detail)
                            <div class="flex items-center">
                                @if($detail->logo)
                                <img src="{{ asset('storage/' . $detail->logo) }}" class="w-8 h-8 rounded-full mr-2">
                                @endif
                                <span class="text-sm text-gray-700">{{ $detail->tempat_bayar }} - {{ $detail->no_rek }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </label>
        @endforeach
    </div>
</div>
<!-- ... -->

            <!-- Catatan -->
            <div class="mb-6">
                <label for="catatan" class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                <textarea name="catatan" 
                          id="catatan" 
                          rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                          placeholder="Tulis catatan khusus untuk pesanan Anda...">{{ old('catatan') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex justify-end">
                <button type="submit" 
                        class="px-8 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-semibold text-lg shadow-lg">
                    Lanjutkan ke Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let paketCount = 1;

function addPaket() {
    const container = document.getElementById('paketContainer');
    const paketItem = document.createElement('div');
    paketItem.className = 'paket-item border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50';
    paketItem.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Paket *</label>
                <select name="paket_id[${paketCount}]" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    <option value="">Pilih Paket</option>
                    @foreach($pakets as $paket)
                    <option value="{{ $paket->id }}">{{ $paket->nama_paket }} - Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Paket *</label>
                <input type="number" 
                       name="jumlah_paket[${paketCount}]" 
                       value="1" 
                       min="1" 
                       required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex items-end">
                <button type="button" onclick="removePaket(this)" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
            </div>
        </div>
    `;
    container.appendChild(paketItem);
    paketCount++;
}

function removePaket(button) {
    const paketItem = button.closest('.paket-item');
    if (document.querySelectorAll('.paket-item').length > 1) {
        paketItem.remove();
    } else {
        alert('Minimal harus ada 1 paket!');
    }
}
</script>
@endsection