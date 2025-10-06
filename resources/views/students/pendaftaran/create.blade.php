@extends('layouts.app')

@section('title', 'Daftar Kelas')

@section('content')
<section class="bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">📚 Daftar Kelas Baru</h2>

    {{-- Pesan Error Validasi Server --}}
    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block font-bold">Mohon perbaiki kesalahan berikut:</span>
            <ul class="list-disc ml-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="pendaftaran-form" action="{{ route('students.pendaftaran.store') }}" method="POST">
        @csrf

        <!-- Jenjang -->
        <div class="mb-4">
            <label for="jenjang_select" class="block font-semibold">Jenjang</label>
            <select name="jenjang" id="jenjang_select" class="w-full border p-2 rounded @error('jenjang') border-red-500 @enderror" required>
                <option value="">-- Pilih Jenjang --</option>
                @foreach ($jenjang as $j)
                    <option value="{{ $j }}">{{ strtoupper($j) }}</option>
                @endforeach
            </select>
            @error('jenjang')
                <p class="text-red-500 text-xs italic">{{ $message }}</p>
            @enderror
        </div>

        <!-- Mapel -->
        <div class="mb-4">
            <label for="mapel_select" class="block font-semibold">Mata Pelajaran</label>
            <select name="mapel_id" id="mapel_select" class="w-full border p-2 rounded @error('mapel_id') border-red-500 @enderror" required disabled>
                <option value="">Pilih Jenjang Terlebih Dahulu</option>
            </select>
            @error('mapel_id')
                <p class="text-red-500 text-xs italic">{{ $message }}</p>
            @enderror
        </div>

        <!-- Periode -->
        <div class="mb-4">
            <label for="periode_select" class="block font-semibold">Periode Program</label>
            <select name="durasi" id="periode_select" class="w-full border p-2 rounded @error('durasi') border-red-500 @enderror" required>
                <option value="1">1 Bulan</option>
                <option value="3">3 Bulan</option>
                <option value="6">6 Bulan</option>
            </select>
            @error('durasi')
                <p class="text-red-500 text-xs italic">{{ $message }}</p>
            @enderror
        </div>

        <!-- Sesi -->
        <div class="mb-4">
            <label for="sesi_select" class="block font-semibold">Sesi</label>
            <select name="jadwal_id" id="sesi_select" class="w-full border p-2 rounded @error('jadwal_id') border-red-500 @enderror" required>
                <option value="">-- Pilih Jadwal --</option>
                @foreach ($jadwal as $j)
                    <option value="{{ $j->jadwal_id }}">{{ $j->hari }} - Sesi {{ $j->sesi }}</option>
                @endforeach
            </select>
            @error('jadwal_id')
                <p class="text-red-500 text-xs italic">{{ $message }}</p>
            @enderror
        </div>

        <!-- Harga -->
        <div class="mb-4">
            <p class="font-semibold">Total Harga</p>
            <h3 id="harga-text" class="text-xl font-bold">Rp. 0 / Program</h3>
        </div>

        <button type="submit" id="submit-button" class="bg-green-700 hover:bg-green-800 transition-colors text-white px-4 py-2 rounded shadow-md">Daftar Kelas & Lanjut Pembayaran</button>
    </form>
</section>

