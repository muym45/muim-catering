@extends('layouts.admin-app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Laporan Penjualan</h1>
        <div class="flex space-x-3">
            <a href="{{ route('admin.laporan.index') }}?export=excel" 
               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                Export Excel
            </a>
            <a href="{{ route('admin.laporan.index') }}?export=pdf" 
               class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                Export PDF
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" 
                       name="start_date" 
                       value="{{ $startDate }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                <input type="date" 
                       name="end_date" 
                       value="{{ $endDate }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                    <option value="Sedang Diproses">Sedang Diproses</option>
                    <option value="Menunggu Kurir">Menunggu Kurir</option>
                    <option value="Sedang Dikirim">Sedang Dikirim</option>
                    <option value="Tiba Ditujuan">Tiba Ditujuan</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-sm text-gray-600 mb-2">Total Pendapatan</p>
            <p class="text-3xl font-bold text-green-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-sm text-gray-600 mb-2">Total Pesanan</p>
            <p class="text-3xl font-bold text-blue-600">{{ $totalPesanan }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-sm text-gray-600 mb-2">Pesanan Selesai</p>
            <p class="text-3xl font-bold text-purple-600">{{ $pesananSelesai }}</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-sm text-gray-600 mb-2">Rata-rata/Pesanan</p>
            <p class="text-3xl font-bold text-orange-600">
                Rp {{ $totalPesanan > 0 ? number_format($totalPendapatan / $totalPesanan, 0, ',', '.') : 0 }}
            </p>
        </div>
    </div>

    <!-- Charts Section (Optional - bisa pakai Chart.js) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Pendapatan Per Hari</h3>
            <div class="h-64 flex items-center justify-center bg-gray-100 rounded">
                <p class="text-gray-500">Chart akan ditampilkan di sini (gunakan Chart.js)</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Pesanan Per Status</h3>
            <div class="space-y-3">
                @foreach($pesananPerStatus as $status)
                <div class="flex justify-between items-center">
                    <span class="font-semibold">{{ $status->status_pesanan }}</span>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                        {{ $status->jumlah }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Paket Terlaris -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h3 class="text-xl font-bold text-gray-900 mb-4">10 Paket Terlaris</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peringkat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Paket</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terjual</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($paketTerlaris as $index => $paket)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 font-medium">{{ $paket->nama_paket }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $paket->jenis }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                {{ $paket->kategori }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-bold text-green-600">{{ $paket->total_terjual }} paket</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Detail Pesanan -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Detail Pesanan ({{ $pemesanans->count() }} pesanan)</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Resi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($pemesanans as $pemesanan)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $pemesanan->no_resi }}</td>
                        <td class="px-6 py-4">{{ $pemesanan->pelanggan->nama_pelanggan }}</td>
                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($pemesanan->tgl_pesanan)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                @if($pemesanan->status_pesanan == 'Menunggu Konfirmasi') bg-yellow-100 text-yellow-800
                                @elseif($pemesanan->status_pesanan == 'Sedang Diproses') bg-blue-100 text-blue-800
                                @elseif($pemesanan->status_pesanan == 'Menunggu Kurir') bg-purple-100 text-purple-800
                                @elseif($pemesanan->status_pesanan == 'Sedang Dikirim') bg-orange-100 text-orange-800
                                @elseif($pemesanan->status_pesanan == 'Tiba Ditujuan') bg-green-100 text-green-800
                                @endif">
                                {{ $pemesanan->status_pesanan }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-bold text-green-600">
                            Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection