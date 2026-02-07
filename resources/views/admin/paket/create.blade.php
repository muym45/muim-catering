@extends('layouts.app')

@section('title', 'Tambah Paket Catering')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('admin.paket.index') }}" class="text-gray-600 hover:text-gray-800 mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Tambah Paket Catering</h1>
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

        <form action="{{ route('admin.paket.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Paket -->
                <div class="md:col-span-2">
                    <label for="nama_paket" class="block text-sm font-medium text-gray-700 mb-2">Nama Paket *</label>
                    <input type="text" 
                           name="nama_paket" 
                           id="nama_paket" 
                           value="{{ old('nama_paket') }}" 
                           required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Jenis -->
                <div>
                    <label for="jenis" class="block text-sm font-medium text-gray-700 mb-2">Jenis Paket *</label>
                    <select name="jenis" 
                            id="jenis" 
                            required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Jenis</option>
                        <option value="Prasmanan" {{ old('jenis') == 'Prasmanan' ? 'selected' : '' }}>Prasmanan</option>
                        <option value="Box" {{ old('jenis') == 'Box' ? 'selected' : '' }}>Box</option>
                    </select>
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                    <select name="kategori" 
                            id="kategori" 
                            required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Kategori</option>
                        <option value="Pernikahan" {{ old('kategori') == 'Pernikahan' ? 'selected' : '' }}>Pernikahan</option>
                        <option value="Selamatan" {{ old('kategori') == 'Selamatan' ? 'selected' : '' }}>Selamatan</option>
                        <option value="Ulang Tahun" {{ old('kategori') == 'Ulang Tahun' ? 'selected' : '' }}>Ulang Tahun</option>
                        <option value="Studi Tour" {{ old('kategori') == 'Studi Tour' ? 'selected' : '' }}>Studi Tour</option>
                        <option value="Rapat" {{ old('kategori') == 'Rapat' ? 'selected' : '' }}>Rapat</option>
                    </select>
                </div>

                <!-- Jumlah Pax -->
                <div>
                    <label for="jumlah_pax" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Pax *</label>
                    <input type="number" 
                           name="jumlah_pax" 
                           id="jumlah_pax" 
                           value="{{ old('jumlah_pax') }}" 
                           min="1" 
                           required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Harga Paket -->
                <div>
                    <label for="harga_paket" class="block text-sm font-medium text-gray-700 mb-2">Harga Paket (Rp) *</label>
                    <input type="number" 
                           name="harga_paket" 
                           id="harga_paket" 
                           value="{{ old('harga_paket') }}" 
                           min="0" 
                           step="1000" 
                           required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Paket *</label>
                    <textarea name="deskripsi" 
                              id="deskripsi" 
                              rows="4" 
                              required 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('deskripsi') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Deskripsikan menu dan fasilitas yang termasuk dalam paket</p>
                </div>

                <!-- Foto 1 -->
                <div class="md:col-span-2">
                    <label for="foto1" class="block text-sm font-medium text-gray-700 mb-2">Foto Utama * (Max 2MB)</label>
                    <input type="file" 
                           name="foto1" 
                           id="foto1" 
                           accept="image/*" 
                           required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Foto 2 -->
                <div class="md:col-span-2">
                    <label for="foto2" class="block text-sm font-medium text-gray-700 mb-2">Foto Tambahan 1 (Opsional)</label>
                    <input type="file" 
                           name="foto2" 
                           id="foto2" 
                           accept="image/*" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Foto 3 -->
                <div class="md:col-span-2">
                    <label for="foto3" class="block text-sm font-medium text-gray-700 mb-2">Foto Tambahan 2 (Opsional)</label>
                    <input type="file" 
                           name="foto3" 
                           id="foto3" 
                           accept="image/*" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.paket.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Simpan Paket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection