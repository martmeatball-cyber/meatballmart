<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Meat Ball Mart')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">

<style>
.navbar-brand img { height: 86px; }
.hero { position: relative; height: 540px; display:flex; align-items:center; }
.hero .overlay { position:absolute; inset:0; background:rgba(0,0,0,0.35); }
.hero .content { position:relative; z-index:2; color:#fff; text-align:center; width:100%; }
.hero h1 { font-size:56px; font-weight:700; font-family:'Georgia', serif; }
.hero p { max-width:760px; margin:0 auto 24px; }

.btn-gold { background:#d6b37b; border-color:#d6b37b; color:#fff; }
.chat-btn { position:fixed; right:24px; bottom:24px; z-index:1050; background:#d6b37b; color:#fff; padding:12px 16px; border-radius:8px; box-shadow:0 6px 20px rgba(0,0,0,0.2); }


.navbar-nav .nav-link {
    position: relative;
    color: #fff !important;
    font-weight: 500;
    margin: 0 10px;
    transition: all 0.3s ease;
}

html {
    scroll-behavior: smooth;
}

.navbar-nav .nav-link:hover {
    color: #ffe8b0 !important;
    transform: scale(1.05);
}

.navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0%;
    height: 2px;
    background-color: #fff;
    transition: width 0.3s ease-in-out;
}
.navbar-nav .nav-link:hover::after {
    width: 100%;
}

.btn-gold { transition: all 0.3s ease; }
.btn-gold:hover { background:#c4a067; transform: scale(1.05); }

.btn-outline-light { transition: all 0.3s ease; }
.btn-outline-light:hover { background:#fff; color:#c59336 !important; }

@media (max-width:768px){
.hero { height:420px; }
.hero h1 { font-size:36px; }
.navbar-nav .nav-link { margin: 8px 0; }
}

footer {
    background: linear-gradient(90deg, #f5e3b5, #c29b64, #8b5e34);
    color: white;
    text-align: center;
    padding: 40px 0;
}

footer img {
    height: 80px;
    margin-bottom: 15px;
}

footer p {
    margin: 0;
    color: #fffaf0;
    font-weight: 500;
    letter-spacing: 0.5px;
}

footer .social-icons a {
    display: inline-block;
    margin: 0 10px;
    font-size: 28px;
    color: white;
    transition: all 0.3s ease;
}

footer .social-icons a:hover {
    color: #ffde9e;
    transform: scale(1.1);
}

@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&display=swap');

.site-header {
    background: linear-gradient(135deg, #927c60ff 0%, #91672cff 40%, #8f6f44ff 100%);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    transition: background 0.5s ease-in-out;
}


.navbar-brand img {
    height: 78px;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}


.navbar {
    padding: 6px 0;
}

.navbar-nav {
    margin-left: auto;
    margin-right: 10px; 
}

.navbar-nav .nav-link {
    position: relative;
    color: #f5e6cc !important;
    font-family: 'Playfair Display', serif;
    font-size: 1.02rem;
    font-weight: 600;
    margin: 0 6px; 
    letter-spacing: 0.3px;
    transition: all 0.3s ease;
}

.navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -5px;
    width: 0%;
    height: 2px;
    background: #f9d58c;
    transition: width 0.3s ease-in-out, background 0.3s ease;
}

.navbar-nav .nav-link:hover {
    color: #fff7e6 !important;
    transform: translateY(-1px);
    text-shadow: 0 0 8px rgba(255, 220, 150, 0.5);
}
.navbar-nav .nav-link:hover::after {
    width: 100%;
}

.btn-gold {
    background: linear-gradient(90deg, #d1a054, #b47b34);
    border: none;
    color: #fff;
    font-family: 'Playfair Display', serif;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-gold:hover {
    background: linear-gradient(90deg, #e7b96f, #c4883d);
    transform: scale(1.04);
    box-shadow: 0 0 10px rgba(255, 200, 120, 0.4);
}

.btn-outline-light {
    color: #f5e6cc !important;
    border: 1px solid #f5e6cc;
    transition: all 0.3s ease;
}
.btn-outline-light:hover {
    background: #fff;
    color: #8b5e24 !important;
}

@media (max-width:768px){
    .navbar-nav {
        margin-right: 0;
    }
    .navbar-nav .nav-link {
        margin: 6px 0;
        text-align: center;
    }
}

.dropdown-menu a.dropdown-item.fw-semibold {
    background: linear-gradient(90deg, #c49b6b, #9b7749);
    color: #fff !important;
    border-radius: 6px;
    margin: 6px 10px;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 0 0px rgba(0, 0, 0, 0);
}

.dropdown-menu a.dropdown-item.fw-semibold:hover {
    background: linear-gradient(90deg, #e3bb83, #b98a56);
    color: #fffbea !important;
    transform: scale(1.04);
    box-shadow: 0 0 12px rgba(255, 204, 120, 0.5);
}


</style>

@stack('styles')
</head>
<body>

<header class="site-header fixed-top shadow-sm">
<nav class="navbar navbar-expand-lg">
<div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">
        <img src="{{ asset('images/logo mbm1.png') }}" alt="Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link text-white" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#tentang">Tentang</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#menu">Menu</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#kontak">Kontak</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#lokasi">Lokasi</a></li>

            @guest
                <li class="nav-item">
                    <a class="btn btn-outline-light ms-3" href="{{ route('login') }}">Masuk</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-gold ms-2" href="{{ route('register') }}">Daftar</a>
                </li>
            @else
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">

                        {{-- 🌟 Tampilkan Dashboard hanya untuk Admin --}}
                        @if(Auth::user()->role === 'admin')
                            <li>
                                <a class="dropdown-item fw-semibold" 
                                href="{{ route('admin.dashboard') }}"
                                style="background: linear-gradient(90deg, #c49b6b, #9b7749); color: #fff; border-radius: 6px; margin: 5px 10px; text-align:center; transition: all 0.3s;">
                                <i class="fa-solid fa-gauge-high me-1"></i> Dashboard Admin
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        @endif

                        {{-- 🔒 Tombol Logout --}}
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger fw-semibold">
                                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            @endguest
        </ul>
    </div>
</div>
</nav>
</header>

<main class="pt-5 mt-5">
    @yield('content')
</main>

<footer id="lokasi">
        <div class="mb-4">
            <img src="{{ asset('images/logo mbm1.png') }}" alt="Meat Ball Mart Logo" style="height: 150px;">
        </div>
        <p class="mb-4 fs-5">Meat Ball Mart</p>
    <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-tiktok"></i></a>
        <a href="mailto:info@meatballmart.com"><i class="fa-solid fa-envelope"></i></a>
        <a href="https://wa.me/6285692533762" target="_blank"><i class="fab fa-whatsapp"></i></a>
    </div>
    <p>Jl Cisarua Puncak</a></p>
    <p>Copyright © {{ date('Y') }} All Rights Reserved. Developed by <a href="#">Meat Ball Mart</a></p>
</footer>

<button id="scrollTopBtn"><i class="fa-solid fa-chevron-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

const scrollBtn = document.getElementById("scrollTopBtn");
window.addEventListener("scroll", () => {
    if (window.scrollY > 200) scrollBtn.style.display = "flex";
    else scrollBtn.style.display = "none";
});
scrollBtn.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));
</script>

</body>
</html>
