<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->latest()
            ->paginate(10);
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Cek stok
        if ($peminjaman->barang->stok < $peminjaman->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        // Kurangi stok
        $peminjaman->barang->decrement('stok', $peminjaman->jumlah);
        
        // Update status
        $peminjaman->update(['status' => 'disetujui']);

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui!');
    }

    public function tolak(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status'         => 'ditolak',
            'catatan_admin'  => $request->catatan_admin,
        ]);

        return redirect()->back()->with('success', 'Peminjaman berhasil ditolak!');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Tambah stok kembali
        $peminjaman->barang->increment('stok', $peminjaman->jumlah);
        
        // Update status dan tanggal kembali aktual
        $peminjaman->update([
            'status'              => 'dikembalikan',
            'tgl_kembali_aktual'  => now(),
        ]);

        return redirect()->back()->with('success', 'Pengembalian berhasil dikonfirmasi!');
    }
}