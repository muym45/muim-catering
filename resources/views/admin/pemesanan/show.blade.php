@extends('layouts.admin-app')

@section('title', 'Detail Pesanan - ' . $pemesanan->no_resi)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <a href="{{ route('admin.pemesanan.index') }}" class="text-gray-600 hover:text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar Pesanan
            </a>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.pemesanan.print-invoice', $pemesanan->id_pemesanan) }}" 
               target="_blank"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
                </svg>
                Print Invoice
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Header -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan</h1>
                        <p class="text-gray-600 mt-1">Nomor Resi: <span class="font-semibold">{{ $pemesanan->no_resi }}</span></p>
                    </div>
                    <div class="text-right">
                        <span class="px-4 py-2 rounded-full text-sm font-semibold mb-2 block
                            @if($pemesanan->status_pesanan == 'Menunggu Konfirmasi') bg-yellow-100 text-yellow-800
                            @elseif($pemesanan->status_pesanan == 'Sedang Diproses') bg-blue-100 text-blue-800
                            @elseif($pemesanan->status_pesanan == 'Menunggu Kurir') bg-purple-100 text-purple-800
                            @elseif($pemesanan->status_pesanan == 'Sedang Dikirim') bg-orange-100 text-orange-800
                            @elseif($pemesanan->status_pesanan == 'Tiba Ditujuan') bg-green-100 text-green-800
                            @endif">
                            {{ $pemesanan->status_pesanan }}
                        </span>
                        <p class="text-sm text-gray-600">ID: #{{ $pemesanan->id_pemesanan }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Pesan</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($pemesanan->tgl_pesanan)->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Pembayaran</p>
                        <p class="font-bold text-2xl text-green-600">Rp {{ number_format($pemesanan->total_bayar, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Paket Details -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Detail Paket</h2>
                <div class="space-y-4">
                    @foreach($pemesanan->detailPemesanans as $detail)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $detail->paket->nama_paket }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $detail->paket->jenis }} - {{ $detail->paket->kategori }}</p>
                                <p class="text-sm text-gray-600">{{ $detail->jumlah_paket }} paket × Rp {{ number_format($detail->paket->harga_paket, 0, ',', '.') }}</p>
                            </div>
                            <span class="font-bold text-gray-900">
                                Rp {{ number_format($detail->jumlah_paket * $detail->paket->harga_paket, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Metode Pembayaran</h2>
                <div class="space-y-3">
                    @foreach($pemesanan->jenisPembayaran->detailJenisPembayarans as $detail)
                    <div class="flex items-start p-3 bg-gray-50 rounded">
                        @if($detail->logo)
                        <img src="{{ asset('storage/' . $detail->logo) }}" class="w-10 h-10 rounded-full mr-3">
                        @endif
                        <div>
                            <p class="font-semibold text-gray-900">{{ $detail->tempat_bayar }}</p>
                            <p class="text-gray-700">No. Rek: {{ $detail->no_rek }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Pelanggan</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600">Nama</p>
                        <p class="font-semibold">{{ $pemesanan->pelanggan->nama_pelanggan }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Email</p>
                        <p class="font-semibold">{{ $pemesanan->pelanggan->email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Telepon</p>
                        <p class="font-semibold">{{ $pemesanan->pelanggan->telepon }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Alamat</p>
                        <p class="font-semibold">{{ $pemesanan->pelanggan->alamat1 }}</p>
                        @if($pemesanan->pelanggan->alamat2)
                        <p class="font-semibold">{{ $pemesanan->pelanggan->alamat2 }}</p>
                        @endif
                        @if($pemesanan->pelanggan->alamat3)
                        <p class="font-semibold">{{ $pemesanan->pelanggan->alamat3 }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Update Status Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Update Status Pesanan</h3>
                
                <form action="{{ route('admin.pemesanan.update-status', $pemesanan->id_pemesanan) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Pesanan</label>
                        <select name="status_pesanan" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="Menunggu Konfirmasi" {{ $pemesanan->status_pesanan == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="Sedang Diproses" {{ $pemesanan->status_pesanan == 'Sedang Diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="Menunggu Kurir" {{ $pemesanan->status_pesanan == 'Menunggu Kurir' ? 'selected' : '' }}>Menunggu Kurir</option>
                            <option value="Sedang Dikirim" {{ $pemesanan->status_pesanan == 'Sedang Dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
                            <option value="Tiba Ditujuan" {{ $pemesanan->status_pesanan == 'Tiba Ditujuan' ? 'selected' : '' }}>Tiba Ditujuan</option>
                        </select>
                    </div>

                    <!-- Kurir Assignment (show only when status is "Sedang Dikirim") -->
                    @if($pemesanan->status_pesanan == 'Menunggu Kurir' || request('status_pesanan') == 'Sedang Dikirim')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assign Kurir</label>
                        <select name="id_user" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Pilih Kurir</option>
                            @foreach($kurirs as $kurir)
                            <option value="{{ $kurir->id }}" {{ $pemesanan->pengiriman && $pemesanan->pengiriman->id_user == $kurir->id ? 'selected' : '' }}>
                                {{ $kurir->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition font-semibold">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Delivery Tracking -->
            @if($pemesanan->pengiriman)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Pengiriman</h3>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Kurir</p>
                        <p class="font-semibold">{{ $pemesanan->pengiriman->kurir->name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Status Pengiriman</p>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold 
                            @if($pemesanan->pengiriman->status_kirim == 'Sedang Dikirim') bg-orange-100 text-orange-800
                            @elseif($pemesanan->pengiriman->status_kirim == 'Tiba Ditujuan') bg-green-100 text-green-800
                            @endif">
                            {{ $pemesanan->pengiriman->status_kirim }}
                        </span>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Tanggal Kirim</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($pemesanan->pengiriman->tgl_kirim)->format('d F Y H:i') }}</p>
                    </div>

                    @if($pemesanan->pengiriman->tgl_liba)
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Tiba</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::parse($pemesanan->pengiriman->tgl_liba)->format('d F Y H:i') }}</p>
                    </div>
                    @endif

                    @if($pemesanan->pengiriman->bukti_foto)
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Bukti Pengiriman</p>
                        <img src="{{ asset('storage/' . $pemesanan->pengiriman->bukti_foto) }}" 
                             alt="Bukti Pengiriman" 
                             class="w-full h-48 object-cover rounded">
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection 