<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kelas;
use Carbon\Carbon;

class TutorClassController extends Controller
{
    public function index(Request $request)
    {
        $tutor = Auth::user();

        // daftar nama hari yang valid sesuai tabel jadwal_sesi enum
        $days = ['Senin','Selasa','Rabu','Kamis','Jumat'];

        // ambil param day dari query string (mis. ?day=Rabu)
        $selectedDay = $request->query('day');

        // jika tidak ada param, default ke hari ini (hanya weekday Senin-Jumat)
        if (!$selectedDay) {
            // dayOfWeekIso: 1 (Mon) .. 7 (Sun)
            $iso = Carbon::now()->isoFormat('E'); // returns 1..7 as string in some setups; use dayOfWeekIso
            $isoInt = Carbon::now()->dayOfWeekIso; // 1..7
            // map ke nama
            if ($isoInt >= 1 && $isoInt <= 5) {
                $selectedDay = $days[$isoInt - 1];
            } else {
                // jika weekend, default ke Senin
                $selectedDay = 'Senin';
            }
        }

        // Ambil kelas yang diajar tutor ini dan memiliki jadwal pada hari terpilih
        $classes = Kelas::with(['mapel', 'jadwal', 'siswa', 'siswa.user'])
            ->where('tutor_id', $tutor->tutor_id)
            ->whereHas('jadwal', function ($q) use ($selectedDay) {
                $q->where('hari', $selectedDay);
            })
            ->get();

        return view('tutor.classes', compact('classes', 'selectedDay'));
    }
}
