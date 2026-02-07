<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\DetailPemesanan;
use App\Models\Paket;
use App\Models\JenisPembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    public function index()
    {
        $pelangganId = Auth::guard('pelanggan')->user()->id_pelanggan;
        $pemesanans = Pemesanan::where('id_pelanggan', $pelangganId)
            ->with(['detailPemesanans.paket', 'jenisPembayaran'])
            ->latest()
            ->paginate(10);
        return view('pelanggan.pemesanan.index', compact('pemesanans'));
    }

    public function create(Request $request)
    {
        $selectedPaket = $request->has('paket_id') ? Paket::find($request->paket_id) : null;
        $pakets = Paket::all();
        $jenisPembayarans = JenisPembayaran::with('detailJenisPembayarans')->get();
        return view('pelanggan.pemesanan.create', compact('selectedPaket', 'pakets', 'jenisPembayarans'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'paket_id' => 'required|array|min:1',
            'paket_id.*' => 'required|exists:pakets,id',
            'jumlah_paket' => 'required|array|min:1',
            'jumlah_paket.*' => 'required|integer|min:1',
            'id_jenis_bayar' => 'required|exists:jenis_pembayarans,id_jenis_pembayaran',
            'tgl_pesanan' => 'required|date|after_or_equal:today',
        ], [
            'paket_id.required' => 'Pilih minimal 1 paket catering',
            'jumlah_paket.required' => 'Jumlah paket wajib diisi',
            'jumlah_paket.*.required' => 'Jumlah paket tidak boleh kosong',
            'jumlah_paket.*.integer' => 'Jumlah paket harus angka',
            'jumlah_paket.*.min' => 'Jumlah paket minimal 1',
            'id_jenis_bayar.required' => 'Pilih metode pembayaran',
            'tgl_pesanan.required' => 'Tanggal pesanan wajib diisi',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $totalBayar = 0;
            foreach ($request->paket_id as $index => $paketId) {
                $paket = Paket::find($paketId);
                $jumlah = $request->jumlah_paket[$index];
                $totalBayar += $paket->harga_paket * $jumlah;
            }

            $noResi = 'CM-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $pemesanan = Pemesanan::create([
                'id_pelanggan' => Auth::guard('pelanggan')->user()->id_pelanggan,
                'id_jenis_bayar' => $request->id_jenis_bayar,
                'no_resi' => $noResi,
                'tgl_pesanan' => $request->tgl_pesanan,
                'status_pesanan' => 'Menunggu Konfirmasi',
                'total_bayar' => $totalBayar,
            ]);

            foreach ($request->paket_id as $index => $paketId) {
                DetailPemesanan::create([
                    'id_pemesanan' => $pemesanan->id_pemesanan,
                    'id_paket' => $paketId,
                    'jumlah_paket' => $request->jumlah_paket[$index], // ✅ CRITICAL: Kirim jumlah_paket
                ]);
            }

            DB::commit();
            session(['last_pemesanan' => $pemesanan->id_pemesanan]);
            return redirect()->route('pelanggan.pemesanan.success', $pemesanan->id_pemesanan);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with([
            'pelanggan', 
            'jenisPembayaran.detailJenisPembayarans',
            'detailPemesanans.paket',
            'pengiriman.kurir'
        ])->findOrFail($id);

        if ($pemesanan->id_pelanggan != Auth::guard('pelanggan')->user()->id_pelanggan) {
            abort(403);
        }

        return view('pelanggan.pemesanan.show', compact('pemesanan'));
    }

    public function success($id)
    {
        $pemesanan = Pemesanan::with([
            'jenisPembayaran.detailJenisPembayarans',
            'detailPemesanans.paket'
        ])->findOrFail($id);

        if ($pemesanan->id_pelanggan != Auth::guard('pelanggan')->user()->id_pelanggan) {
            abort(403);
        }

        return view('pelanggan.pemesanan.success', compact('pemesanan'));
    }
}