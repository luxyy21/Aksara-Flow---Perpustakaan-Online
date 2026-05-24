<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan Denda - AksaraFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/siswa/denda-siswa.css') }}">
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
            <a href="{{ route('siswa.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('siswa.katalog') }}" class="nav-link">Katalog</a>
            <a href="{{ route('siswa.pengembalian') }}" class="nav-link">Pengembalian</a>
            <a href="{{ route('siswa.riwayat') }}" class="nav-link">Riwayat</a>
            <a href="{{ route('siswa.denda') }}" class="nav-link active">Denda</a>

        </div>

        <div class="nav-profile">
            <span class="nav-profile-name">{{ Auth::guard('siswa')->user()->nama }}</span>
            <button class="nav-profile-btn" onclick="openProfileModal()" type="button">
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
                <h1>Tagihan Denda</h1>
                <p>Bayar denda sekarang, tenang membaca lagi!</p>
            </div>
        </div>

        <div class="hero-card {{ $totalDenda > 0 ? 'has-denda' : 'no-denda' }}">
            <div class="hero-left">
                <div class="hero-label">Total Seluruh Denda</div>
                <div class="hero-amount {{ $totalDenda > 0 ? 'has-denda' : 'no-denda' }}">
                    Rp {{ number_format($totalDenda, 0, ',', '.') }}
                </div>
                <div class="hero-sub">
                    @if($totalDenda > 0)
                    Segera selesaikan dendamu!
                    @else
                    Kamu tidak punya tunggakan denda!
                    @endif
                </div>

                @if($totalDenda > 0)
                <form action="{{ route('siswa.denda.bayar') }}" method="POST" id="form-bayar">
                    @csrf
                    <button type="button" class="btn-bayar" id="btn-bayar">
                        Bayar Sekarang
                    </button>
                </form>
                @endif
            </div>
            <div class="hero-illus {{ $totalDenda > 0 ? 'has-denda' : '' }}">
                {{ $totalDenda > 0 ? '💸' : '🎊' }}
            </div>
        </div>

        <div class="rincian-card">
            <div class="rincian-header">
                <div class="rincian-title">Rincian Pelanggaran</div>
                <div class="rincian-count {{ count($listDenda) == 0 ? 'empty-count' : '' }}">
                    {{ count($listDenda) }} Buku
                </div>
            </div>

            @forelse($listDenda as $item)
            @php
            $urlSampul = ($item->buku->tipe_sampul == 'url')
            ? $item->buku->sampul
            : asset('storage/' . $item->buku->sampul);

            $hariTerlambat = (int) round($item->denda / 5000);
            @endphp
            <div class="denda-item">
                <div class="item-left">
                    <div class="book-thumb">
                        @if($item->buku->sampul)
                        <img src="{{ $urlSampul }}" alt="{{ $item->buku->judul }}">
                        @else
                        <div class="book-thumb-placeholder">📖</div>
                        @endif
                    </div>
                    <div class="item-info">
                        <div class="item-title">{{ $item->buku->judul }}</div>
                        <div class="item-meta">
                            <span>{{ $item->buku->penulis ?? '-' }}</span>
                            <span>Batas: {{ \Carbon\Carbon::parse($item->batas_kembali)->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="item-meta-overdue">
                            Terlambat {{ $hariTerlambat }} hari
                        </div>
                    </div>
                </div>
                <div class="item-right">
                    <div class="item-price-badge">
                        <span class="item-price">Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <span class="empty-icon">🎉</span>
                <div class="empty-title">Bersih! Tidak Ada Denda</div>
                <div class="empty-sub">Luar biasa, kamu selalu mengembalikan buku tepat waktu!</div>
            </div>
            @endforelse
        </div>

    </div>

    <div id="modal-overlay" style="
    display:none; position:fixed; inset:0; z-index:200;
    background:rgba(80,40,20,0.35); backdrop-filter:blur(4px);
    align-items:center; justify-content:center;
">
        <div id="modal-box" style="
        background:white; border-radius:28px; border:3px solid #ffaaaa;
        padding:36px 32px; max-width:420px; width:90%;
        box-shadow:0 12px 0 #e0cfa8;
        position:relative; overflow:hidden;
        transform:scale(0.85) translateY(20px); opacity:0;
        transition:all 0.35s cubic-bezier(0.34,1.56,0.64,1);
    ">
            <div style="position:absolute;top:0;left:0;right:0;height:7px;background:linear-gradient(90deg,var(--red),var(--pink),var(--orange));border-radius:28px 28px 0 0;"></div>
            <div style="text-align:center;margin-bottom:24px;">
                <div style="font-size:54px;margin-bottom:14px;animation:floatBob 3s ease-in-out infinite;">💳</div>
                <div style="font-family:'Fredoka One',cursive;font-size:22px;color:#4a3a20;margin-bottom:8px;">
                    Konfirmasi Pembayaran
                </div>
                <div style="font-size:13px;font-weight:700;color:#9b8b70;line-height:1.7;">
                    Kamu akan melunasi seluruh denda sebesar<br>
                    <span style="font-family:'Fredoka One',cursive;font-size:22px;color:var(--red);">
                        Rp {{ number_format($totalDenda, 0, ',', '.') }}
                    </span><br>
                    Lanjutkan pembayaran?
                </div>
            </div>
            <div style="display:flex;gap:12px;">
                <button id="modal-cancel" style="
                flex:1;padding:13px;border-radius:14px;border:2.5px solid #f0dfc0;
                background:var(--cream);color:#7a6a50;font-family:'Fredoka One',cursive;
                font-size:16px;cursor:pointer;box-shadow:0 4px 0 #e0cfa8;transition:all 0.2s;
            ">Batal</button>
                <button id="modal-confirm" style="
                flex:1;padding:13px;border-radius:14px;border:none;
                background:var(--red);color:white;font-family:'Fredoka One',cursive;
                font-size:16px;cursor:pointer;box-shadow:0 4px 0 #9b2a1a;transition:all 0.2s;
            ">Ya, Bayar!</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="profileModal">
        <div class="modal-box">
            <button class="modal-close" onclick="closeProfileModal()" type="button"><i class="fa-solid fa-xmark"></i></button>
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
        const overlay = document.getElementById('modal-overlay');
        const modalBox = document.getElementById('modal-box');

        function openBayarModal() {
            overlay.style.display = 'flex';
            requestAnimationFrame(() => {
                modalBox.style.transform = 'scale(1) translateY(0)';
                modalBox.style.opacity = '1';
            });
        }

        function closeBayarModal() {
            modalBox.style.transform = 'scale(0.85) translateY(20px)';
            modalBox.style.opacity = '0';
            setTimeout(() => {
                overlay.style.display = 'none';
            }, 300);
        }

        const btnBayar = document.getElementById('btn-bayar');
        if (btnBayar) {
            btnBayar.addEventListener('click', function(e) {
                /* Ripple */
                const el = document.createElement('span');
                el.classList.add('ripple-el');
                const rect = this.getBoundingClientRect();
                el.style.top = (e.clientY - rect.top) + 'px';
                el.style.left = (e.clientX - rect.left) + 'px';
                this.appendChild(el);
                el.addEventListener('animationend', () => el.remove());
                openBayarModal();
            });
        }

        document.getElementById('modal-cancel').addEventListener('click', closeBayarModal);
        overlay.addEventListener('click', e => {
            if (e.target === overlay) closeBayarModal();
        });

        document.getElementById('modal-confirm').addEventListener('click', function() {
            document.getElementById('form-bayar').submit();
        });

        ['modal-cancel', 'modal-confirm'].forEach(id => {
            const el = document.getElementById(id);
            const isConfirm = id === 'modal-confirm';
            el.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = isConfirm ? '0 6px 0 #9b2a1a' : '0 6px 0 #e0cfa8';
            });
            el.addEventListener('mouseleave', function() {
                this.style.transform = '';
                this.style.boxShadow = isConfirm ? '0 4px 0 #9b2a1a' : '0 4px 0 #e0cfa8';
            });
        });

        function openProfileModal() {
            document.getElementById('profileModal').classList.add('open');
        }

        function closeProfileModal() {
            document.getElementById('profileModal').classList.remove('open');
        }
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('profileModal')) closeProfileModal();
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
        document.querySelectorAll('.toast').forEach(function(toast) {
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 3500);
        });
    </script>
</body>

</html>