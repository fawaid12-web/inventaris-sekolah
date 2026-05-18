@extends('layouts.user')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h1>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-700 mb-1">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
    <p class="text-gray-500">Silakan pinjam barang inventaris sekolah melalui menu Katalog Barang.</p>
</div>

<h2 class="text-lg font-semibold text-gray-700 mb-4">Peminjaman Terbaru Saya</h2>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($peminjamanSaya as $peminjaman)
            <tr>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $peminjaman->barang->nama_barang }}</td>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $peminjaman->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $peminjaman->tgl_pinjam }}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $peminjaman->status == 'menunggu' ? 'bg-yellow-100 text-yellow-700' :
                          ($peminjaman->status == 'disetujui' ? 'bg-blue-100 text-blue-700' :
                          ($peminjaman->status == 'dikembalikan' ? 'bg-green-100 text-green-700' :
                          'bg-red-100 text-red-700')) }}">
                        {{ ucfirst($peminjaman->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-gray-400">Belum ada peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    <a href="{{ route('peminjaman.index') }}" class="text-blue-600 hover:underline text-sm">Lihat semua peminjaman →</a>
</div>
@endsection