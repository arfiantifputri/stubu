@extends('layouts.app')

@section('title', 'Kelas Saya')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-green-700">Kelas Saya</h2>

    @if($kelas->isEmpty())
        <p class="text-gray-600">Anda belum memiliki kelas aktif.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($kelas as $item)
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-bold">{{ $item->mapel->nama_mapel }}</h3>
                    <p class="text-sm text-gray-600">{{ $item->mapel->jenjang }}</p>

                    {{-- Loop materi zoom dari mapel --}}
                    @foreach($item->mapel->materi->where('tipe', 'zoom') as $materiZoom)
                        <p class="mt-2">
                            <a href="{{ $materiZoom->content_url }}" 
                               target="_blank" 
                               class="text-blue-600 hover:underline">
                                {{ $materiZoom->judul_materi }}
                            </a>
                        </p>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
