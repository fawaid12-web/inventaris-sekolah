@extends('layouts.user')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Peminjaman Saya</h1>
    <a href="{{ route('peminjaman.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Ajukan Peminjaman
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Kembali</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catatan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($peminjamans as $peminjaman)
            <tr>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $peminjaman->barang->nama_barang }}</td>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $peminjaman->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $peminjaman->tgl_pinjam }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $peminjaman->tgl_kembali_rencana }}</td>
                <td class="px-6 py-4 text-sm">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $peminjaman->status == 'menunggu' ? 'bg-yellow-100 text-yellow-700' :
                          ($peminjaman->status == 'disetujui' ? 'bg-blue-100 text-blue-700' :
                          ($peminjaman->status == 'dikembalikan' ? 'bg-green-100 text-green-700' :
                          'bg-red-100 text-red-700')) }}">
                        {{ ucfirst($peminjaman->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $peminjaman->catatan_admin ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-400">Belum ada peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $peminjamans->links() }}</div>
</div>
@endsection