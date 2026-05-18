<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('kategori')->latest()->paginate(10);
        return view('admin.barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'nama_barang'  => 'required|min:3',
            'kode_barang'  => 'required|unique:barangs,kode_barang',
            'stok'         => 'required|integer|min:0',
            'kondisi'      => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'lokasi'       => 'nullable',
            'deskripsi'    => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('images/barang'), $filename);
             $data['foto'] = 'images/barang/'.$filename;
}
        Barang::create($data);
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('admin.barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kategori_id'  => 'required|exists:kategoris,id',
            'nama_barang'  => 'required|min:3',
            'kode_barang'  => 'required|unique:barangs,kode_barang,'.$barang->id,
            'stok'         => 'required|integer|min:0',
            'kondisi'      => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'lokasi'       => 'nullable',
            'deskripsi'    => 'nullable',
        ]);

        $data = $request->all();

       if ($request->hasFile('foto')) {
        if ($barang->foto && file_exists(public_path($barang->foto))) {
        unlink(public_path($barang->foto));
    }
     $file = $request->file('foto');
         $filename = time().'.'.$file->getClientOriginalExtension();
         $file->move(public_path('images/barang'), $filename);
         $data['foto'] = 'images/barang/'.$filename;
}
        $barang->update($data);
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }
        $barang->delete();
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}