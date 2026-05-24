<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - AksaraFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard-admin.css') }}">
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
        <div class="logo">
            <div class="logo-name">Aksara<span>Flow</span></div>
        </div>

        <div class="nav-links">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.buku.index') }}" class="nav-link {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                Buku
            </a>
            <a href="{{ route('admin.siswa.index') }}" class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                Siswa
            </a>
            <a href="{{ route('admin.peminjaman.tampil') }}" class="nav-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                Peminjaman
            </a>
            <a href="{{ route('admin.denda.index') }}" class="nav-link {{ request()->routeIs('admin.denda.*') ? 'active' : '' }}">
                Denda
            </a>
        </div>

        @php $admin = Auth::guard('admin')->user(); @endphp
        <div class="nav-profile">
            <span class="nav-profile-name">{{ $admin->nama ?? 'Admin' }}</span>
            <button class="nav-profile-btn" onclick="openModal()" type="button">
                @if($admin->foto)
                <img class="nav-avatar" id="navAvatar" src="{{ Storage::url($admin->foto) }}" alt="Foto Admin">
                @else
                <div class="nav-avatar-fallback" id="navAvatarFallback">{{ substr($admin->nama, 0, 1) }}</div>
                @endif
                <i class="fa-solid fa-chevron-down nav-chevron"></i>
            </button>

            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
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
                <h1>Dashboard Admin</h1>
                <p>Pantau Aktivitas Siswa, Selamat Datang {{ $admin->nama }}</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fa-solid fa-users"></i></div>
                <p class="stat-label">Total Siswa</p>
                <p class="stat-value">{{ $totalSiswa }}</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="fa-solid fa-book"></i></div>
                <p class="stat-label">Total Buku</p>
                <p class="stat-value">{{ $totalBuku }}</p>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <h2>Grafik Peminjaman Buku</h2>
                <span class="chart-badge">TAHUN {{ date('Y') }}</span>
            </div>
            <div class="chart-container">
                <canvas id="mainChart"></canvas>
            </div>
        </div>

    </div>

    <div class="modal-overlay" id="profileModal">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()" type="button"><i class="fa-solid fa-xmark"></i></button>
            <p class="modal-title">Edit Profil Admin</p>

            <div class="avatar-preview-wrap">
                <div class="avatar-ring" id="avatarRing">
                    @if($admin->foto)
                    <img id="avatarPreviewImg" src="{{ Storage::url($admin->foto) }}" alt="Foto">
                    @else
                    <div class="avatar-fallback" id="avatarFallback">{{ substr($admin->nama, 0, 1) }}</div>
                    @endif
                </div>
                <span class="avatar-hint">Klik "Ganti Foto" untuk mengubah gambar profil</span>
            </div>

            <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-input" value="{{ $admin->nama }}" required>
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
    <div class="toast toast-success" id="toast">{{ session('toast_success') }}</div>
    @endif

    @if(session('toast_error'))
    <div class="toast toast-error" id="toastError">{{ session('toast_error') }}</div>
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

                    // Update nav avatar
                    const navAvatar = document.getElementById('navAvatar');
                    const navFallback = document.getElementById('navAvatarFallback');
                    if (navAvatar) navAvatar.src = e.target.result;
                    if (navFallback) {
                        const newImg = document.createElement('img');
                        newImg.id = 'navAvatar';
                        newImg.className = 'nav-avatar';
                        newImg.src = e.target.result;
                        navFallback.replaceWith(newImg);
                    }
                };
                reader.readAsDataURL(file);
            }
        }

        const toast = document.getElementById('toast');
        if (toast) {
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 3500);
        }

        const toastError = document.getElementById('toastError');
        if (toastError) {
            toastError.style.display = 'block';
            setTimeout(() => toastError.style.display = 'none', 4000);
        }

        const ctx = document.getElementById('mainChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 350);
        gradient.addColorStop(0, 'rgba(255, 107, 53, 0.35)');
        gradient.addColorStop(1, 'rgba(255, 107, 53, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Peminjaman',
                    data: @json($dataBulanan),
                    borderColor: '#FF6B35',
                    borderWidth: 4,
                    pointBackgroundColor: '#FF6B35',
                    pointBorderColor: 'rgba(255,255,255,0.8)',
                    pointBorderWidth: 3,
                    pointRadius: 7,
                    pointHoverRadius: 9,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: gradient
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: '#fff8f0',
                        titleColor: '#4a3a20',
                        bodyColor: '#4a3a20',
                        borderColor: '#f0dfc0',
                        borderWidth: 2,
                        titleFont: {
                            size: 14,
                            weight: 'bold',
                            family: 'Fredoka One'
                        },
                        bodyFont: {
                            size: 13,
                            family: 'Nunito',
                            weight: '700'
                        },
                        padding: 14,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(240,223,192,0.5)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9b8b70',
                            font: {
                                size: 12,
                                family: 'Nunito',
                                weight: '700'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#9b8b70',
                            font: {
                                size: 12,
                                family: 'Nunito',
                                weight: '700'
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>

</html>