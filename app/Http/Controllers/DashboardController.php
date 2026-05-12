<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Filter berdasarkan search nama
        if ($request->search) {
            $query->where('nama', 'like', "%{$request->search}%");
        }

        // Filter berdasarkan kategori
        if ($request->kategori_id) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $barangs = $query->paginate(10)->withQueryString();

        // Stat cards
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $stokMenipis = Barang::where('jumlah_stok', '<', 20)
            ->where('jumlah_stok', '>', 0)
            ->count();
        $stokHabis = Barang::where('jumlah_stok', 0)->count();

        // Daftar kategori untuk filter dropdown
        $kategoris = Kategori::all();

        return view('dashboard.index', compact(
            'barangs',
            'totalBarang',
            'totalKategori',
            'stokMenipis',
            'stokHabis',
            'kategoris'
        ));
    }
}
