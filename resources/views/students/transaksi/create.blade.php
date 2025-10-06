@extends('layouts.home_layout')

@section('content')
<section class="transaksi-section">
  <div class="container">
    <h2>💳 Konfirmasi Pembayaran</h2>

    <div class="card" style="padding:20px; margin-top:15px; background:#f9f9f9; border-radius:10px;">
      <p><strong>ID Pendaftaran:</strong> {{ $pendaftaran->daftar_id }}</p>
      <p><strong>Nama Siswa:</strong> {{ $pendaftaran->siswa->nama_siswa ?? Auth::user()->name }}</p>
      <p><strong>Metode Bayar:</strong> {{ ucfirst($transaksi->metode_bayar ?? 'Transfer') }}</p>
      <p><strong>Jumlah:</strong> Rp {{ number_format($harga, 0, ',', '.') }}</p>
      <p><strong>Status:</strong> {{ ucfirst($transaksi->status_bayar ?? 'pending') }}</p>
    </div>

    <form action="{{ route('students.transaksi.store', $pendaftaran->daftar_id) }}" method="POST" enctype="multipart/form-data" style="margin-top:25px;">
      @csrf

      <div class="form-group" style="margin-bottom:15px;">
        <label for="metode_bayar">Pilih Metode Pembayaran</label>
        <select id="metode_bayar" name="metode_bayar" required>
          <option value="">-- Pilih --</option>
          <option value="Transfer Bank" {{ $transaksi->metode_bayar == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
          <option value="QRIS" {{ $transaksi->metode_bayar == 'qris' ? 'selected' : '' }}>QRIS</option>
        </select>
      </div>

      <div id="qris-preview" style="display:none; margin-top:15px;">
        <p>Scan QR berikut untuk membayar melalui QRIS:</p>
        <img src="{{ asset('images/qris-example.png') }}" alt="QRIS" width="200">
    </div>
    <div id="transfer-info" style="display:none; margin-top:15px;">
        <p>Silakan transfer ke rekening berikut:</p>
        <strong>Bank BCA – 1234567890 a.n. Study Buddy</strong>
    </div>

      <div class="form-group" style="margin-bottom:15px;">
        <label for="jumlah">Jumlah Pembayaran (Rp)</label>
        <input type="number" id="jumlah" name="jumlah" value="{{ $harga }}" readonly>
      </div>

      <div class="form-group" style="margin-bottom:15px;">
        <label for="bukti">Upload Bukti Pembayaran</label>
        <input type="file" id="bukti" name="bukti" accept="image/*" required>
      </div>

      <button type="submit" class="btn-kirim" style="background-color:#4CAF50; color:white; padding:10px 25px; border:none; border-radius:8px; cursor:pointer;">
        Kirim Pembayaran
      </button>
    </form>
  </div>
</section>

<script>
document.getElementById('metode_bayar').addEventListener('change', function() {
  const qrisPreview = document.getElementById('qris-preview');
  const transferInfo = document.getElementById('transfer-info');

  if (this.value === 'qris') {
    qrisPreview.style.display = 'block';
    transferInfo.style.display = 'none';
  } else if (this.value === 'transfer') {
    transferInfo.style.display = 'block';
    qrisPreview.style.display = 'none';
  } else {
    qrisPreview.style.display = 'none';
    transferInfo.style.display = 'none';
  }
});
</script>
@endsection
