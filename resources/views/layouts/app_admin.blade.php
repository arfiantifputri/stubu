<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - @yield('title')</title>
    <!-- Tailwind via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    <!-- Header -->
    <header class="bg-green-700 text-white p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">STUDY BUDDY</h1>
        <nav class="flex space-x-4">
            <a href="{{ route('admin.students') }}" class="hover:text-gray-300">Manajemen Siswa</a>
            <a href="{{ route('admin.classes') }}" class="hover:text-gray-300">Manajemen Kelas</a>
            <a href="{{ route('admin.enrollments') }}" class="hover:text-gray-300">Manajemen Pendaftaran</a>
            <a href="{{ route('admin.tutors') }}" class="hover:text-gray-300">Manajemen Tutor</a>
            <a href="{{ route('admin.admins') }}" class="hover:text-gray-300">Manajemen Admin</a>
        </nav>
        <div class="flex items-center space-x-4">
            <span>Halo, {{ Auth::user()->nama }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded">Logout</button>
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 p-8 bg-orange-50 min-h-screen">
        
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-200 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-200 text-red-800 rounded">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
