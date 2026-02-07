@extends('layouts.admin-app')

@section('title', 'Kelola Pengiriman')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Kelola Pengiriman</h1>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form action="{{ route('admin.pengiriman.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="Sedang Dikirim" {{ request('status') == 'Sedang Dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
                    <option value="Tiba Ditujuan" {{ request('status') == 'Tiba Ditujuan' ? 'selected' : '' }}>Tiba Ditujuan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kurir</label>
                <select name="kurir" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Kurir</option>
                    @foreach($kurirs as $kurir)
                    <option value="{{ $kurir->id }}" {{ request('kurir') == $kurir->id ? 'selected' : '' }}>
                        {{ $kurir->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="No Resi / Nama Pelanggan" 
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
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-orange-50 border-l-4 border-orange-500 p-4">
            <p class="text-sm text-gray-600">Sedang Dikirim</p>
            <p class="text-2xl font-bold text-orange-800">{{ $pengirimans->where('status_kirim', 'Sedang Dikirim')->count() }}</p>
        </div>
        <div class="bg-green-50 border-l-4 border-green-500 p-4">
            <p class="text-sm text-gray-600">Tiba Ditujuan</p>
            <p class="text-2xl font-bold text-green-800">{{ $pengirimans->where('status_kirim', 'Tiba Ditujuan')->count() }}</p>
        </div>
    </div>

    <!-- Pengiriman Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Resi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kurir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Kirim</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pengirimans as $index => $pengiriman)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $pengirimans->firstItem() + $index }}</td>
                        <td class="px-6 py-4 whitespace-nowrap font-medium">
                            {{ $pengiriman->pemesanan->no_resi }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $pengiriman->pemesanan->pelanggan->nama_pelanggan }}</div>
                            <div class="text-sm text-gray-500">{{ $pengiriman->pemesanan->pelanggan->telepon }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $pengiriman->kurir->name }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($pengiriman->tgl_kirim)->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                @if($pengiriman->status_kirim == 'Sedang Dikirim') bg-orange-100 text-orange-800
                                @elseif($pengiriman->status_kirim == 'Tiba Ditujuan') bg-green-100 text-green-800
                                @endif">
                                {{ $pengiriman->status_kirim }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.pengiriman.show', $pengiriman->id_pengiriman) }}" 
                               class="text-indigo-600 hover:text-indigo-900">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            Belum ada pengiriman
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-gray-50">
            {{ $pengirimans->links() }}
        </div>
    </div>
</div>
@endsection