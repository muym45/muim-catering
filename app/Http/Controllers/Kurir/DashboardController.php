<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengiriman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $kurirId = Auth::guard('admin')->user()->id;

        $pengirimans = Pengiriman::where('id_user', $kurirId)
            ->with(['pemesanan.pelanggan', 'pemesanan.detailPemesanans.paket'])
            ->latest()
            ->paginate(10);

        $totalPengiriman = Pengiriman::where('id_user', $kurirId)->count();
        $pengirimanAktif = Pengiriman::where('id_user', $kurirId)
            ->where('status_kirim', 'Sedang Dikirim')
            ->count();
        $pengirimanSelesai = Pengiriman::where('id_user', $kurirId)
            ->where('status_kirim', 'Tiba Ditujuan')
            ->count();

        return view('kurir.dashboard.index', compact(
            'pengirimans',
            'totalPengiriman',
            'pengirimanAktif',
            'pengirimanSelesai'
        ));
    }
}