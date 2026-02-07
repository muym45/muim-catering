@extends('layouts.admin-app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Dashboard Admin</h1>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('admin.paket.create') }}" 
           class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition cursor-pointer">
            <div class="flex items-center">
                <div class="bg-indigo-100 p-3 rounded-full mr-4">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Tambah Paket</h2>
                    <p class="text-gray-600">Buat paket catering baru</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.jenis-pembayaran.create') }}" 
           class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition cursor-pointer">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-full mr-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Tambah Metode</h2>
                    <p class="text-gray-600">Tambah metode pembayaran baru</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.laporan.index') }}" 
           class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition cursor-pointer">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-full mr-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Laporan</h2>
                    <p class="text-gray-600">Lihat laporan penjualan</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- ... existing stats cards ... -->
    </div>
    
<!-- 🆕 PESANAN MENUNGGU KURIR -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Pesanan Menunggu Kurir</h2>
        
        @php
            $pesananMenungguKurir = App\Models\Pemesanan::where('status_pesanan', 'Menunggu Kurir')
                ->with(['pelanggan', 'detailPemesanans.paket'])
                ->latest()
                ->take(5)
                ->get();
        @endphp

        @if($pesananMenungguKurir->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Resi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paket</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($pesananMenungguKurir as $pemesanan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">{{ $pemesanan->no_resi }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $pemesanan->pelanggan->nama_pelanggan }}</div>
                                <div class="text-sm text-gray-500">{{ $pemesanan->pelanggan->telepon }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <ul class="text-sm text-gray-700">
                                    @foreach($pemesanan->detailPemesanans as $detail)
                                    <li>• {{ $detail->paket->nama_paket }} ({{ $detail->jumlah_paket }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-6 py-4 font-bold text-green-600">
                                Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.pemesanan.show', $pemesanan->id_pemesanan) }}" 
                                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                                    Assign Kurir
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 text-center">
                <a href="{{ route('admin.pemesanan.index', ['status' => 'Menunggu Kurir']) }}" 
                   class="text-indigo-600 hover:text-indigo-800 font-semibold">
                    Lihat Semua Pesanan Menunggu Kurir →
                </a>
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <p class="text-gray-600">Tidak ada pesanan yang menunggu kurir</p>
            </div>
        @endif
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- ... existing recent orders table ... -->
    </div>
</div>
@endsection