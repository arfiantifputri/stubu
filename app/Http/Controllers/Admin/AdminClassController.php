<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KelasPendaftaran;
use App\Models\Pendaftaran;
use App\Models\Mapel;

class AdminClassController extends Controller
{
    public function index(Request $request)
    {
        // Ambil nilai filter dari request (dropdown)
        $filterJenjang = $request->input('jenjang');
        $filterMapel   = $request->input('mapel_id');

        // Ambil semua jenjang unik dari tabel kelas
        $jenjangList = KelasPendaftaran::select('jenjang')->distinct()->pluck('jenjang');

        /**
         * Perbaikan di bagian filter mapel:
         * Jika ada filter jenjang, ambil hanya mapel_id yang tersedia pada jenjang tersebut,
         * lalu ambil record Mapel berdasarkan kolom mapel_id (sesuai struktur DB).
         * Jika tidak ada filter jenjang, ambil semua mapel.
         */
        if ($filterJenjang) {
            $mapelIds = KelasPendaftaran::where('jenjang', $filterJenjang)
                        ->distinct()
                        ->pluck('mapel_id')
                        ->filter()    // hilangkan null jika ada
                        ->values()
                        ->toArray();

            if (empty($mapelIds)) {
                // tidak ada mapel untuk jenjang ini -> kembalikan koleksi kosong
                $mapelList = collect();
            } else {
                // ambil mapel berdasarkan primary key mapel_id
                $mapelList = Mapel::whereIn('mapel_id', $mapelIds)
                                  ->orderBy('nama_mapel')
                                  ->get();
            }
        } else {
            // tidak ada filter jenjang -> ambil semua mapel
            $mapelList = Mapel::orderBy('nama_mapel')->get();
        }

        // Query dasar
        $query = KelasPendaftaran::with(['mapel'])
            ->select('jenjang', 'mapel_id', 'harga')
            ->groupBy('jenjang', 'mapel_id', 'harga')
            ->orderBy('jenjang');

        // Terapkan filter jika dipilih
        if ($filterJenjang) {
            $query->where('jenjang', $filterJenjang);
        }

        if ($filterMapel) {
            $query->where('mapel_id', $filterMapel);
        }

        // Ambil hasil query dan gabungkan siswa di tiap kelas
        $kelasList = $query->get()->map(function ($kelas) {
            $pendaftaran = Pendaftaran::whereHas('kelas', function ($q) use ($kelas) {
                    $q->where('jenjang', $kelas->jenjang)
                      ->where('mapel_id', $kelas->mapel_id);
                })
                ->with('siswaData')
                ->get();

            $kelas->pendaftaran = $pendaftaran;
            return $kelas;
        });

        return view('admin.classes.index', compact(
            'kelasList',
            'jenjangList',
            'mapelList',
            'filterJenjang',
            'filterMapel'
        ));
    }
}
