@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="text-center py-16 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg mb-12">
        <h1 class="text-5xl font-bold mb-4">Selamat Datang di Catering Muim</h1>
        <p class="text-xl mb-8">Solusi catering terbaik untuk segala acara Anda</p>
        <a href="{{ route('pelanggan.paket.index') }}" 
           class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-bold text-lg hover:bg-gray-100 transition">
            Lihat Paket Catering
        </a>
    </div>

    <!-- Features -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="bg-white p-6 rounded-lg shadow-md text-center">
            <div class="text-4xl mb-4">🍽️</div>
            <h3 class="text-xl font-bold mb-2">Berbagai Paket</h3>
            <p class="text-gray-600">Pilih dari berbagai paket catering sesuai kebutuhan acara Anda</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md text-center">
            <div class="text-4xl mb-4">💳</div>
            <h3 class="text-xl font-bold mb-2">Pembayaran Mudah</h3>
            <p class="text-gray-600">Berbagai metode pembayaran yang aman dan terpercaya</p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md text-center">
            <div class="text-4xl mb-4">🚚</div>
            <h3 class="text-xl font-bold mb-2">Pengiriman Cepat</h3>
            <p class="text-gray-600">Pengiriman tepat waktu dengan kurir profesional</p>
        </div>
    </div>

    <!-- Categories -->
    <div class="mb-12">
        <h2 class="text-3xl font-bold text-center mb-8">Kategori Paket</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <a href="{{ route('pelanggan.paket.index', ['kategori' => 'Pernikahan']) }}" 
               class="bg-red-100 text-red-800 p-4 rounded-lg text-center hover:bg-red-200 transition">
                Pernikahan
            </a>
            <a href="{{ route('pelanggan.paket.index', ['kategori' => 'Selamatan']) }}" 
               class="bg-blue-100 text-blue-800 p-4 rounded-lg text-center hover:bg-blue-200 transition">
                Selamatan
            </a>
            <a href="{{ route('pelanggan.paket.index', ['kategori' => 'Ulang Tahun']) }}" 
               class="bg-green-100 text-green-800 p-4 rounded-lg text-center hover:bg-green-200 transition">
                Ulang Tahun
            </a>
            <a href="{{ route('pelanggan.paket.index', ['kategori' => 'Studi Tour']) }}" 
               class="bg-yellow-100 text-yellow-800 p-4 rounded-lg text-center hover:bg-yellow-200 transition">
                Studi Tour
            </a>
            <a href="{{ route('pelanggan.paket.index', ['kategori' => 'Rapat']) }}" 
               class="bg-purple-100 text-purple-800 p-4 rounded-lg text-center hover:bg-purple-200 transition">
                Rapat
            </a>
        </div>
    </div>
</div>
@endsection