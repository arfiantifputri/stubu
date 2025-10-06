@extends('layouts.app_admin')
@section('title', 'Manajemen Pendaftaran & Pembayaran')

@section('content')
<h2 class="text-2xl font-bold mb-4">📄 Manajemen Pendaftaran & Pembayaran</h2>

@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<table class="min-w-full border border-gray-300 bg-white">
    <thead class="bg-green-700 text-white">
        <tr>
            <th class="p-2 border">Nama Siswa</th>
            <th class="p-2 border">Mapel</th>
            <th class="p-2 border">Jenjang</th>
            <th class="p-2 border">Jumlah</th>
            <th class="p-2 border">Metode</th>
            <th class="p-2 border">Bukti Pembayaran</th>
            <th class="p-2 border">Status</th>
            <th class="p-2 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($transaksi as $t)
        <tr class="text-center border-t">
            <td class="p-2 border">{{ $t->pendaftaran->siswa->nama ?? '-' }}</td>
            <td class="p-2 border">{{ $t->pendaftaran->kelas->mapel->nama_mapel ?? '-' }}</td>
            <td class="p-2 border">{{ strtoupper($t->pendaftaran->kelas->jenjang ?? '-') }}</td>
            <td class="p-2 border">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
            <td class="p-2 border capitalize">{{ $t->metode_bayar }}</td>
            <td class="p-2 border">
                @if ($t->bukti_bayar)
                    <a href="{{ asset('storage/' . $t->bukti_bayar) }}" target="_blank">
                        <img src="{{ asset('storage/' . $t->bukti_bayar) }}" class="w-20 h-20 object-cover rounded shadow">
                    </a>
                @else
                    <span class="text-gray-500">Belum ada bukti</span>
                @endif
            </td>
            <td class="p-2 border capitalize">
                @if ($t->status_bayar === 'paid')
                    <span class="text-green-600 font-semibold">Berhasil</span>
                @elseif ($t->status_bayar === 'failed')
                    <span class="text-red-600 font-semibold">Gagal</span>
                @else
                    <span class="text-yellow-600 font-semibold">Pending</span>
                @endif
            </td>
            <td class="p-2 border">
                <form method="POST" action="{{ route('admin.enrollments.update', $t->transaksi_id) }}" class="inline-flex space-x-2">
                    @csrf
                    <select name="status_bayar" class="p-1 border rounded">
                        <option value="paid">Berhasil</option>
                        <option value="failed">Gagal</option>
                        <option value="pending">Pending</option>
                    </select>
                    <button type="submit" class="bg-green-700 text-white px-3 py-1 rounded hover:bg-green-800">Update</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="p-4 text-center text-gray-500">Belum ada data pembayaran</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
