@extends('layouts.app')

@section('title', 'Tambah Paket')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Tambah Paket Baru</h2>

    <form method="POST" action="{{ route('paket.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label>Nama Paket</label>
                <input type="text" name="nama_paket" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label>Jenis</label>
                <select name="jenis" class="w-full border rounded px-3 py-2" required>
                    <option value="Prasmanan">Prasmanan</option>
                    <option value="Box">Box</option>
                </select>
            </div>
            <div>
                <label>Kategori</label>
                <select name="kategori" class="w-full border rounded px-3 py-2" required>
                    <option value="Pernikahan">Pernikahan</option>
                    <option value="Selamatan">Selamatan</option>
                    <option value="Ulang Tahun">Ulang Tahun</option>
                    <option value="Studi Tour">Studi Tour</option>
                    <option value="Rapat">Rapat</option>
                </select>
            </div>
            <div>
                <label>Jumlah Pax</label>
                <input type="number" name="jumlah_pax" min="1" class="w-full border rounded px-3 py-2" required>
            </div>
            <div>
                <label>Harga Paket</label>
                <input type="number" step="0.01" name="harga_paket" class="w-full border rounded px-3 py-2" required>
            </div>
        </div>

        <div class="mb-4">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full border rounded px-3 py-2" required></textarea>
        </div>

        <div class="mb-4">
            <label>Foto 1</label>
            <input type="file" name="foto1" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label>Foto 2</label>
            <input type="file" name="foto2" class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-6">
            <label>Foto 3</label>
            <input type="file" name="foto3" class="w-full border rounded px-3 py-2">
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Simpan</button>
        <a href="{{ route('paket.index') }}" class="ml-2 text-gray-600 hover:text-gray-800">Batal</a>
    </form>
</div>
@endsection