@extends('layouts.app')

@section('title', 'Kontak & Pemesanan')

@section('content')
<div class="container py-5" style="max-width: 700px;">
    <h3 class="mb-4 text-center fw-bold">Pesan Sekarang</h3>

    <div class="card shadow-sm border-0 rounded-4 p-4">
        <form id="pesanForm">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Anda</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nomor WhatsApp</label>
                <input type="tel" name="whatsapp" class="form-control" placeholder="Contoh: 6281234567890" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Menu yang Dipesan</label>
                <input type="text" name="menu" class="form-control" value="{{ request('menu') }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Pesanan</label>
                <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah pesanan" required min="1">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: Pedas sedang, tanpa bawang"></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                Kirim Pesanan ke WhatsApp
            </button>
        </form>
    </div>

    <div class="text-center mt-4">
        <a href="{{ url('/') }}" class="btn btn-outline-secondary">Kembali ke Beranda</a>
    </div>
</div>

{{-- Script untuk kirim ke WhatsApp --}}
<script>
document.getElementById('pesanForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const nama = this.nama.value.trim();
    const whatsapp = this.whatsapp.value.trim();
    const menu = this.menu.value.trim();
    const jumlah = this.jumlah.value.trim();
    const catatan = this.catatan.value.trim();

    if(!nama || !whatsapp || !menu || !jumlah){
        alert("Mohon lengkapi semua data!");
        return;
    }

   
    const pesan = 
`Halo Meat Ball Mart 👋
Saya ingin memesan:

🍽️ *Menu*: ${menu}
📦 *Jumlah*: ${jumlah}
👤 *Nama*: ${nama}
📞 *No. WhatsApp*: ${whatsapp}
📝 *Catatan*: ${catatan || '-'}

Terima kasih! 🙏`;

    const nomorToko = "6285692533762";

    const url = `https://wa.me/${nomorToko}?text=${encodeURIComponent(pesan)}`;
    window.open(url, '_blank');
});
</script>
@endsection
