@extends('layouts.app_admin')
@section('title', 'Manajemen Kelas')

@section('content')
<h2 class="text-2xl font-bold mb-4">📘 Manajemen Kelas</h2>

{{-- 🔽 Filter Dropdown --}}
<form method="GET" action="{{ route('admin.classes') }}" class="mb-6 flex space-x-4">
    <div>
        <label class="block text-sm font-semibold mb-1">Pilih Jenjang:</label>
        <select name="jenjang" class="p-2 border rounded w-40">
            <option value="">Semua</option>
            @foreach ($jenjangList as $jenjang)
                <option value="{{ $jenjang }}" {{ $filterJenjang == $jenjang ? 'selected' : '' }}>
                    {{ strtoupper($jenjang) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Pilih Mapel:</label>
        <select name="mapel_id" class="p-2 border rounded w-48">
            <option value="">Semua</option>
            @foreach ($mapelList as $mapel)
                <option value="{{ $mapel->mapel_id }}" {{ $filterMapel == $mapel->mapel_id ? 'selected' : '' }}>
                    {{ $mapel->nama_mapel }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex items-end">
        <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
            Tampilkan
        </button>
    </div>
</form>

{{-- 🔽 Daftar kelas --}}
@foreach ($kelasList as $kelas)
<div class="bg-white shadow p-4 mb-4 rounded">
    <h3 class="font-bold text-green-700">
        {{ strtoupper($kelas->jenjang) }} - {{ $kelas->mapel->nama_mapel }}
    </h3>
    <p>Harga: Rp {{ number_format($kelas->harga, 0, ',', '.') }}</p>

    <table class="min-w-full mt-2 border">
        <thead>
            <tr class="bg-green-600 text-white">
                <th class="p-2">Nama Siswa</th>
                <th class="p-2">Durasi</th>
                <th class="p-2">Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Filter hanya siswa yang sudah membayar
                $pendaftaranBerhasil = $kelas->pendaftaran->filter(function($p) {
                    return $p->transaksi && in_array(strtolower($p->transaksi->status_bayar), ['paid', 'berhasil']);
                });
            @endphp

            @forelse($pendaftaranBerhasil as $p)
                <tr class="text-center border-t">
                    <td>{{ $p->siswa->nama ?? '-' }}</td>
                    <td>{{ $p->durasi }}</td>
                    <td class="text-green-700 font-semibold">Aktif</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-gray-500 p-2">
                        Belum ada siswa dengan pembayaran berhasil
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endforeach
@endsection
