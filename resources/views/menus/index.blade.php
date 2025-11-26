<div class="py-4">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <style>
    body {
        background: linear-gradient(to bottom, #fff8e7, #f4e1c1, #e5c9a1);
        font-family: 'Poppins', sans-serif;
    }

    h3, h4 {
        font-family: 'Playfair Display', serif;
        color: #5a3d1c;
    }

    .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        background-color: #fffdf8;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 25px rgba(163, 116, 65, 0.25);
    }

    .card-img-top {
        height: 180px;
        object-fit: cover;
        border: 3px solid #e6c89f;
        border-radius: 12px;
        transition: all 0.4s ease;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.35);
    }

    .card-img-top:hover {
        transform: scale(1.05);
        border-color: #cda773;
        box-shadow: 0 8px 25px rgba(200, 150, 80, 0.5);
    }

    .card-title {
        font-family: 'Playfair Display', serif;
        color: #4e2b00;
        font-weight: 700;
        font-size: 1.1rem;
        margin-top: 10px;
    }

    .card-text {
        color: #a67c52;
        font-weight: 600;
    }

    .btn-silver {
        background: linear-gradient(145deg, #c0c0c0, #e6e6e6, #b0b0b0);
        color: #222;
        border: none;
        font-weight: 600;
        transition: all 0.4s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15),
                    inset 0 1px 1px rgba(255,255,255,0.6);
        position: relative;
        overflow: hidden;
        border-radius: 10px;
    }

    .btn-silver:hover {
        background: linear-gradient(145deg, #d9d9d9, #ffffff, #bfbfbf);
        color: #000;
        transform: scale(1.08);
        box-shadow: 0 6px 12px rgba(0,0,0,0.25),
                    inset 0 1px 3px rgba(255,255,255,0.7);
    }

    .btn-silver:hover::after {
        content: "";
        position: absolute;
        top: 0;
        left: -75%;
        width: 50%;
        height: 100%;
        background: linear-gradient(120deg, rgba(255,255,255,0.6) 0%, rgba(255,255,255,0) 100%);
        transform: skewX(-25deg);
        animation: shine 1s ease-in-out;
    }

    @keyframes shine {
        0% { left: -75%; }
        100% { left: 125%; }
    }

    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.8s ease;
    }

    .fade-in.show {
        opacity: 1;
        transform: translateY(0);
    }

    .btn-add-menu {
        background: linear-gradient(135deg, #d4af37, #e6d18a, #c9a23f);
        color: #fff;
        font-weight: 700;
        border-radius: 10px;
        padding: 10px 20px;
        border: none;
        transition: all 0.4s ease;
        box-shadow: 0 4px 10px rgba(212, 175, 55, 0.4);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-add-menu:hover {
        background: linear-gradient(135deg, #f1d97b, #d4af37, #b8860b);
        transform: scale(1.07);
        box-shadow: 0 6px 15px rgba(212, 175, 55, 0.6);
    }
    </style>

    <h3 class="mb-4 fw-bold text-uppercase text-center">Daftar Menu</h3>

@auth
    @if(Auth::user()->role === 'admin')
        <div class="text-center mb-5">
            <a href="{{ route('menu.create') }}" class="btn btn-add-menu">
                + Tambah Menu
            </a>
        </div>
    @endif
@endauth



    {{-- ===============================
        MENU BAKSO
    =============================== --}}
    @php
        $baksoMenus = [
            ['nama'=>'Bakso Daging Jumbo','harga'=>5000,'gambar'=>'bakso1.jpg'],
            ['nama'=>'Bakso Urat Jumbo','harga'=>5000,'gambar'=>'bakso2.jpg'],
            ['nama'=>'Bakso Cabai','harga'=>2000,'gambar'=>'bakso3.jpg'],
            ['nama'=>'Bakso Telur','harga'=>2500,'gambar'=>'bakso4.jpg'],
            ['nama'=>'Bakso Kecil','harga'=>10000,'gambar'=>'bakso5.jpg'],
        ];
    @endphp

    <h4 class="mb-3 mt-4 text-uppercase fw-bold text-center">Menu Bakso Spesial</h4>
    <div class="row justify-content-center">
        @foreach($baksoMenus as $bakso)
            <div class="col-md-3 mb-4 fade-in">
                <div class="card text-center p-2">
                    <img src="{{ asset('images/'.$bakso['gambar']) }}" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">{{ $bakso['nama'] }}</h5>
                        <p class="card-text">Rp {{ number_format($bakso['harga'],0,',','.') }}</p>
                        <a href="#kontak" onclick="isiMenu('{{ $bakso['nama'] }}')" class="btn btn-silver btn-sm">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ===============================
        MENU MIE
    =============================== --}}
    @php
        $mieMenus = [
            ['nama'=>'Mie Ayam Original','harga'=>15000,'gambar'=>'mie1.jpg'],
            ['nama'=>'Mie Doroku','harga'=>11000,'gambar'=>'mie2.jpg'],
            ['nama'=>'Mie Superior','harga'=>11000,'gambar'=>'mie3.jpg'],
            ['nama'=>'Bihun Jagung','harga'=>7500,'gambar'=>'mie4.jpg'],
            ['nama'=>'Bihun Salju','harga'=>5000,'gambar'=>'mie5.jpg'],
        ];
    @endphp

    <h4 class="mb-3 mt-5 text-uppercase fw-bold text-center">Menu Mie</h4>
    <div class="row justify-content-center">
        @foreach($mieMenus as $mie)
            <div class="col-md-3 mb-4 fade-in">
                <div class="card text-center p-2">
                    <img src="{{ asset('images/menu/'.$mie['gambar']) }}" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">{{ $mie['nama'] }}</h5>
                        <p class="card-text">Rp {{ number_format($mie['harga'],0,',','.') }}</p>
                        <a href="#kontak" onclick="isiMenu('{{ $mie['nama'] }}')" class="btn btn-silver btn-sm">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ===============================
        MENU BUMBU
    =============================== --}}
    @php
        $bumbuMenus = [
            ['nama'=>'Bumbu Ayu','harga'=>7000,'gambar'=>'bumbu1.jpg'],
            ['nama'=>'Bawang Goreng','harga'=>8000,'gambar'=>'bumbu2.jpg'],
            ['nama'=>'Daging Gajih','harga'=>7500,'gambar'=>'bumbu3.jpg'],
            ['nama'=>'Saus & Kecap','harga'=>8500,'gambar'=>'bumbu4.jpg'],
        ];
    @endphp

    <h4 class="mb-3 mt-5 text-uppercase fw-bold text-center">Menu Bumbu</h4>
    <div class="row justify-content-center">
        @foreach($bumbuMenus as $bumbu)
            <div class="col-md-3 mb-4 fade-in">
                <div class="card text-center p-2">
                    <img src="{{ asset('images/menu/'.$bumbu['gambar']) }}" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">{{ $bumbu['nama'] }}</h5>
                        <p class="card-text">Rp {{ number_format($bumbu['harga'],0,',','.') }}</p>
                        <a href="#kontak" onclick="isiMenu('{{ $bumbu['nama'] }}')" class="btn btn-silver btn-sm">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <script>
       
        document.addEventListener("scroll", () => {
            const elements = document.querySelectorAll(".fade-in");
            elements.forEach(el => {
                const pos = el.getBoundingClientRect().top;
                if (pos < window.innerHeight - 50) {
                    el.classList.add("show");
                }
            });
        });
    </script>
</div>
