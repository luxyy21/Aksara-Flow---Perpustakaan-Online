<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BukuKita - Perpustakaan Seru!</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/welcome-siswa.css') }}">
</head>

<body>

    <div class="bg-wrap">
        <div class="bg-clouds"></div>
        <div class="floating-shape" style="width:180px;height:180px;background:#FFD93D;opacity:.08;top:8%;left:5%;animation-duration:7s;"></div>
        <div class="floating-shape" style="width:120px;height:120px;background:#FF6B9D;opacity:.07;top:20%;right:8%;animation-duration:6s;animation-delay:.8s;"></div>
        <div class="floating-shape" style="width:100px;height:100px;background:#3498DB;opacity:.07;bottom:25%;left:12%;animation-duration:8s;animation-delay:1.5s;"></div>
        <div class="floating-shape" style="width:90px;height:90px;background:#1ABC9C;opacity:.08;bottom:15%;right:15%;animation-duration:5.5s;animation-delay:2s;"></div>
    </div>

    <div class="deco-star" style="top:18%;left:3%;animation-duration:4s;">⭐</div>
    <div class="deco-star" style="top:35%;right:4%;animation-duration:5s;animation-delay:1s;font-size:22px;">📖</div>
    <div class="deco-star" style="bottom:30%;left:5%;animation-duration:6s;animation-delay:0.5s;font-size:20px;">🌟</div>
    <div class="deco-star" style="bottom:20%;right:3%;animation-duration:4.5s;animation-delay:1.5s;font-size:18px;">✨</div>

    <nav>
        <a href="#" class="logo">
            <div class="logo-name">Aksara<span>Flow</span></div>
        </a>
    </nav>

    <div class="page">

        <div class="hero">
            <div class="hero-left">
                <div class="badge-pill">
                    Selamat Datang Di Siswa Dashboard
                </div>
                <h1 class="hero-title">
                    <span class="line1">Ayo Baca,</span>
                    <span class="line2">Ayo Belajar,</span>
                    <span class="line3">Ayo Berani</span>
                </h1>
                <p class="hero-sub">
                    Temukan ribuan buku seru yang bikin kamu makin pintar dan bahagia! Perpustakaan kita untuk semua petualang kecil!
                </p>
                <div class="cta-row">
                    <a href="{{ route('siswa.login') }}" class="btn-siswa">
                        Siswa
                    </a>
                </div>
            </div>

            <div class="hero-illus">
                <div class="owl-char">
                    <svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="40" cy="48" rx="28" ry="30" fill="#9B59B6" />
                        <ellipse cx="40" cy="44" rx="22" ry="26" fill="#c39bd3" />
                        <circle cx="30" cy="36" r="10" fill="white" />
                        <circle cx="50" cy="36" r="10" fill="white" />
                        <circle cx="30" cy="36" r="6" fill="#2C3E50" />
                        <circle cx="50" cy="36" r="6" fill="#2C3E50" />
                        <circle cx="32" cy="34" r="2" fill="white" />
                        <circle cx="52" cy="34" r="2" fill="white" />
                        <ellipse cx="40" cy="46" rx="6" ry="4" fill="#F39C12" />
                        <path d="M18 28 C16 18 24 12 30 16" stroke="#9B59B6" stroke-width="3" fill="none" stroke-linecap="round" />
                        <path d="M62 28 C64 18 56 12 50 16" stroke="#9B59B6" stroke-width="3" fill="none" stroke-linecap="round" />
                        <ellipse cx="40" cy="74" rx="16" ry="6" fill="#9B59B6" opacity="0.3" />
                    </svg>
                </div>
                <div class="book-stack b1">
                    <div class="book-spine"></div>
                    <div class="book-title-text">Dongeng</div>
                    <div class="book-lines">
                        <div style="width:80%"></div>
                        <div style="width:60%"></div>
                        <div style="width:70%"></div>
                    </div>
                </div>
                <div class="book-stack b2">
                    <div class="book-spine"></div>
                    <div class="book-title-text">Komik</div>
                    <div class="book-lines">
                        <div style="width:75%"></div>
                        <div style="width:55%"></div>
                        <div style="width:65%"></div>
                    </div>
                </div>
                <div class="book-stack b3">
                    <div class="book-spine"></div>
                    <div class="book-title-text">Novel</div>
                    <div class="book-lines">
                        <div style="width:70%"></div>
                        <div style="width:50%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('toast_success'))
    <div class="toast" id="toast">{{ session('toast_success') }}</div>
    @endif

    <script>
        const toast = document.getElementById('toast');
        if (toast) {
            setTimeout(() => toast.classList.add('show'), 50);
            setTimeout(() => toast.classList.remove('show'), 3500);
        }
    </script>

</body>

</html>