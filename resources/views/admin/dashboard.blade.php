@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Admin</h1>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-3xl font-bold text-green-600">{{ $totalBarang }}</p>
        <p class="text-gray-500 text-sm mt-1">Total Barang</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-3xl font-bold text-blue-600">{{ $totalUser }}</p>
        <p class="text-gray-500 text-sm mt-1">Total User</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-3xl font-bold text-yellow-600">{{ $menunggu }}</p>
        <p class="text-gray-500 text-sm mt-1">Menunggu Approval</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-3xl font-bold text-purple-600">{{ $peminjamanAktif }}</p>
        <p class="text-gray-500 text-sm mt-1">Peminjaman Aktif</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center">
        <p class="text-3xl font-bold text-red-600">{{ $stokRendah }}</p>
        <p class="text-gray-500 text-sm mt-1">Stok Rendah</p>
    </div>
</div>

<!-- Info -->
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold text-gray-700 mb-2">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
    <p class="text-gray-500">Gunakan menu di sidebar untuk mengelola data inventaris sekolah.</p>
</div>
@endsection