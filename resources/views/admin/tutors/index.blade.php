@extends('layouts.app_admin')
@section('title', 'Manajemen Tutor')

@section('content')
<h2 class="text-2xl font-bold mb-4">👨‍🏫 Manajemen Tutor</h2>

<form method="POST" action="{{ route('admin.tutors.store') }}" class="mb-6">
  @csrf
  <input type="text" name="nama" placeholder="Nama Tutor" class="border p-2 rounded">
  <input type="email" name="email" placeholder="Email" class="border p-2 rounded">
  <input type="password" name="password" placeholder="Password" class="border p-2 rounded">
  <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Tambah</button>
</form>

<table class="min-w-full bg-white border">
  <thead class="bg-green-700 text-white">
    <tr><th class="p-2">ID</th><th class="p-2">Nama</th><th class="p-2">Email</th><th class="p-2">Aksi</th></tr>
  </thead>
  <tbody>
    @foreach ($tutors as $t)
    <tr class="text-center border-b">
      <td>{{ $t->user_id }}</td>
      <td>{{ $t->nama }}</td>
      <td>{{ $t->email }}</td>
      <td>
        <form method="POST" action="{{ route('admin.tutors.destroy', $t->user_id) }}">
          @csrf @method('DELETE')
          <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
