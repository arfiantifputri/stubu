@extends('layouts.app_admin')

@section('title', 'Manajemen Siswa')

@section('content')
<section class="p-8">
    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">🎓 Daftar Siswa Aktif</h2>

    @if($students->isEmpty())
        <p class="text-gray-500">Belum ada siswa yang pembayarannya dikonfirmasi berhasil.</p>
    @else
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full border border-gray-300">
                <thead class="bg-green-700 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">No WhatsApp</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $student->user_id }}</td>
                            <td class="px-4 py-2">{{ $student->nama }}</td>
                            <td class="px-4 py-2">{{ $student->email }}</td>
                            <td class="px-4 py-2">{{ $student->no_whatsapp ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
