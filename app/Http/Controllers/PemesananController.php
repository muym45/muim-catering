<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\JenisPembayaran;
use App\Models\Paket;
use App\Models\DetailPemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanans = Pemesanan::with(['pelanggan', 'jenisBayar'])->get();
        return view('pemesanan.index', compact('pemesanans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $jenis_pembayarans = JenisPembayaran::all();
        $pakets = Paket::all();
        return view('pemesanan.create', compact('pelanggans', 'jenis_pembayarans', 'pakets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id',
            'id_jenis_bayar' => 'required|exists:jenis_pembayarans,id',
            'tgl_pesanan' => 'required|date',
            'status_pesanan' => 'required|in:Menunggu Konfirmasi,Sedang Diproses,Menunggu Kuri',
            'total_bayar' => 'required|numeric|min:0',
            'detail_pemesanan' => 'required|array',
            'detail_pemesanan.*.id_paket' => 'required|exists:pakets,id',
            'detail_pemesanan.*.subtotal' => 'required|numeric|min:0',
        ]);

        $pemesanan = Pemesanan::create([
            'id_pelanggan' => $validated['id_pelanggan'],
            'id_jenis_bayar' => $validated['id_jenis_bayar'],
            'tgl_pesanan' => $validated['tgl_pesanan'],
            'status_pesanan' => $validated['status_pesanan'],
            'total_bayar' => $validated['total_bayar'],
        ]);

        foreach ($validated['detail_pemesanan'] as $detail) {
            DetailPemesanan::create([
                'id_pemesanan' => $pemesanan->id,
                'id_paket' => $detail['id_paket'],
                'subtotal' => $detail['subtotal'],
            ]);
        }

        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil ditambahkan.');
    }

    public function edit(Pemesanan $pemesanan)
    {
        $pemesanan->load('detailPemesanan.paket');
        $pelanggans = Pelanggan::all();
        $jenis_pembayarans = JenisPembayaran::all();
        $pakets = Paket::all();
        return view('pemesanan.edit', compact('pemesanan', 'pelanggans', 'jenis_pembayarans', 'pakets'));
    }

    public function update(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id',
            'id_jenis_bayar' => 'required|exists:jenis_pembayarans,id',
            'tgl_pesanan' => 'required|date',
            'status_pesanan' => 'required|in:Menunggu Konfirmasi,Sedang Diproses,Menunggu Kuri',
            'total_bayar' => 'required|numeric|min:0',
            'detail_pemesanan' => 'required|array',
            'detail_pemesanan.*.id_paket' => 'required|exists:pakets,id',
            'detail_pemesanan.*.subtotal' => 'required|numeric|min:0',
        ]);

        $pemesanan->update([
            'id_pelanggan' => $validated['id_pelanggan'],
            'id_jenis_bayar' => $validated['id_jenis_bayar'],
            'tgl_pesanan' => $validated['tgl_pesanan'],
            'status_pesanan' => $validated['status_pesanan'],
            'total_bayar' => $validated['total_bayar'],
        ]);

        $pemesanan->detailPemesanan()->delete(); // Hapus detail lama

        foreach ($validated['detail_pemesanan'] as $detail) {
            DetailPemesanan::create([
                'id_pemesanan' => $pemesanan->id,
                'id_paket' => $detail['id_paket'],
                'subtotal' => $detail['subtotal'],
            ]);
        }

        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil diperbarui.');
    }

    public function destroy(Pemesanan $pemesanan)
    {
        $pemesanan->detailPemesanan()->delete();
        $pemesanan->delete();
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dihapus.');
    }
}