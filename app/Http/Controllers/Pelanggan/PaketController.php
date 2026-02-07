<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket;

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
            $query->where('nama_paket', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        $pakets = $query->latest()->paginate(12);
        $pakets->appends($request->all());

        // Get unique kategori dan jenis untuk filter
        $kategoris = Paket::distinct()->pluck('kategori');
        $jenisList = Paket::distinct()->pluck('jenis');

        return view('pelanggan.paket.index', compact('pakets', 'kategoris', 'jenisList'));
    }

    public function show($id)
    {
        $paket = Paket::with('detailPemesanans')->findOrFail($id);
        
        // Get related pakets (same kategori)
        $relatedPakets = Paket::where('kategori', $paket->kategori)
            ->where('id', '!=', $paket->id)
            ->take(4)
            ->get();

        return view('pelanggan.paket.show', compact('paket', 'relatedPakets'));
    }
}