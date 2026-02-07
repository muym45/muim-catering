<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Pengiriman;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Validator;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemesanan::with(['pelanggan', 'jenisPembayaran']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status_pesanan', $request->status);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('tgl_pesanan', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('tgl_pesanan', '<=', $request->end_date);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where('no_resi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('pelanggan', function($q) use ($request) {
                      $q->where('nama_pelanggan', 'like', '%' . $request->search . '%')
                        ->orWhere('email', 'like', '%' . $request->search . '%');
                  });
        }

        $pemesanans = $query->latest()->paginate(15);
        $pemesanans->appends($request->all());

        return view('admin.pemesanan.index', compact('pemesanans'));
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with([
            'pelanggan', 
            'jenisPembayaran.detailJenisPembayarans',
            'detailPemesanans.paket',
            'pengiriman.kurir'
        ])->findOrFail($id);

        $kurirs = User::where('level', 'kurir')->get();

        return view('admin.pemesanan.show', compact('pemesanan', 'kurirs'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status_pesanan' => 'required|in:Menunggu Konfirmasi,Sedang Diproses,Menunggu Kurir,Sedang Dikirim,Tiba Ditujuan',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $pemesanan = Pemesanan::findOrFail($id);
        $oldStatus = $pemesanan->status_pesanan;
        $newStatus = $request->status_pesanan;

        $pemesanan->update([
            'status_pesanan' => $newStatus,
        ]);

        // Auto create pengiriman when status changes to "Menunggu Kurir"
        if ($oldStatus !== 'Menunggu Kurir' && $newStatus === 'Menunggu Kurir') {
            // Delete existing pengiriman if any
            if ($pemesanan->pengiriman) {
                $pemesanan->pengiriman->delete();
            }
        }

        // If status changes to "Sedang Dikirim" and no pengiriman, create one
        if ($newStatus === 'Sedang Dikirim' && !$pemesanan->pengiriman && $request->has('id_user')) {
            Pengiriman::create([
                'tgl_kirim' => now(),
                'status_kirim' => 'Sedang Dikirim',
                'id_pesan' => $pemesanan->id_pemesanan,
                'id_user' => $request->id_user,
            ]);
        }

        // If status is "Tiba Ditujuan" and has pengiriman, update pengiriman
        if ($newStatus === 'Tiba Ditujuan' && $pemesanan->pengiriman) {
            $pemesanan->pengiriman->update([
                'status_kirim' => 'Tiba Ditujuan',
                'tgl_liba' => now(),
            ]);
        }

        return back()->with('success', 'Status pesanan berhasil diupdate!');
    }

    public function assignKurir(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_user' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $pemesanan = Pemesanan::findOrFail($id);

        // Create or update pengiriman
        if ($pemesanan->pengiriman) {
            $pemesanan->pengiriman->update([
                'id_user' => $request->id_user,
            ]);
        } else {
            Pengiriman::create([
                'tgl_kirim' => now(),
                'status_kirim' => 'Sedang Dikirim',
                'id_pesan' => $pemesanan->id_pemesanan,
                'id_user' => $request->id_user,
            ]);
        }

        // Update status to "Sedang Dikirim"
        $pemesanan->update([
            'status_pesanan' => 'Sedang Dikirim',
        ]);

        return back()->with('success', 'Kurir berhasil diassign!');
    }

    public function printInvoice($id)
    {
        $pemesanan = Pemesanan::with([
            'pelanggan', 
            'jenisPembayaran',
            'detailPemesanans.paket'
        ])->findOrFail($id);

        return view('admin.pemesanan.invoice', compact('pemesanan'));
    }
}