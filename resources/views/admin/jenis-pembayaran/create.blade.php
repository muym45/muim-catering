@extends('layouts.admin-app')

@section('title', 'Tambah Metode Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('admin.jenis-pembayaran.index') }}" class="text-gray-600 hover:text-gray-800 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Tambah Metode Pembayaran</h1>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.jenis-pembayaran.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran *</label>
                <input type="text" 
                       name="metode_pembayaran" 
                       id="metode_pembayaran" 
                       value="{{ old('metode_pembayaran') }}" 
                       required 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       placeholder="Contoh: Transfer Bank, E-Wallet, dll">
            </div>

            <div id="detailContainer">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Pembayaran</h3>
                
                <div class="detail-item border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Rekening *</label>
                            <input type="text" 
                                   name="detail[0][no_rek]" 
                                   value="{{ old('detail.0.no_rek') }}" 
                                   required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Bayar *</label>
                            <input type="text" 
                                   name="detail[0][tempat_bayar]" 
                                   value="{{ old('detail.0.tempat_bayar') }}" 
                                   required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                   placeholder="Contoh: BCA, Mandiri, dll">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Logo (Opsional)</label>
                            <input type="file" 
                                   name="detail[0][logo]" 
                                   accept="image/*" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" 
                    onclick="addDetail()" 
                    class="mb-6 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Detail
            </button>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.jenis-pembayaran.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Simpan Metode Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let detailCount = 1;

function addDetail() {
    const container = document.getElementById('detailContainer');
    const detailItem = document.createElement('div');
    detailItem.className = 'detail-item border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50';
    detailItem.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Rekening *</label>
                <input type="text" 
                       name="detail[${detailCount}][no_rek]" 
                       required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Bayar *</label>
                <input type="text" 
                       name="detail[${detailCount}][tempat_bayar]" 
                       required 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                       placeholder="Contoh: BCA, Mandiri, dll">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Logo (Opsional)</label>
                <input type="file" 
                       name="detail[${detailCount}][logo]" 
                       accept="image/*" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>
    `;
    container.appendChild(detailItem);
    detailCount++;
}
</script>
@endsection