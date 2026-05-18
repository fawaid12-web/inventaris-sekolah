@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Data Kategori</h1>
    <a href="{{ route('admin.kategori.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        + Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Kategori</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deskripsi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($kategoris as $kategori)
            <tr>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $kategori->nama_kategori }}</td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $kategori->deskripsi ?? '-' }}</td>
                <td class="px-6 py-4 text-sm flex gap-2">
                    <a href="{{ route('admin.kategori.edit', $kategori) }}" class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">Edit</a>
                    <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-gray-400">Belum ada data kategori</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $kategoris->links() }}</div>
</div>
@endsection