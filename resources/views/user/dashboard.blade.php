@extends('layouts.user')

@section('content')

<h1 class="text-2xl font-bold mb-6" style="background: linear-gradient(90deg, #00ff88, #00b4d8); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
    Dashboard
</h1>

{{-- Welcome Card --}}
<div class="rounded-lg p-4 mb-6" style="background:#161b22; border:1px solid #30363d;">
    <h2 style="font-size:1rem; font-weight:600; color:#4ade80; margin-bottom:4px; word-break:break-word;">
        Selamat Datang, {{ auth()->user()->name }}! 👋
    </h2>
    <p class="text-gray-400 text-sm">Silakan pinjam barang inventaris sekolah melalui menu Katalog Barang.</p>
</div>

<h2 class="text-lg font-semibold text-green-400 mb-4">Peminjaman Terbaru Saya</h2>

{{-- Tabel Responsive --}}
<div class="rounded-lg mb-6" style="background:#161b22; border:1px solid #00ff8844;">

    {{-- Desktop: tabel biasa | Mobile: overflow scroll --}}
    <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table style="width:100%; min-width: 560px; border-collapse: collapse;">
    <thead style="background:#21262d;">
        <tr>
            <th style="padding:10px 12px; text-align:left; font-size:11px; font-weight:600; text-transform:uppercase; color:#00ff88; white-space:nowrap;">Barang</th>
            <th style="padding:10px 12px; text-align:center; font-size:11px; font-weight:600; text-transform:uppercase; color:#00ff88; white-space:nowrap;">Jml</th>
            <th style="padding:10px 12px; text-align:left; font-size:11px; font-weight:600; text-transform:uppercase; color:#00ff88; white-space:nowrap;">Tgl Pinjam</th>
            <th style="padding:10px 12px; text-align:left; font-size:11px; font-weight:600; text-transform:uppercase; color:#00ff88; white-space:nowrap;">Status</th>
        </tr>
    </thead>
            <tbody>
                @forelse($peminjamanSaya as $peminjaman)
                <tr style="border-top: 1px solid #30363d;">
                    <td style="padding:10px 16px; font-size:13px; color:#c9d1d9;">
                        {{ $peminjaman->barang->nama_barang }}
                    </td>
                    <td style="padding:10px 16px; font-size:13px; color:#c9d1d9;">
                        {{ $peminjaman->jumlah }}
                    </td>
                    <td style="padding:10px 16px; font-size:13px; color:#c9d1d9; white-space:nowrap;">
                        {{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d/m/Y') }}
                    </td>
                    <td style="padding:10px 16px;">
                        @php
                            $statusStyle = match($peminjaman->status) {
                                'menunggu'    => 'background:#854d0e33; color:#fbbf24; border:1px solid #854d0e66;',
                                'disetujui'   => 'background:#1e3a5f; color:#60a5fa; border:1px solid #1d4ed866;',
                                'dikembalikan'=> 'background:#14532d33; color:#4ade80; border:1px solid #15803d66;',
                                default       => 'background:#450a0a33; color:#f87171; border:1px solid #b91c1c66;',
                            };
                        @endphp
                        <span style="padding:3px 10px; border-radius:999px; font-size:11px; font-weight:600; {{ $statusStyle }}">
                            {{ ucfirst($peminjaman->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:24px; text-align:center; color:#00ff88; font-size:13px;">
                        Belum ada peminjaman
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('peminjaman.index') }}"
        style="color:#00b4d8; font-size:13px; text-decoration:none;"
        onmouseover="this.style.textDecoration='underline'"
        onmouseout="this.style.textDecoration='none'">
        Lihat semua peminjaman →
    </a>
</div>

@endsection