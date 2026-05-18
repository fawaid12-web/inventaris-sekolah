@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Peminjaman</h1>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peminjam</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Kembali</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($peminjamans as $peminjaman)
            <tr>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $loop->iteration }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $peminjaman->user->name }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $peminjaman->barang->nama_barang }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $peminjaman->jumlah }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $peminjaman->tgl_pinjam }}</td>
                <td class="px-4 py-3 text-sm text-gray-500">{{ $peminjaman->tgl_kembali_rencana }}</td>
                <td class="px-4 py-3 text-sm">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $peminjaman->status == 'menunggu' ? 'bg-yellow-100 text-yellow-700' :
                          ($peminjaman->status == 'disetujui' ? 'bg-blue-100 text-blue-700' :
                          ($peminjaman->status == 'dikembalikan' ? 'bg-green-100 text-green-700' :
                          'bg-red-100 text-red-700')) }}">
                        {{ ucfirst($peminjaman->status) }}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm">
                    @if($peminjaman->status == 'menunggu')
                        <form action="{{ route('admin.peminjaman.approve', $peminjaman->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 text-xs">Setujui</button>
                        </form>
                        <button onclick="document.getElementById('tolak-{{ $peminjaman->id }}').classList.toggle('hidden')"
                            class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 text-xs">Tolak</button>

                        <!-- Form Tolak -->
                        <div id="tolak-{{ $peminjaman->id }}" class="hidden mt-2">
                            <form action="{{ route('admin.peminjaman.tolak', $peminjaman->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="catatan_admin" placeholder="Alasan penolakan..."
                                    class="w-full border border-gray-300 rounded px-2 py-1 text-xs mb-1">
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs">Kirim</button>
                            </form>
                        </div>

                    @elseif($peminjaman->status == 'disetujui')
                        <form action="{{ route('admin.peminjaman.kembalikan', $peminjaman->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-purple-500 text-white px-3 py-1 rounded hover:bg-purple-600 text-xs">Konfirmasi Kembali</button>
                        </form>

                    @else
                        <span class="text-gray-400 text-xs">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-4 text-center text-gray-400">Belum ada data peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $peminjamans->links() }}</div>
</div>
@endsection