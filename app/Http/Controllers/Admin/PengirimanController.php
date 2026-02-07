<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengiriman;
use App\Models\User;

class PengirimanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengiriman::with(['pemesanan.pelanggan', 'pemesanan.detailPemesanans.paket', 'kurir']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status_kirim', $request->status);
        }

        // Filter by kurir
        if ($request->has('kurir') && $request->kurir != '') {
            $query->where('id_user', $request->kurir);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('pemesanan', function($q) use ($request) {
                $q->where('no_resi', 'like', '%' . $request->search . '%')
                  ->orWhereHas('pelanggan', function($pq) use ($request) {
                      $pq->where('nama_pelanggan', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $pengirimans = $query->latest()->paginate(15);
        $pengirimans->appends($request->all());

        $kurirs = User::where('level', 'kurir')->get();

        return view('admin.pengiriman.index', compact('pengirimans', 'kurirs'));
    }

    public function show($id)
    {
        $pengiriman = Pengiriman::with([
            'pemesanan.pelanggan', 
            'pemesanan.jenisPembayaran',
            'pemesanan.detailPemesanans.paket',
            'kurir'
        ])->findOrFail($id);

        return view('admin.pengiriman.show', compact('pengiriman'));
    }
}