<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Buddy - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

    <header class="bg-green-700 text-white p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">STUDY BUDDY</h1>

        <div class="flex items-center space-x-4">
            <span>Halo, {{ Auth::user()->nama }}</span>

            <!-- Tombol Logout -->
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" 
                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded transition">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <div class="flex">
        <aside class="w-64 p-4 bg-orange-400 min-h-screen">
            <div class="mb-6 pb-4 border-b border-dashed border-gray-600">
                <p class="font-semibold text-lg">{{ Auth::user()->nama }}</p>
                <p class="text-sm">{{ Auth::user()->siswa->jenjang ?? '' }}</p>
            </div>
            <nav>
                <ul>
                    <li class="mb-2">
                        <a href="{{ route('students.dashboard') }}" 
                           class="block p-2 rounded @if(request()->routeIs('students.dashboard')) bg-orange-500 text-orange @endif">
                           Dashboard
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('students.profile') }}" 
                           class="block p-2 rounded @if(request()->routeIs('students.profile')) bg-orange-500 text-orange @endif">
                           Profil Saya
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('students.materi.index') }}" 
                           class="block p-2 rounded @if(request()->routeIs('students.materi.index')) bg-orange-500 text-orange @endif">
                           Materi
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('students.kelas.index') }}" 
                           class="block p-2 rounded @if(request()->routeIs('students.kelas.index')) bg-orange-500 text-orange @endif">
                           Kelas
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('students.pendaftaran.create') }}" 
                           class="block p-2 rounded @if(request()->routeIs('students.pendaftaran.create')) bg-orange-500 text-orange @endif">
                           Daftar Kelas
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <main class="flex-1 p-8 bg-orange-50">
            @yield('content')
        </main>
    </div>

</body>
</html>
