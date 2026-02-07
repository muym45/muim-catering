<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisPembayaran;
use App\Models\DetailJenisPembayaran;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class JenisPembayaranController extends Controller
{
    public function index()
    {
        $jenisPembayarans = JenisPembayaran::with('detailJenisPembayarans')->latest()->paginate(10);
        return view('admin.jenis-pembayaran.index', compact('jenisPembayarans'));
    }

    public function create()
    {
        return view('admin.jenis-pembayaran.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'metode_pembayaran' => 'required|string|max:30|unique:jenis_pembayarans,metode_pembayaran',
            'detail' => 'required|array|min:1',
            'detail.*.no_rek' => 'required|string|max:25',
            'detail.*.tempat_bayar' => 'required|string|max:50',
            'detail.*.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'metode_pembayaran.required' => 'Metode pembayaran wajib diisi',
            'metode_pembayaran.unique' => 'Metode pembayaran sudah ada',
            'detail.required' => 'Minimal harus ada 1 detail pembayaran',
            'detail.*.no_rek.required' => 'Nomor rekening wajib diisi',
            'detail.*.tempat_bayar.required' => 'Tempat bayar wajib diisi',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Gunakan DB transaction untuk memastikan data konsisten
        DB::beginTransaction();
        try {
            // Buat jenis pembayaran
            $jenisPembayaran = JenisPembayaran::create([
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            // Refresh model untuk memastikan ID ter-load
            $jenisPembayaran = $jenisPembayaran->fresh();

            // Validasi ID
            if (!$jenisPembayaran->id_jenis_pembayaran) {
                throw new \Exception('Gagal mendapatkan ID jenis pembayaran');
            }

            // Simpan detail pembayaran
            if ($request->has('detail')) {
                foreach ($request->detail as $detail) {
                    $logoPath = null;
                    if (isset($detail['logo']) && $detail['logo']) {
                        $logoPath = $detail['logo']->store('logo_pembayaran', 'public');
                    }

                    DetailJenisPembayaran::create([
                        'id_jenis_pembayaran' => $jenisPembayaran->id_jenis_pembayaran,
                        'no_rek' => $detail['no_rek'],
                        'tempat_bayar' => $detail['tempat_bayar'],
                        'logo' => $logoPath,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.jenis-pembayaran.index')->with('success', 'Metode pembayaran berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function show($id)
    {
        $jenisPembayaran = JenisPembayaran::with('detailJenisPembayarans')->findOrFail($id);
        return view('admin.jenis-pembayaran.show', compact('jenisPembayaran'));
    }

    public function edit($id)
    {
        $jenisPembayaran = JenisPembayaran::with('detailJenisPembayarans')->findOrFail($id);
        return view('admin.jenis-pembayaran.edit', compact('jenisPembayaran'));
    }

    public function update(Request $request, $id)
    {
        $jenisPembayaran = JenisPembayaran::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'metode_pembayaran' => 'required|string|max:30|unique:jenis_pembayarans,metode_pembayaran,' . $id . ',id_jenis_pembayaran',
            'detail' => 'required|array|min:1',
            'detail.*.no_rek' => 'required|string|max:25',
            'detail.*.tempat_bayar' => 'required|string|max:50',
            'detail.*.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'metode_pembayaran.required' => 'Metode pembayaran wajib diisi',
            'detail.required' => 'Minimal harus ada 1 detail pembayaran',
            'detail.*.no_rek.required' => 'Nomor rekening wajib diisi',
            'detail.*.tempat_bayar.required' => 'Tempat bayar wajib diisi',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $jenisPembayaran->update([
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            // Delete old detail yang tidak ada di request
            $currentDetailIds = collect($request->detail)->pluck('id')->filter()->toArray();
            DetailJenisPembayaran::where('id_jenis_pembayaran', $jenisPembayaran->id_jenis_pembayaran)
                ->whereNotIn('id_detail_jenis', $currentDetailIds)
                ->delete();

            // Update or create detail
            if ($request->has('detail')) {
                foreach ($request->detail as $detail) {
                    $logoPath = null;
                    
                    if (isset($detail['logo']) && $detail['logo'] instanceof \Illuminate\Http\UploadedFile) {
                        // Delete old logo if exists
                        if (isset($detail['id']) && $detail['id']) {
                            $oldDetail = DetailJenisPembayaran::find($detail['id']);
                            if ($oldDetail && $oldDetail->logo && Storage::disk('public')->exists($oldDetail->logo)) {
                                Storage::disk('public')->delete($oldDetail->logo);
                            }
                        }
                        $logoPath = $detail['logo']->store('logo_pembayaran', 'public');
                    }

                    if (isset($detail['id']) && $detail['id']) {
                        // Update existing
                        $updateData = [
                            'no_rek' => $detail['no_rek'],
                            'tempat_bayar' => $detail['tempat_bayar'],
                        ];
                        
                        if ($logoPath) {
                            $updateData['logo'] = $logoPath;
                        }
                        
                        DetailJenisPembayaran::where('id_detail_jenis', $detail['id'])->update($updateData);
                    } else {
                        // Create new
                        DetailJenisPembayaran::create([
                            'id_jenis_pembayaran' => $jenisPembayaran->id_jenis_pembayaran,
                            'no_rek' => $detail['no_rek'],
                            'tempat_bayar' => $detail['tempat_bayar'],
                            'logo' => $logoPath,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.jenis-pembayaran.index')->with('success', 'Metode pembayaran berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy($id)
    {
        $jenisPembayaran = JenisPembayaran::findOrFail($id);
        
        // Delete all detail logos first
        foreach ($jenisPembayaran->detailJenisPembayarans as $detail) {
            if ($detail->logo && Storage::disk('public')->exists($detail->logo)) {
                Storage::disk('public')->delete($detail->logo);
            }
        }

        $jenisPembayaran->delete();

        return redirect()->route('admin.jenis-pembayaran.index')->with('success', 'Metode pembayaran berhasil dihapus!');
    }
}