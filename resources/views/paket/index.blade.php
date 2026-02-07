@extends('layouts.app')

@section('title', 'Daftar Paket')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Paket Catering</h2>
    <a href="{{ route('paket.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Tambah Paket</a>
</div>

<table class="min-w-full bg-white border rounded-lg overflow-hidden">
    <thead class="bg-gray-100">
        <tr>
            <th class="py-3 px-4 text-left">Nama</th>
            <th class="py-3 px-4 text-left">Jenis</th>
            <th class="py-3 px-4 text-left">Kategori</th>
            <th class="py-3 px-4 text-left">Harga</th>
            <th class="py-3 px-4 text-left">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pakets as $paket)
        <tr class="border-t">
            <td class="py-3 px-4">{{ $paket->nama_paket }}</td>
            <td class="py-3 px-4">{{ $paket->jenis }}</td>
            <td class="py-3 px-4">{{ $paket->kategori }}</td>
            <td class="py-3 px-4">Rp{{ number_format($paket->harga_paket, 0, ',', '.') }}</td>
            <td class="py-3 px-4">
                <a href="{{ route('paket.edit', $paket) }}" class="text-blue-600 hover:underline">Edit</a>
                |
                <form action="{{ route('paket.destroy', $paket) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection