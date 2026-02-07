@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-xl p-8 text-center">
        <!-- Success Icon -->
        <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-4">Pesanan Berhasil!</h1>
        <p class="text-lg text-gray-600 mb-8">Terima kasih telah memesan catering di Catering Muim</p>

        <!-- Order Details Card -->
        <div class="bg-gray-50 rounded-lg p-6 mb-8 text-left">
            <div class="flex justify-between items-center mb-4">
                <span class="text-sm font-medium text-gray-600">Nomor Resi</span>
                <span class="text-lg font-bold text-indigo-600">{{ $pemesanan->no_resi }}</span>
            </div>

            <div class="flex justify-between items-center mb-4">
                <span class="text-sm font-medium text-gray-600">Tanggal Pesan</span>
                <span class="font-semibold">{{ \Carbon\Carbon::parse($pemesanan->tgl_pesanan)->format('d F Y') }}</span>
            </div>

            <div class="flex justify-between items-center mb-4">
                <span class="text-sm font-medium text-gray-600">Status</span>
                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                    {{ $pemesanan->status_pesanan }}
                </span>
            </div>

            <div class="flex justify-between items-center mb-4 pt-4 border-t">
                <span class="text-sm font-medium text-gray-600">Total Pembayaran</span>
                <span class="text-2xl font-bold text-green-600">
                    Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <!-- Paket Details -->
        <div class="mb-8 text-left">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Detail Pesanan</h3>
            <div class="space-y-3">
                @foreach($pemesanan->detailPemesanans as $detail)
                <div class="flex justify-between items-center bg-gray-50 p-4 rounded-lg">
                    <div>
                        <h4 class="font-semibold text-gray-900">{{ $detail->paket->nama_paket }}</h4>
                        <p class="text-sm text-gray-600">{{ $detail->jumlah_paket }} paket × Rp {{ number_format($detail->paket->harga_paket, 0, ',', '.') }}</p>
                    </div>
                    <span class="font-bold text-gray-900">
                        Rp {{ number_format($detail->jumlah_paket * $detail->paket->harga_paket, 0, ',', '.') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Instructions -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-8 text-left">
            <h3 class="text-lg font-bold text-gray-900 mb-3">Instruksi Pembayaran</h3>
            <p class="text-gray-700 mb-4">Silakan lakukan pembayaran melalui metode berikut:</p>
            
            <div class="space-y-3">
                @foreach($pemesanan->jenisPembayaran->detailJenisPembayarans as $detail)
                <div class="flex items-start">
                    @if($detail->logo)
                    <img src="{{ asset('storage/' . $detail->logo) }}" class="w-10 h-10 rounded-full mr-3">
                    @endif
                    <div>
                        <p class="font-semibold text-gray-900">{{ $detail->tempat_bayar }}</p>
                        <p class="text-gray-700">No. Rek: {{ $detail->no_rek }}</p>
                        <p class="text-sm text-gray-600 mt-1">Atas nama: Catering Muim</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="space-y-4">
            <a href="{{ route('pelanggan.pemesanan.show', $pemesanan->id_pemesanan) }}" 
               class="inline-block w-full bg-indigo-600 text-white py-3 px-6 rounded-lg hover:bg-indigo-700 transition font-semibold">
                Lihat Detail Pesanan
            </a>
            
            <a href="{{ route('pelanggan.paket.index') }}" 
               class="inline-block w-full bg-white text-gray-700 border border-gray-300 py-3 px-6 rounded-lg hover:bg-gray-50 transition font-semibold mt-2">
                Pesan Lagi
            </a>
        </div>

        <!-- Important Notes -->
        <div class="mt-8 pt-6 border-t text-left">
            <h4 class="font-semibold text-gray-900 mb-3">Catatan Penting:</h4>
            <ul class="space-y-2 text-gray-700 text-sm">
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Lakukan pembayaran sesuai total yang tertera</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Konfirmasi pembayaran akan diproses dalam 1x24 jam</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Pesanan akan diproses setelah pembayaran dikonfirmasi</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection