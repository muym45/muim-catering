<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalPemesanan = Pemesanan::count();
        $totalPelanggan = Pelanggan::count();
        $totalPaket = Paket::count();
        $totalKurir = User::where('level', 'kurir')->count();

        // Pemesanan per status
        $pemesananMenunggu = Pemesanan::where('status_pesanan', 'Menunggu Konfirmasi')->count();
        $pemesananProses = Pemesanan::where('status_pesanan', 'Sedang Diproses')->count();
        $pemesananKirim = Pemesanan::where('status_pesanan', 'Sedang Dikirim')->count();
        $pemesananSelesai = Pemesanan::where('status_pesanan', 'Tiba Ditujuan')->count();

        // Pemesanan terbaru dengan eager loading yang benar
        $pemesananTerbaru = Pemesanan::with([
            'pelanggan', 
            'jenisPembayaran',
            'detailPemesanans.paket',
            'pengiriman.kurir' => function($query) {
                $query->whereNotNull('id_user'); // Filter hanya yang ada kurirnya
            }
        ])
        ->latest()
        ->take(10)
        ->get();

        // Total pendapatan
        $totalPendapatan = Pemesanan::sum('total_bayar');

        return view('admin.dashboard.index', compact(
            'totalPemesanan',
            'totalPelanggan',
            'totalPaket',
            'totalKurir',
            'pemesananMenunggu',
            'pemesananProses',
            'pemesananKirim',
            'pemesananSelesai',
            'pemesananTerbaru',
            'totalPendapatan'
        ));
    }
}