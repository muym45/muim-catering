<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $pelangganId = Auth::guard('pelanggan')->user()->id_pelanggan;
        
        $pemesanans = Pemesanan::where('id_pelanggan', $pelangganId)
            ->with(['detailPemesanans.paket', 'jenisPembayaran'])
            ->latest()
            ->paginate(10);

        $totalPemesanan = Pemesanan::where('id_pelanggan', $pelangganId)->count();
        $pemesananAktif = Pemesanan::where('id_pelanggan', $pelangganId)
            ->where('status_pesanan', '!=', 'Tiba Ditujuan')
            ->count();

        return view('pelanggan.dashboard.index', compact('pemesanans', 'totalPemesanan', 'pemesananAktif'));
    }
}