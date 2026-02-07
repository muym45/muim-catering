<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::all();
        return view('paket.index', compact('pakets'));
    }

    public function create()
    {
        return view('paket.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'jenis' => 'required|in:Prasmanan,Box',
            'kategori' => 'required|in:Pernikahan,Selamatan,Ulang Tahun,Studi Tour,Rapat',
            'jumlah_pax' => 'required|integer|min:1',
            'harga_paket' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto1' => 'nullable|image|max:2048',
            'foto2' => 'nullable|image|max:2048',
            'foto3' => 'nullable|image|max:2048',
        ]);

        $paket = new Paket($validated);
        if ($request->hasFile('foto1')) {
            $paket->foto1 = $request->file('foto1')->store('pakets', 'public');
        }
        if ($request->hasFile('foto2')) {
            $paket->foto2 = $request->file('foto2')->store('pakets', 'public');
        }
        if ($request->hasFile('foto3')) {
            $paket->foto3 = $request->file('foto3')->store('pakets', 'public');
        }
        $paket->save();

        return redirect()->route('paket.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Paket $paket)
    {
        return view('paket.edit', compact('paket'));
    }

    public function update(Request $request, Paket $paket)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'jenis' => 'required|in:Prasmanan,Box',
            'kategori' => 'required|in:Pernikahan,Selamatan,Ulang Tahun,Studi Tour,Rapat',
            'jumlah_pax' => 'required|integer|min:1',
            'harga_paket' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto1' => 'nullable|image|max:2048',
            'foto2' => 'nullable|image|max:2048',
            'foto3' => 'nullable|image|max:2048',
        ]);

        $paket->update($validated);

        if ($request->hasFile('foto1')) {
            $paket->foto1 = $request->file('foto1')->store('pakets', 'public');
        }
        if ($request->hasFile('foto2')) {
            $paket->foto2 = $request->file('foto2')->store('pakets', 'public');
        }
        if ($request->hasFile('foto3')) {
            $paket->foto3 = $request->file('foto3')->store('pakets', 'public');
        }
        $paket->save();

        return redirect()->route('paket.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Paket $paket)
    {
        $paket->delete();
        return redirect()->route('paket.index')->with('success', 'Paket berhasil dihapus.');
    }
}