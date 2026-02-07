<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class PaketController extends Controller
{
    public function index(Request $request)
    {
        $query = Paket::query();

        // Filter berdasarkan jenis
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis', $request->jenis);
        }

        // Filter berdasarkan kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_paket', 'like', '%' . $request->search . '%');
        }

        $pakets = $query->latest()->paginate(10);
        $pakets->appends($request->all());

        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('admin.paket.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_paket' => 'required|string|max:50',
            'jenis' => 'required|in:Prasmanan,Box',
            'kategori' => 'required|in:Pernikahan,Selamatan,Ulang Tahun,Studi Tour,Rapat',
            'jumlah_pax' => 'required|integer|min:1',
            'harga_paket' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto1' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_paket.required' => 'Nama paket wajib diisi',
            'jenis.required' => 'Jenis paket wajib dipilih',
            'kategori.required' => 'Kategori paket wajib dipilih',
            'jumlah_pax.required' => 'Jumlah pax wajib diisi',
            'harga_paket.required' => 'Harga paket wajib diisi',
            'deskripsi.required' => 'Deskripsi paket wajib diisi',
            'foto1.required' => 'Foto utama wajib diupload',
            'foto1.image' => 'Foto utama harus berupa gambar',
            'foto1.max' => 'Ukuran foto utama maksimal 2MB',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Upload foto
        $foto1Path = $request->file('foto1')->store('paket', 'public');
        $foto2Path = $request->foto2 ? $request->file('foto2')->store('paket', 'public') : null;
        $foto3Path = $request->foto3 ? $request->file('foto3')->store('paket', 'public') : null;

        Paket::create([
            'nama_paket' => $request->nama_paket,
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'jumlah_pax' => $request->jumlah_pax,
            'harga_paket' => $request->harga_paket,
            'deskripsi' => $request->deskripsi,
            'foto1' => $foto1Path,
            'foto2' => $foto2Path,
            'foto3' => $foto3Path,
        ]);

        return redirect()->route('admin.paket.index')->with('success', 'Paket catering berhasil ditambahkan!');
    }

    public function show($id)
    {
        $paket = Paket::findOrFail($id);
        return view('admin.paket.show', compact('paket'));
    }

    public function edit($id)
    {
        $paket = Paket::findOrFail($id);
        return view('admin.paket.edit', compact('paket'));
    }

    public function update(Request $request, $id)
    {
        $paket = Paket::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_paket' => 'required|string|max:50',
            'jenis' => 'required|in:Prasmanan,Box',
            'kategori' => 'required|in:Pernikahan,Selamatan,Ulang Tahun,Studi Tour,Rapat',
            'jumlah_pax' => 'required|integer|min:1',
            'harga_paket' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'nama_paket.required' => 'Nama paket wajib diisi',
            'jenis.required' => 'Jenis paket wajib dipilih',
            'kategori.required' => 'Kategori paket wajib dipilih',
            'jumlah_pax.required' => 'Jumlah pax wajib diisi',
            'harga_paket.required' => 'Harga paket wajib diisi',
            'deskripsi.required' => 'Deskripsi paket wajib diisi',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Handle upload foto
        $updateData = [
            'nama_paket' => $request->nama_paket,
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'jumlah_pax' => $request->jumlah_pax,
            'harga_paket' => $request->harga_paket,
            'deskripsi' => $request->deskripsi,
        ];

        if ($request->hasFile('foto1')) {
            // Delete old foto
            if ($paket->foto1 && Storage::disk('public')->exists($paket->foto1)) {
                Storage::disk('public')->delete($paket->foto1);
            }
            $updateData['foto1'] = $request->file('foto1')->store('paket', 'public');
        }

        if ($request->hasFile('foto2')) {
            if ($paket->foto2 && Storage::disk('public')->exists($paket->foto2)) {
                Storage::disk('public')->delete($paket->foto2);
            }
            $updateData['foto2'] = $request->file('foto2')->store('paket', 'public');
        }

        if ($request->hasFile('foto3')) {
            if ($paket->foto3 && Storage::disk('public')->exists($paket->foto3)) {
                Storage::disk('public')->delete($paket->foto3);
            }
            $updateData['foto3'] = $request->file('foto3')->store('paket', 'public');
        }

        $paket->update($updateData);

        return redirect()->route('admin.paket.index')->with('success', 'Paket catering berhasil diupdate!');
    }

    public function destroy($id)
    {
        $paket = Paket::findOrFail($id);

        // Delete foto from storage
        if ($paket->foto1 && Storage::disk('public')->exists($paket->foto1)) {
            Storage::disk('public')->delete($paket->foto1);
        }
        if ($paket->foto2 && Storage::disk('public')->exists($paket->foto2)) {
            Storage::disk('public')->delete($paket->foto2);
        }
        if ($paket->foto3 && Storage::disk('public')->exists($paket->foto3)) {
            Storage::disk('public')->delete($paket->foto3);
        }

        $paket->delete();

        return redirect()->route('admin.paket.index')->with('success', 'Paket catering berhasil dihapus!');
    }
}