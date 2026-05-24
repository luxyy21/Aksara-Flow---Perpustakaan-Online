<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AksaraFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/siswa/dashboard-siswa.css') }}">
</head>

<body>

    <div class="bg-wrap">
        <div class="bg-clouds"></div>
        <div class="floating-shape" style="width:180px;height:180px;background:#FFD93D;opacity:.08;top:8%;left:5%;animation-duration:7s;"></div>
        <div class="floating-shape" style="width:120px;height:120px;background:#FF6B9D;opacity:.07;top:20%;right:8%;animation-duration:6s;animation-delay:.8s;"></div>
        <div class="floating-shape" style="width:100px;height:100px;background:#3498DB;opacity:.07;bottom:25%;left:12%;animation-duration:8s;animation-delay:1.5s;"></div>
        <div class="floating-shape" style="width:90px;height:90px;background:#1ABC9C;opacity:.08;bottom:15%;right:15%;animation-duration:5.5s;animation-delay:2s;"></div>
    </div>

    <div class="deco-star" style="top:18%;left:2%;animation-duration:4s;font-size:26px;">⭐</div>
    <div class="deco-star" style="top:40%;right:3%;animation-duration:5s;animation-delay:1s;font-size:20px;">📖</div>
    <div class="deco-star" style="bottom:30%;left:4%;animation-duration:6s;animation-delay:0.5s;font-size:18px;">🌟</div>
    <div class="deco-star" style="bottom:18%;right:2%;animation-duration:4.5s;animation-delay:1.5s;font-size:16px;">✨</div>

    <nav>
        <a href="#" class="logo">
            <div class="logo-name">Aksara<span>Flow</span></div>
        </a>

        <div class="nav-links">
            <a href="{{ route('siswa.dashboard') }}" class="nav-link active">Dashboard</a>
            <a href="{{ route('siswa.katalog') }}" class="nav-link">Katalog</a>
            <a href="{{ route('siswa.pengembalian') }}" class="nav-link">Pengembalian</a>
            <a href="{{ route('siswa.riwayat') }}" class="nav-link">Riwayat</a>
            <a href="{{ route('siswa.denda') }}" class="nav-link">Denda</a>
        </div>

        <div class="nav-profile">
            <span class="nav-profile-name">{{ Auth::guard('siswa')->user()->nama }}</span>
            <button class="nav-profile-btn" onclick="openModal()" type="button">
                @if(Auth::guard('siswa')->user()->foto)
                <img class="nav-avatar" src="{{ asset('storage/' . Auth::guard('siswa')->user()->foto) }}" alt="Foto">
                @else
                <div class="nav-avatar-fallback">{{ substr(Auth::guard('siswa')->user()->nama, 0, 1) }}</div>
                @endif
                <i class="fa-solid fa-chevron-down nav-chevron"></i>
            </button>
            <form action="{{ route('siswa.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </nav>

    <div class="page">
        <div class="page-header">
            <div class="page-header-text">
                <h1>Dashboard Siswa</h1>
                <p>Selamat datang kembali, {{ Auth::guard('siswa')->user()->nama }}!</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fa-solid fa-book"></i></div>
                <p class="stat-label">Total Pinjaman</p>
                <p class="stat-value">{{ $totalPinjam }}</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="fa-solid fa-book-open"></i></div>
                <p class="stat-label">Aktif Dipinjam</p>
                <p class="stat-value">{{ $sedangDipinjam }}</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                <p class="stat-label">Total Denda</p>
                <p class="stat-value" style="font-size:26px;">Rp{{ number_format($totalDenda, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="section-title">
            <div class="section-title-icon">🔥</div>
            <h2>Rekomendasi Populer</h2>
        </div>

        <div class="book-grid">
            @foreach($rekomendasiBuku as $buku)
            <a href="{{ route('siswa.buku.detail', $buku->id) }}" class="book-card">
                <div class="book-visual">
                    @if($buku->tipe_sampul == 'file')
                    <img src="{{ asset('storage/' . $buku->sampul) }}" alt="{{ $buku->judul }}">
                    @else
                    <img src="{{ $buku->sampul }}" alt="{{ $buku->judul }}">
                    @endif
                    <span class="popular-badge">{{ $buku->peminjamans_count }}x</span>
                    <div class="card-overlay">
                        <span class="btn-overlay">Lihat Detail</span>
                    </div>
                </div>
                <div class="book-content">
                    <p class="book-title">{{ Str::limit($buku->judul, 25) }}</p>
                    <p class="book-author">{{ $buku->penulis }}</p>
                </div>
            </a>
            @endforeach
        </div>

    </div>

    <div class="modal-overlay" id="profileModal">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()" type="button"><i class="fa-solid fa-xmark"></i></button>
            <p class="modal-title">Edit Profil</p>

            <div class="avatar-preview">
                <div class="avatar-ring" id="avatarRing">
                    @if(Auth::guard('siswa')->user()->foto)
                    <img id="avatarPreviewImg" src="{{ asset('storage/' . Auth::guard('siswa')->user()->foto) }}" alt="Foto">
                    @else
                    <div class="avatar-fallback" id="avatarFallback">{{ substr(Auth::guard('siswa')->user()->nama, 0, 1) }}</div>
                    @endif
                </div>
                <span class="avatar-hint">Klik "Ganti Foto" untuk mengubah gambar profil</span>
            </div>

            <form action="{{ route('siswa.update.profil') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-input" value="{{ Auth::guard('siswa')->user()->nama }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Foto Profil</label>
                    <label class="file-upload-label" for="fotoInput">
                        <i class="fa-solid fa-image"></i>
                        <span id="fileLabel">Pilih foto baru...</span>
                    </label>
                    <input type="file" id="fotoInput" name="foto" accept="image/*" onchange="previewFoto(this)">
                </div>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    @if(session('toast_success'))
    <div class="toast" id="toast" style="border-left-color: var(--green);">{{ session('toast_success') }}</div>
    @endif

    @if(session('toast_error'))
    <div class="toast" id="toast" style="border-left-color: var(--red); color: var(--red);">{{ session('toast_error') }}</div>
    @endif

    <script>
        function openModal() {
            document.getElementById('profileModal').classList.add('open');
        }

        function closeModal() {
            document.getElementById('profileModal').classList.remove('open');
        }

        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('profileModal')) closeModal();
        });

        function previewFoto(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                document.getElementById('fileLabel').textContent = file.name;

                const reader = new FileReader();
                reader.onload = function(e) {
                    const ring = document.getElementById('avatarRing');
                    const fallback = document.getElementById('avatarFallback');
                    if (fallback) fallback.remove();

                    let img = document.getElementById('avatarPreviewImg');
                    if (!img) {
                        img = document.createElement('img');
                        img.id = 'avatarPreviewImg';
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                        ring.appendChild(img);
                    }
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
        addEventListener
        document.querySelectorAll('.toast').forEach(function(toast) {
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 3500);
        });
    </script>

</body>

</html>
</body>

</html>