<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengiriman;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PengirimanController extends Controller
{
    public function index(Request $request)
    {
        $kurirId = Auth::guard('admin')->user()->id;
        $query = Pengiriman::where('id_user', $kurirId)
            ->with(['pemesanan.pelanggan', 'pemesanan.detailPemesanans.paket']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status_kirim', $request->status);
        }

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
        return view('kurir.pengiriman.index', compact('pengirimans'));
    }

    public function show($id)
    {
        $pengiriman = Pengiriman::with([
            'pemesanan.pelanggan', 
            'pemesanan.jenisPembayaran',
            'pemesanan.detailPemesanans.paket',
            'kurir'
        ])->findOrFail($id);

        if ($pengiriman->id_user != Auth::guard('admin')->user()->id) {
            abort(403);
        }

        return view('kurir.pengiriman.show', compact('pengiriman'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status_kirim' => 'required|in:Sedang Dikirim,Tiba Ditujuan',
            'bukti_foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $pengiriman = Pengiriman::findOrFail($id);

        if ($pengiriman->id_user != Auth::guard('admin')->user()->id) {
            abort(403);
        }

        DB::beginTransaction();
        try {
            $updateData = [
                'status_kirim' => $request->status_kirim,
            ];

            if ($request->hasFile('bukti_foto')) {
                if ($pengiriman->bukti_foto && Storage::disk('public')->exists($pengiriman->bukti_foto)) {
                    Storage::disk('public')->delete($pengiriman->bukti_foto);
                }
                $updateData['bukti_foto'] = $request->file('bukti_foto')->store('bukti_pengiriman', 'public');
            }

            if ($request->status_kirim === 'Tiba Ditujuan' && !$pengiriman->tgl_liba) {
                $updateData['tgl_liba'] = now();
                $pengiriman->pemesanan->update(['status_pesanan' => 'Tiba Ditujuan']);
            }

            $pengiriman->update($updateData);
            DB::commit();
            return back()->with('success', 'Status pengiriman berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}