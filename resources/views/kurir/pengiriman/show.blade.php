@extends('layouts.app')

@section('title', 'Detail Pengiriman - ' . $pengiriman->pemesanan->no_resi)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('kurir.pengiriman.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Pengiriman
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Left Column - Delivery Info -->
        <div class="space-y-6">
            <!-- Order Header -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Detail Pengiriman</h1>
                        <p class="text-gray-600 mt-1">Nomor Resi: <span class="font-semibold">{{ $pengiriman->pemesanan->no_resi }}</span></p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold 
                        @if($pengiriman->status_kirim == 'Sedang Dikirim') bg-orange-100 text-orange-800
                        @elseif($pengiriman->status_kirim == 'Tiba Ditujuan') bg-green-100 text-green-800
                        @endif">
                        {{ $pengiriman->status_kirim }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Kirim</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($pengiriman->tgl_kirim)->format('d F Y, H:i') }}</p>
                    </div>
                    @if($pengiriman->tgl_liba)
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Tiba</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($pengiriman->tgl_liba)->format('d F Y, H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Pelanggan</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600">Nama</p>
                        <p class="font-semibold">{{ $pengiriman->pemesanan->pelanggan->nama_pelanggan }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Telepon</p>
                        <p class="font-semibold">{{ $pengiriman->pemesanan->pelanggan->telepon }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Alamat</p>
                        <p class="font-semibold">{{ $pengiriman->pemesanan->pelanggan->alamat1 }}</p>
                        @if($pengiriman->pemesanan->pelanggan->alamat2)
                        <p class="font-semibold">{{ $pengiriman->pemesanan->pelanggan->alamat2 }}</p>
                        @endif
                        @if($pengiriman->pemesanan->pelanggan->alamat3)
                        <p class="font-semibold">{{ $pengiriman->pemesanan->pelanggan->alamat3 }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Package Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Detail Paket</h2>
                <div class="space-y-4">
                    @foreach($pengiriman->pemesanan->detailPemesanans as $detail)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $detail->paket->nama_paket }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $detail->jumlah_paket }} paket</p>
                            </div>
                            <span class="font-bold text-gray-900">
                                Rp {{ number_format($detail->jumlah_paket * $detail->paket->harga_paket, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column - Actions -->
        <div class="space-y-6">
            <!-- Update Status Form -->
            <!-- ... bagian update status ... -->
<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-2">Status Pengiriman *</label>
    <select name="status_kirim" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        <option value="Sedang Dikirim" {{ $pengiriman->status_kirim == 'Sedang Dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
        <option value="Tiba Ditujuan" {{ $pengiriman->status_kirim == 'Tiba Ditujuan' ? 'selected' : '' }}>Tiba Ditujuan</option>
    </select>
</div>

<div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti Foto *</label>
    <input type="file" 
           name="bukti_foto" 
           accept="image/*" 
           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
    <p class="text-xs text-gray-500 mt-1">Unggah foto bukti pengiriman (maks 2MB)</p>
    
    @if($pengiriman->bukti_foto)
    <div class="mt-3">
        <p class="text-xs text-gray-600 mb-2">Foto saat ini:</p>
        <img src="{{ asset('storage/' . $pengiriman->bukti_foto) }}" 
             alt="Bukti Pengiriman" 
             class="w-full h-48 object-cover rounded">
    </div>
    @endif
</div>

<button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
    Update Status Pengiriman
</button>
<!-- ... -->

            <!-- Delivery Notes -->
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
                <h4 class="font-bold text-gray-900 mb-2">Petunjuk Pengiriman:</h4>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Hubungi pelanggan sebelum tiba di lokasi</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Pastikan paket diterima dalam kondisi baik</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Upload bukti foto setelah pengiriman selesai</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Update status pengiriman setelah selesai</span>
                    </li>
                </ul>
            </div>

            <!-- Total Amount -->
            <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-r-lg">
                <p class="text-sm text-gray-600 mb-2">Total Pembayaran</p>
                <p class="text-2xl font-bold text-green-700">
                    Rp {{ number_format($pengiriman->pemesanan->total_bayar, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection