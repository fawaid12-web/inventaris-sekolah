@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Barang</h1>
    <a href="{{ route('admin.barang.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        + Tambah Barang
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Barang</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kondisi</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($barangs as $barang)
            <tr>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
                <td class="px-4 py-3">
                    @if($barang->foto)
                        <img src="{{ asset($barang->foto) }}" class="w-12 h-12 object-cover rounded">
                    @else
                        <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center text-gray-400 text-xs">No Foto</div>
                    @endif
                </td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $barang->nama_barang }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $barang->kode_barang }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $barang->kategori->nama_kategori }}</td>
                <td class="px-4 py-3 text-sm">
                    <span class="{{ $barang->stok <= 3 ? 'text-red-600 font-bold' : 'text-gray-700' }}">
                        {{ $barang->stok }}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $barang->kondisi == 'Baik' ? 'bg-green-100 text-green-700' : ($barang->kondisi == 'Rusak Ringan' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                        {{ $barang->kondisi }}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm flex gap-2">
                    <a href="{{ route('admin.barang.edit', $barang) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">Edit</a>
                    <form action="{{ route('admin.barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-4 text-center text-gray-400">Belum ada data barang</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $barangs->links() }}</div>
</div>
@endsection