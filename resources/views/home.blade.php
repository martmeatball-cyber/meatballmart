@extends('layouts.app')

@section('title','Home - Meat Ball Mart')

@section('content')

     HOME / HERO SECTION
<section id="home" 
    style="position: relative; height: 100vh; width: 100%; overflow: hidden;">
    
    <div style="
        background: url('{{ asset('images/bakso (2).jpg') }}') center center / cover no-repeat;
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        z-index: 0;
        filter: brightness(70%);
    "></div>

    <div class="container text-center text-white d-flex flex-column justify-content-center align-items-center" 
        style="height: 100%; z-index: 2; position: relative;">
        
        <h1 class="fw-bold display-3 mb-3" style="text-shadow: 0 4px 10px rgba(0,0,0,0.4); font-family: 'Playfair Display', serif;">
            Meat Ball Mart
        </h1>

        <p class="lead mb-4" style="max-width: 700px; text-shadow: 0 2px 6px rgba(0,0,0,0.5); font-size: 1.2rem;">
            Sebagai pionir toko perlengkapan bakso, Meat Ball Mart selalu berusaha menjaga konsistensi kualitas menu dan layanan terbaik setiap harinya.
        </p>

        <a href="#menu" class="btn btn-gold px-4 py-3 fw-semibold rounded-pill shadow-sm">
            Lihat Menu
        </a>
    </div>

    <style>
        .btn-gold {
            background: linear-gradient(145deg, #c7a972, #b18b5a, #cdb58a);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .btn-gold:hover {
            background: linear-gradient(145deg, #e3cba3, #c5a678, #b28d5b);
            transform: scale(1.05);
            color: #fff;
        }
    </style>
</section>

    
<section id="menu" class="py-5"
    style="
        background-image: url('{{ asset('images/back4.jpg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        image-rendering: auto;
    ">

    <div class="container" style="position: relative; z-index: 2;">
        @include('menus.index')
    </div>
</section>


<section id="tentang" class="py-5" style="background: linear-gradient(to bottom, #fffaf2, #f5e4ca, #e2c7a2);">
    <div class="container py-4">

        <h2 class="text-center mb-5 fw-bold" 
            style="font-family:'Playfair Display', serif; color:#5a3d1c; font-size:2.5rem;">
            Tentang Meat Ball Mart
        </h2>

        <div class="row align-items-center g-4">

           
            <div class="col-md-6">
                <div class="rounded-4 overflow-hidden shadow-lg"
                     style="border:4px solid #b88a4f;">
                    
                    
                    <img src="{{ asset('images/mentah2j.jpg') }}" 
                         alt="Tentang Meat Ball Mart"
                         style="width:100%; height:380px; object-fit:cover;">
                </div>
            </div>

            
            <div class="col-md-6">
                <div class="p-4 rounded-4 shadow-lg"
                     style="background:#fffdf8; border-left:6px solid #b88a4f;">
                
                    <h3 class="fw-bold mb-3"
                        style="color:#4e2b00; font-family:'Playfair Display', serif;">
                        Cita Rasa Premium Setiap Hari
                    </h3>

                    <p style="font-size:1.05rem; color:#5a3d1c; line-height:1.7;">
                        Meat Ball Mart adalah tempat terbaik untuk menikmati bakso lezat buatan tangan,
                        dibuat dari bahan pilihan dan diracik dengan resep tradisional khas Indonesia.
                    </p>

                    <p style="font-size:1.05rem; color:#4e3720; line-height:1.7;">
                        Kami selalu menjaga kualitas rasa, kebersihan, dan pelayanan terbaik bagi setiap pelanggan.
                        Setiap mangkuk bakso tidak hanya makanan — tetapi pengalaman yang hangat dan memuaskan.
                    </p>

                    <a href="#menu" class="btn px-4 py-2 mt-2 fw-semibold"
                       style="background:#b88a4f; color:#fff; border-radius:10px;">
                        Lihat Menu Kami
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<div id="lokasi" class="container py-5 mt-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold" style="font-family:'Playfair Display', serif; color:#5a3d1c;">
            Lokasi Meat Ball Mart
        </h2>
        <p class="text-muted" style="max-width:600px; margin:auto; font-size:1rem;">
            Temukan kami di lokasi terbaik untuk menikmati kelezatan bakso dan mie spesial khas <strong>Meat Ball Mart</strong>.
        </p>
    </div>

    <div class="row justify-content-center align-items-center g-4">
        <div class="col-md-6">
            <div class="card shadow-lg border-0" 
                style="border-radius:18px; background:linear-gradient(145deg,#fff8ef,#f3e1c1,#e3c28d); box-shadow:0 8px 20px rgba(100,60,20,0.2);">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3" style="color:#4e2b00; font-family:'Playfair Display', serif;">
                        📍 Alamat Kami
                    </h4>
                    <p class="mb-1" style="color:#6a4520;">Jl. Cisarua Puncak , JawaBarat, Bogor</p>
                    <p style="color:#6a4520;">Buka setiap hari pukul <strong>04.00 – 14.00</strong></p>

                    <div class="brown-line" 
                        style="height:2px; background:linear-gradient(90deg,transparent,#b8894a,transparent); margin:15px 0;">
                    </div>

                    <h5 class="fw-bold mb-2" style="color:#4e2b00;">Hubungi Kami</h5>
                    <p style="margin-bottom:5px;"><strong>📞</strong> 0856-9253-3762</p>
                    <p><strong>📧</strong> info@meatballmart.com</p>
                    
                    <div class="text-center mt-4">
                        <a href="https://goo.gl/maps/YOUR_MAPS_LINK" target="_blank" class="btn btn-silver px-4 py-2">
                            <i class="fa-solid fa-map-location-dot me-2"></i> Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-6">
            <div class="ratio ratio-16x9 rounded-4 shadow-lg overflow-hidden"
                 style="border:4px solid #b88a4f; box-shadow:0 0 25px rgba(185,138,79,0.4);">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31783.XXXXXX!2d106.9129405!3d-6.6787239!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69b7006a239edf%3A0xae812d7d1ead6ff3!2sjI%20Cisarua%20Puncak%2C%20Bogor!5e0!3m2!1sid!2sid!4v1701696000000"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>

            </div>
        </div>
    </div>
</div>

<style>
.btn-silver {
    background: linear-gradient(145deg, #dcdcdc, #c0b9b3, #a89f96);
    color: #4e3b2b;
    border: none;
    font-weight: 600;
    letter-spacing: 0.4px;
    padding: 10px 24px;
    border-radius: 10px;
    transition: all 0.4s ease;
    box-shadow: 0 4px 12px rgba(120, 100, 80, 0.25);
    font-family: 'Playfair Display', serif;
}
.btn-silver:hover {
    background: linear-gradient(145deg, #f4f1ec, #cfc6bd, #b8a892);
    color: #3b2a18;
    transform: scale(1.05);     
    box-shadow: 0 6px 20px rgba(180,150,100,0.45);
}
.brown-line {
    height: 1px;
    background: linear-gradient(90deg, transparent, #b8894a, transparent);
}
</style>



<section id="kontak" class="py-5" style="background: linear-gradient(to bottom, #fffaf2, #f5e4ca, #e2c7a2);">
    <div class="container" style="max-width: 700px;">
        <h3 class="mb-4 text-center fw-bold" style="color:#5a3d1c; font-family:'Playfair Display', serif;">
            Pesan Sekarang
        </h3>

        <div class="card shadow-lg border-0 rounded-4 p-4" 
            style="background:#fffdf8; border:2px solid #e6c89f; box-shadow:0 6px 20px rgba(170,120,60,0.15);">
            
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
                    <input type="text" name="menu" class="form-control" placeholder="Contoh: Bakso Urat Jumbo">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Pesanan</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah pesanan" required min="1">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: Pedas sedang, tanpa bawang"></textarea>
                </div>

               
                <button type="submit" class="btn btn-silver w-100 py-3 fw-semibold fs-5 shadow-sm">
                    Kirim Pesanan ke WhatsApp
                </button>
            </form>
        </div>
    </div>

    {{-- ======== STYLE ELEGAN ======== --}}
    <style>
        .btn-silver {
            background: linear-gradient(145deg, #c0c0c0, #e8e8e8, #b3b3b3);
            color: #222;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.4s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1),
                        inset 0 1px 1px rgba(255,255,255,0.6);
            position: relative;
            overflow: hidden;
        }

        .btn-silver:hover {
            background: linear-gradient(145deg, #e0e0e0, #ffffff, #bfbfbf);
            color: #000;
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0,0,0,0.2),
                        inset 0 1px 3px rgba(255,255,255,0.7);
        }

        .btn-silver:hover::after {
            content: "";
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, rgba(255,255,255,0.5) 0%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            animation: shine 1s ease-in-out;
        }

        @keyframes shine {
            0% { left: -75%; }
            100% { left: 125%; }
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #d6b37b;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #b88b54;
            box-shadow: 0 0 10px rgba(212,175,55,0.2);
        }
    </style>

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
</section>
