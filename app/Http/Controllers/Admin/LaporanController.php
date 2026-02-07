<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Paket;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Default date range: current month
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-t');

        // Query pemesanan dengan filter tanggal
        $query = Pemesanan::with(['pelanggan', 'jenisPembayaran', 'detailPemesanans.paket'])
            ->whereBetween('tgl_pesanan', [$startDate, $endDate]);

        // Filter by status if provided
        if ($request->has('status') && $request->status != '') {
            $query->where('status_pesanan', $request->status);
        }

        $pemesanans = $query->get();

        // Total statistics
        $totalPendapatan = $pemesanans->sum('total_bayar');
        $totalPesanan = $pemesanans->count();
        $pesananSelesai = $pemesanans->where('status_pesanan', 'Tiba Ditujuan')->count();

        // Pendapatan per hari
        $pendapatanPerHari = Pemesanan::whereBetween('tgl_pesanan', [$startDate, $endDate])
            ->select(DB::raw('DATE(tgl_pesanan) as tanggal'), DB::raw('SUM(total_bayar) as total'))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // Pesanan per status
        $pesananPerStatus = Pemesanan::whereBetween('tgl_pesanan', [$startDate, $endDate])
            ->select('status_pesanan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_pesanan')
            ->get();

        // Paket terlaris
        $paketTerlaris = DB::table('detail_pemesanans')
            ->join('pakets', 'detail_pemesanans.id_paket', '=', 'pakets.id')
            ->join('pemesanans', 'detail_pemesanans.id_pemesanan', '=', 'pemesanans.id_pemesanan')
            ->whereBetween('pemesanans.tgl_pesanan', [$startDate, $endDate])
            ->select('pakets.id', 'pakets.nama_paket', 'pakets.jenis', 'pakets.kategori', DB::raw('SUM(detail_pemesanans.jumlah_paket) as total_terjual'))
            ->groupBy('pakets.id', 'pakets.nama_paket', 'pakets.jenis', 'pakets.kategori')
            ->orderBy('total_terjual', 'desc')
            ->limit(10)
            ->get();

        return view('admin.laporan.index', compact(
            'pemesanans',
            'totalPendapatan',
            'totalPesanan',
            'pesananSelesai',
            'pendapatanPerHari',
            'pesananPerStatus',
            'paketTerlaris',
            'startDate',
            'endDate'
        ));
    }

    public function exportExcel(Request $request)
    {
        // Implementasi export ke Excel
        // Bisa menggunakan Maatwebsite/Laravel-Excel package
    }

    public function exportPDF(Request $request)
    {
        // Implementasi export ke PDF
        // Bisa menggunakan Barryvdh/laravel-dompdf package
    }
}