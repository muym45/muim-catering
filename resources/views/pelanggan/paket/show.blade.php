@extends('layouts.app')

@section('title', 'Detail Paket - ' . $paket->nama_paket)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('pelanggan.paket.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Paket
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Image Gallery -->
        <div>
            <div class="mb-4">
                <img src="{{ asset('storage/' . $paket->foto1) }}" 
                     alt="{{ $paket->nama_paket }}" 
                     id="mainImage" 
                     class="w-full h-96 object-cover rounded-lg shadow-lg">
            </div>

            <div class="grid grid-cols-3 gap-3">
                <img src="{{ asset('storage/' . $paket->foto1) }}" 
                     alt="Foto 1" 
                     class="w-full h-28 object-cover rounded cursor-pointer hover:opacity-75 border-2 border-indigo-600"
                     onclick="changeImage('{{ asset('storage/' . $paket->foto1) }}')">
                
                @if($paket->foto2)
                <img src="{{ asset('storage/' . $paket->foto2) }}" 
                     alt="Foto 2" 
                     class="w-full h-28 object-cover rounded cursor-pointer hover:opacity-75"
                     onclick="changeImage('{{ asset('storage/' . $paket->foto2) }}')">
                @else
                <div class="w-full h-28 bg-gray-100 rounded flex items-center justify-center">
                    <span class="text-gray-400">No Image</span>
                </div>
                @endif

                @if($paket->foto3)
                <img src="{{ asset('storage/' . $paket->foto3) }}" 
                     alt="Foto 3" 
                     class="w-full h-28 object-cover rounded cursor-pointer hover:opacity-75"
                     onclick="changeImage('{{ asset('storage/' . $paket->foto3) }}')">
                @else
                <div class="w-full h-28 bg-gray-100 rounded flex items-center justify-center">
                    <span class="text-gray-400">No Image</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Package Details -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $paket->nama_paket }}</h1>

            <div class="flex items-center mb-4">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm mr-2">
                    {{ $paket->jenis }}
                </span>
                <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">
                    {{ $paket->kategori }}
                </span>
            </div>

            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                <div class="flex items-baseline">
                    <span class="text-4xl font-bold text-green-700">Rp {{ number_format($paket->harga_paket, 0, ',', '.') }}</span>
                    <span class="ml-2 text-gray-600">/ paket ({{ $paket->jumlah_pax }} pax)</span>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi Paket</h3>
                <p class="text-gray-700 whitespace-pre-line">{{ $paket->deskripsi }}</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Paket</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Jenis:</span>
                        <span class="font-semibold">{{ $paket->jenis }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kategori:</span>
                        <span class="font-semibold">{{ $paket->kategori }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Jumlah Pax:</span>
                        <span class="font-semibold">{{ $paket->jumlah_pax }} orang</span>
                    </div>
                </div>
            </div>

            <a href="{{ route('pelanggan.pemesanan.create', ['paket_id' => $paket->id]) }}" 
               class="block w-full bg-indigo-600 text-white text-center py-4 rounded-lg hover:bg-indigo-700 transition font-semibold text-lg shadow-lg">
                🛒 Pesan Sekarang
            </a>
        </div>
    </div>

    <!-- Related Packages -->
    @if($relatedPakets->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Paket Lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedPakets as $related)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <img src="{{ asset('storage/' . $related->foto1) }}" 
                     alt="{{ $related->nama_paket }}" 
                     class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="font-bold text-gray-900 mb-2">{{ $related->nama_paket }}</h3>
                    <p class="text-sm text-gray-600 mb-3">{{ $related->jumlah_pax }} pax</p>
                    <p class="text-lg font-bold text-green-600 mb-3">
                        Rp {{ number_format($related->harga_paket, 0, ',', '.') }}
                    </p>
                    <a href="{{ route('pelanggan.paket.show', $related->id) }}" 
                       class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                        Lihat Detail →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}
</script>
@endsection