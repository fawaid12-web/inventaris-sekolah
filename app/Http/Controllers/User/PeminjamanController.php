<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('barang')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('user.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->get();
        return view('user.peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'          => 'required|exists:barangs,id',
            'jumlah'             => 'required|integer|min:1',
            'tgl_pinjam'         => 'required|date',
            'tgl_kembali_rencana'=> 'required|date|after:tgl_pinjam',
            'keperluan'          => 'required|min:5',
        ]);

        // Cek stok
        $barang = Barang::findOrFail($request->barang_id);
        if ($barang->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok barang tidak mencukupi!');
        }

        Peminjaman::create([
            'user_id'             => auth()->id(),
            'barang_id'           => $request->barang_id,
            'jumlah'              => $request->jumlah,
            'tgl_pinjam'          => $request->tgl_pinjam,
            'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
            'keperluan'           => $request->keperluan,
            'status'              => 'menunggu',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }
}