@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Riwayat Pesanan</h1>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Resi</th>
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
                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($pemesanan->tgl_pesanan)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <ul class="text-sm text-gray-700 space-y-1">
                                @foreach($pemesanan->detailPemesanans->take(2) as $detail)
                                <li>• {{ $detail->paket->nama_paket }} ({{ $detail->jumlah_paket }})</li>
                                @endforeach
                                @if($pemesanan->detailPemesanans->count() > 2)
                                <li class="text-gray-500">+{{ $pemesanan->detailPemesanans->count() - 2 }} paket lainnya</li>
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
                            <a href="{{ route('pelanggan.pemesanan.show', $pemesanan->id_pemesanan) }}" 
                               class="text-indigo-600 hover:text-indigo-900 font-semibold">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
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