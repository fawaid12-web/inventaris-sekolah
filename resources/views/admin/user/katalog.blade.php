@extends('layouts.user')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Katalog Barang</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse($barangs as $barang)
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($barang->foto)
            <img src="{{ asset('storage/'.$barang->foto) }}" class="w-full h-40 object-cover">
        @else
            <div class="w-full h-40 bg-gray-200 flex items-center justify-center text-gray-400">
                📦 No Foto
            </div>
        @endif
        <div class="p-4">
            <h3 class="font-semibold text-gray-800">{{ $barang->nama_barang }}</h3>
            <p class="text-sm text-gray-500 mb-1">{{ $barang->kategori->nama_kategori }}</p>
            <p class="text-sm text-gray-500 mb-3">Lokasi: {{ $barang->lokasi ?? '-' }}</p>
            <div class="flex justify-between items-center">
                <span class="text-sm font-medium text-green-600">Stok: {{ $barang->stok }}</span>
                <a href="{{ route('peminjaman.create') }}?barang_id={{ $barang->id }}"
                    class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                    Pinjam
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center text-gray-400 py-10">Belum ada barang tersedia</div>
    @endforelse
</div>
@endsection