<script>
    const form = document.getElementById('pendaftaran-form');
    const submitButton = document.getElementById('submit-button');
    const jenjangSelect = document.getElementById('jenjang_select');
    const mapelSelect = document.getElementById('mapel_select');
    const sesiSelect = document.getElementById('sesi_select');
    const periodeSelect = document.getElementById('periode_select');
    const hargaText = document.getElementById("harga-text");

    // Helper untuk memformat harga
    function formatRupiah(angka) {
        let number_string = angka.toString().replace(/[^,\d]/g, ''),
            sisa    = number_string.length % 3,
            rupiah  = number_string.substr(0, sisa),
            ribuan  = number_string.substr(sisa).match(/\d{3}/g);
            
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return rupiah;
    }

    // FUNGSI UTAMA: MENGIRIM REQUEST HARGA
    function updateHarga() {
        let jenjang = jenjangSelect.value;
        let mapelId = mapelSelect.value;
        let sesiId = sesiSelect.value;
        let periode = parseInt(periodeSelect.value) || 1;

        // Jika salah satu nilai kunci (Jenjang, Mapel, Sesi) kosong, hentikan kalkulasi
        if (!jenjang || !mapelId || !sesiId) {
            hargaText.innerText = "Rp. 0 / Program";
            return;
        }

        const url = `/students/kelas/get-harga?jenjang=${jenjang}&mapel_id=${mapelId}&jadwal_id=${sesiId}`;
        
        fetch(url)
            .then(res => {
                if (!res.ok) {
                    throw new Error('Network response was not ok');
                }
                return res.json();
            })
            .then(data => {
                let hargaDasar = parseFloat(data.harga) || 0;
                let total = hargaDasar * periode;

                hargaText.innerText = `Rp. ${formatRupiah(total)} / Program`;
            })
            .catch(error => {
                console.error('AJAX GAGAL saat mengambil harga:', error);
                hargaText.innerText = "Rp. Error / Program";
            });
    }

    // FUNGSI UNTUK MEMUAT MATA PELAJARAN BERDASARKAN JENJANG
    function updateMapel() {
        const jenjang = jenjangSelect.value;
        
        mapelSelect.innerHTML = '<option value="">Memuat...</option>';
        mapelSelect.disabled = true;

        if (!jenjang) {
            mapelSelect.innerHTML = '<option value="">-- Pilih Mata Pelajaran --</option>'; 
            updateHarga();
            return;
        }

        fetch(`{{ route('students.kelas.getMapel') }}?jenjang=${jenjang}`)
            .then(response => response.json())
            .then(data => {
                mapelSelect.innerHTML = '<option value="">-- Pilih Mata Pelajaran --</option>';

                let firstMapelId = null; 
                
                // Isi Dropdown Mapel
                data.forEach(mapel => {
                    const option = new Option(mapel.nama_mapel, mapel.mapel_id);
                    mapelSelect.appendChild(option);
                    
                    if (!firstMapelId) {
                        firstMapelId = mapel.mapel_id;
                    }
                });

                mapelSelect.disabled = false;
                
                // Auto-select: Paksa pilih Mapel pertama
                if (firstMapelId) {
                    mapelSelect.value = firstMapelId;
                }
                
                // Panggil updateHarga untuk memicu perhitungan awal setelah Mapel dimuat
                updateHarga(); 

            })
            .catch(error => {
                console.error('Error fetching mapel:', error);
                mapelSelect.innerHTML = '<option value="">Gagal memuat</option>';
            });
    }


    // --------------------------------------------------------
    // SETUP EVENT LISTENERS (Dipanggil saat DOM siap)
    // --------------------------------------------------------

    // Listener untuk Jenjang: Memuat Mata Pelajaran (lalu memicu updateHarga)
    jenjangSelect.addEventListener("change", updateMapel);

    // Listener untuk Mata Pelajaran, Periode, dan Sesi: Memicu updateHarga
    mapelSelect.addEventListener("change", updateHarga);
    sesiSelect.addEventListener("change", updateHarga);
    periodeSelect.addEventListener("change", updateHarga);
    
    // Perbaikan: Submit Handler untuk mencegah pengiriman value kosong
    form.addEventListener('submit', function(event) {
        // Cek kembali Mapel ID sebelum submit
        if (!mapelSelect.value) {
            event.preventDefault(); // Blok submit
            // Tampilkan pesan error inline
            mapelSelect.setCustomValidity("Mohon pilih Mata Pelajaran yang valid.");
            mapelSelect.reportValidity();
            return;
        }
    });

    // Pemicu Awal: Panggil updateMapel jika Jenjang sudah memiliki nilai
    if (jenjangSelect.value) {
        updateMapel();
    }
</script>
@endsection
