<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalUser = User::where('role', 'user')->count();
        $peminjamanAktif = Peminjaman::where('status', 'disetujui')->count();
        $menunggu = Peminjaman::where('status', 'menunggu')->count();
        $stokRendah = Barang::where('stok', '<=', 3)->count();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalUser',
            'peminjamanAktif',
            'menunggu',
            'stokRendah'
        ));
    }
}