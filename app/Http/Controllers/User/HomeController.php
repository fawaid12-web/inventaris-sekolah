<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;

class HomeController extends Controller
{
    public function index()
    {
        $peminjamanSaya = Peminjaman::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('peminjamanSaya'));
    }

    public function katalog()
    {
        $barangs = Barang::with('kategori')
            ->where('stok', '>', 0)
            ->latest()
            ->get();

        return view('user.katalog', compact('barangs'));
    }
}