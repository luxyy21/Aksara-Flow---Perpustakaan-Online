<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman - Admin | AksaraFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/kelola-pinjaman-admin.css') }}">
</head>

<body>
    <div class="bg-wrap">
        <div class="bg-clouds"></div>
        <div class="floating-shape" style="width:180px;height:180px;background:#FFD93D;opacity:.08;top:8%;left:5%;animation-duration:7s;"></div>
        <div class="floating-shape" style="width:120px;height:120px;background:#FF6B9D;opacity:.07;top:20%;right:8%;animation-duration:6s;animation-delay:.8s;"></div>
        <div class="floating-shape" style="width:100px;height:100px;background:#3498DB;opacity:.07;bottom:25%;left:12%;animation-duration:8s;animation-delay:1.5s;"></div>
        <div class="floating-shape" style="width:90px;height:90px;background:#1ABC9C;opacity:.08;bottom:15%;right:15%;animation-duration:5.5s;animation-delay:2s;"></div>
    </div>

    <div class="deco-star" style="top:18%;left:2%;animation-duration:4s;font-size:26px;">📋</div>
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

    @if(session('toast_success'))
    <div class="toast toast-success" id="toast">{{ session('toast_success') }}</div>
    @endif

    @if(session('toast_error'))
    <div class="toast toast-error" id="toastError">{{ session('toast_error') }}</div>
    @endif

    <div class="page">

        <div class="page-header">
            <div class="page-header-text">
                <h1>Kelola Peminjaman</h1>
                <p>Manajemen seluruh transaksi peminjaman buku perpustakaan</p>
            </div>
        </div>

        <div class="tab-bar">
            <button class="tab-btn active" onclick="filterTab('semua', this)" type="button">
            Semua
            </button>
            <button class="tab-btn" onclick="filterTab('dipinjam', this)" type="button">
            Dipinjam
            </button>
            <button class="tab-btn" onclick="filterTab('dikembalikan', this)" type="button">
            Pengembalian
            </button>
        </div>

        <div class="table-card">
            <div class="table-card-header">
                <h2>Daftar Peminjaman</h2>
                <div class="header-actions">
                    <button class="btn-laporan" onclick="openLaporanModal()" type="button">
                        <i class="fa-solid fa-file-pdf"></i> Unduh Laporan
                    </button>
                    <button class="btn-add" onclick="openPinjamanModal()" type="button">
                        Tambah Pinjaman Manual
                    </button>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Sampul</th>
                        <th>Siswa</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="tabelPeminjaman">
                    @forelse($semuaPeminjaman as $p)
                    <tr data-status="{{ strtolower($p->status) }}">
                        <td>
                            <img src="{{ $p->buku->tipe_sampul == 'url' ? $p->buku->sampul : asset('storage/'.$p->buku->sampul) }}"
                                class="img-preview" alt="{{ $p->buku->judul }}">
                        </td>
                        <td><strong style="color:#4a3a20;">{{ $p->siswa->nama ?? $p->nama_siswa }}</strong></td>
                        <td style="color:#9b8b70; font-weight:700;">{{ $p->buku->judul }}</td>
                        <td style="color:#9b8b70; font-weight:700;">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        <td style="color:#e67e22; font-weight:800;">{{ \Carbon\Carbon::parse($p->batas_kembali)->format('d M Y') }}</td>
                        <td>
                            <span class="badge {{ $p->status == 'dipinjam' ? 'badge-warn' : 'badge-success' }}">
                                {{ strtoupper($p->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <span class="empty-icon">📭</span>
                                <span>Belum ada data peminjaman</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="modal-overlay" id="laporanModal">
        <div class="modal-box">
            <button class="modal-close" onclick="closeLaporanModal()" type="button"><i class="fa-solid fa-xmark"></i></button>
            <p class="modal-title">Laporan Bulanan</p>

            <div class="form-group">
                <label class="form-label">Pilih Bulan ({{ date('Y') }})</label>
                <div class="select-wrap">
                    <select id="bulanLaporan" class="form-select">
                        <option value="">-- Pilih Bulan --</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $idx => $bln)
                            <option value="{{ $idx + 1 }}">{{ $bln }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="button" class="btn-submit" onclick="unduhLaporan()">
            Unduh Laporan PDF
            </button>
            <button type="button" class="btn-cancel" onclick="closeLaporanModal()">Batal</button>
        </div>
    </div>

    <div class="modal-overlay" id="pinjamanModal">
        <div class="modal-box">
            <button class="modal-close" onclick="closePinjamanModal()" type="button"><i class="fa-solid fa-xmark"></i></button>
            <p class="modal-title">Input Pinjaman Baru</p>

            <form action="{{ route('admin.peminjaman.simpan') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Pilih Siswa</label>
                    <div class="select-wrap">
                        <select name="siswa_id" class="form-select" required>
                            @foreach($siswas as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Pilih Buku</label>
                    <div class="select-wrap">
                        <select name="buku_id" class="form-select" required>
                            @foreach($bukus as $b)
                            <option value="{{ $b->id }}">{{ $b->judul }} (Stok: {{ $b->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Durasi Pinjam</label>
                    <div class="duration-grid">
                        <label class="duration-card">
                            <input type="radio" name="durasi" value="1" required>
                            <div class="card-content">
                                <span class="card-icon">🗓️</span>
                                <span class="card-text">1 Hari</span>
                            </div>
                        </label>
                        <label class="duration-card">
                            <input type="radio" name="durasi" value="3">
                            <div class="card-content">
                                <span class="card-icon">🗓️</span>
                                <span class="card-text">3 Hari</span>
                            </div>
                        </label>
                        <label class="duration-card">
                            <input type="radio" name="durasi" value="6">
                            <div class="card-content">
                                <span class="card-icon">🗓️</span>
                                <span class="card-text">6 Hari</span>
                            </div>
                        </label>
                        <label class="duration-card">
                            <input type="radio" name="durasi" value="7">
                            <div class="card-content">
                                <span class="card-icon">🗓️</span>
                                <span class="card-text">1 Minggu</span>
                            </div>
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Pinjaman
                </button>
                <button type="button" class="btn-cancel" onclick="closePinjamanModal()">Batal</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="profileModal">
        <div class="modal-box">
            <button class="modal-close" onclick="closeModal()" type="button"><i class="fa-solid fa-xmark"></i></button>
            <p class="modal-title">Edit Profil Admin</p>

            <div class="avatar-preview">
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

    <script>
        function filterTab(status, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const rows = document.querySelectorAll('#tabelPeminjaman tr[data-status]');
            rows.forEach(row => {
                const s = row.getAttribute('data-status');
                row.style.display = (status === 'semua' || s === status) ? '' : 'none';
            });
        }

        function openLaporanModal() {
            document.getElementById('laporanModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeLaporanModal() {
            document.getElementById('laporanModal').classList.remove('open');
            document.body.style.overflow = '';
        }
        function unduhLaporan() {
            const bulan = document.getElementById('bulanLaporan').value;
            if (!bulan) { alert('Silakan pilih bulan terlebih dahulu!'); return; }
            window.location.href = `/admin/laporan/download?bulan=${bulan}`;
            closeLaporanModal();
        }

        function openPinjamanModal() {
            document.getElementById('pinjamanModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closePinjamanModal() {
            document.getElementById('pinjamanModal').classList.remove('open');
            document.body.style.overflow = '';
        }

        function openModal() {
            document.getElementById('profileModal').classList.add('open');
        }
        function closeModal() {
            document.getElementById('profileModal').classList.remove('open');
        }

        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('profileModal')) closeModal();
            if (e.target === document.getElementById('pinjamanModal')) closePinjamanModal();
            if (e.target === document.getElementById('laporanModal')) closeLaporanModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePinjamanModal();
                closeModal();
                closeLaporanModal();
            }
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
                        img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
                        ring.appendChild(img);
                    }
                    img.src = e.target.result;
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

    </script>
</body>

</html>