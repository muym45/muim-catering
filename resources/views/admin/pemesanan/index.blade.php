@extends('layouts.admin-app')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Kelola Pesanan</h1>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form action="{{ route('admin.pemesanan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="Sedang Diproses" {{ request('status') == 'Sedang Diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                    <option value="Menunggu Kurir" {{ request('status') == 'Menunggu Kurir' ? 'selected' : '' }}>Menunggu Kurir</option>
                    <option value="Sedang Dikirim" {{ request('status') == 'Sedang Dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
                    <option value="Tiba Ditujuan" {{ request('status') == 'Tiba Ditujuan' ? 'selected' : '' }}>Tiba Ditujuan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" 
                       name="start_date" 
                       value="{{ request('start_date') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                <input type="date" 
                       name="end_date" 
                       value="{{ request('end_date') }}" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="No Resi / Nama / Email" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="flex items-end">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 w-full">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
            <p class="text-sm text-gray-600">Menunggu Konfirmasi</p>
            <p class="text-2xl font-bold text-yellow-800">{{ $pemesanans->where('status_pesanan', 'Menunggu Konfirmasi')->count() }}</p>
        </div>
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
            <p class="text-sm text-gray-600">Sedang Diproses</p>
            <p class="text-2xl font-bold text-blue-800">{{ $pemesanans->where('status_pesanan', 'Sedang Diproses')->count() }}</p>
        </div>
        <div class="bg-purple-50 border-l-4 border-purple-500 p-4">
            <p class="text-sm text-gray-600">Menunggu Kurir</p>
            <p class="text-2xl font-bold text-purple-800">{{ $pemesanans->where('status_pesanan', 'Menunggu Kurir')->count() }}</p>
        </div>
        <div class="bg-orange-50 border-l-4 border-orange-500 p-4">
            <p class="text-sm text-gray-600">Sedang Dikirim</p>
            <p class="text-2xl font-bold text-orange-800">{{ $pemesanans->where('status_pesanan', 'Sedang Dikirim')->count() }}</p>
        </div>
        <div class="bg-green-50 border-l-4 border-green-500 p-4">
            <p class="text-sm text-gray-600">Selesai</p>
            <p class="text-2xl font-bold text-green-800">{{ $pemesanans->where('status_pesanan', 'Tiba Ditujuan')->count() }}</p>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Resi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paket</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pemesanans as $index => $pemesanan)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $pemesanans->firstItem() + $index }}</td>
                        <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $pemesanan->no_resi }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $pemesanan->pelanggan->nama_pelanggan }}</div>
                            <div class="text-sm text-gray-500">{{ $pemesanan->pelanggan->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($pemesanan->tgl_pesanan)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <ul class="text-sm text-gray-700 space-y-1">
                                @foreach($pemesanan->detailPemesanans->take(2) as $detail)
                                <li>• {{ $detail->paket->nama_paket }} ({{ $detail->jumlah_paket }})</li>
                                @endforeach
                                @if($pemesanan->detailPemesanans->count() > 2)
                                <li class="text-gray-500">+{{ $pemesanan->detailPemesanans->count() - 2 }} lainnya</li>
                                @endif
                            </ul>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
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
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-green-600">
                            Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.pemesanan.show', $pemesanan->id_pemesanan) }}" 
                               class="text-indigo-600 hover:text-indigo-900 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                            Belum ada pesanan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-gray-50">
            {{ $pemesanans->links() }}
        </div>
    </div>
</div>
@endsection