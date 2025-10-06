@extends('layouts.app_admin')

@section('title', 'Manajemen Admin')

@section('content')
<section class="p-8">
    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
        👑 Manajemen Admin
    </h2>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Tambah Admin --}}
    <form action="{{ route('admin.admins.store') }}" method="POST" class="flex items-center gap-3 mb-6">
        @csrf
        <input type="text" name="nama" placeholder="Nama Admin" class="border rounded-md px-3 py-2 w-1/4" required>
        <input type="email" name="email" placeholder="Email" class="border rounded-md px-3 py-2 w-1/4" required>
        <input type="password" name="password" placeholder="Password" class="border rounded-md px-3 py-2 w-1/4" required>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-md">
            Tambah
        </button>
    </form>

    {{-- Tabel Daftar Admin --}}
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full border border-gray-300">
            <thead class="bg-green-700 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">ID Admin</th>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">No WhatsApp</th>
                    <th class="px-4 py-2 text-left">Jenis Kelamin</th>
                    <th class="px-4 py-2 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $admin->user_id }}</td>
                        <td class="px-4 py-2">{{ $admin->nama }}</td>
                        <td class="px-4 py-2">{{ $admin->email }}</td>
                        <td class="px-4 py-2">{{ $admin->no_whatsapp ?? '-' }}</td>
                        <td class="px-4 py-2">{{ ucfirst($admin->jenis_kelamin ?? '-') }}</td>
                        <td class="px-4 py-2 text-center">
                            <form action="{{ route('admin.admins.destroy', $admin->user_id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus admin ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">
                            Belum ada admin terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
