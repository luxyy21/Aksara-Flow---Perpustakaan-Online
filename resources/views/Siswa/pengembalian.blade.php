<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku - AksaraFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/siswa/pengembalian-siswa.css') }}">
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
        <a href="{{ route('siswa.dashboard') }}" class="logo">
            <div class="logo-name">Aksara<span>Flow</span></div>
        </a>

        <div class="nav-links">
            <a href="{{ route('siswa.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('siswa.katalog') }}" class="nav-link">Katalog</a>
            <a href="{{ route('siswa.pengembalian') }}" class="nav-link active">Pengembalian</a>
            <a href="{{ route('siswa.riwayat') }}" class="nav-link">Riwayat</a>
            <a href="{{ route('siswa.denda') }}" class="nav-link">Denda</a>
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
                <h1>Pengembalian Buku</h1>
                <p>Kembalikan tepat waktu, hindari denda!</p>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Batas Kembali</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjamanAktif as $p)
                    @php
                    $tglSekarang = date('Y-m-d');
                    $tglBatas = date('Y-m-d', strtotime($p->batas_kembali));
                    $dendaTampil = 0;
                    $hari = 0;

                    if ($tglSekarang > $tglBatas) {
                    $detik = strtotime($tglSekarang) - strtotime($tglBatas);
                    $hari = round($detik / (60 * 60 * 24));
                    if ($hari > 0) {
                    $dendaTampil = $hari * 5000;
                    }
                    }

                    $isOverdue = $dendaTampil > 0;
                    $urlSampul = ($p->buku->tipe_sampul == 'url')
                    ? $p->buku->sampul
                    : asset('storage/' . $p->buku->sampul);
                    @endphp
                    <tr>
                        <td>
                            <div class="book-cell">
                                <div class="book-cover-thumb">
                                    @if($p->buku->sampul)
                                    <img src="{{ $urlSampul }}" alt="{{ $p->buku->judul }}">
                                    @else
                                    <div class="book-cover-thumb-placeholder">📖</div>
                                    @endif
                                </div>
                                <div>
                                    <div class="book-title-cell">{{ $p->buku->judul }}</div>
                                    <div class="book-meta-cell">
                                        {{ $p->buku->penulis ?? '-' }}<br>
                                        Dipinjam: {{ date('d M Y', strtotime($p->tanggal_pinjam)) }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="date-badge {{ $isOverdue ? 'overdue' : '' }}">
                                {{ date('d M Y', strtotime($p->batas_kembali)) }}
                            </div>
                        </td>

                        <td>
                            <div class="denda-wrap">
                                @if($isOverdue)
                                <span class="denda-amount terlambat">
                                    Rp {{ number_format($dendaTampil, 0, ',', '.') }}
                                </span>
                                <span class="denda-label terlambat">
                                    Terlambat {{ $hari }} hari
                                </span>
                                @else
                                <span class="denda-amount aman">
                                    Rp 0
                                </span>
                                <span class="denda-label aman">Tepat Waktu</span>
                                @endif
                            </div>
                        </td>

                        <td>
                            <form action="{{ route('siswa.peminjaman.kembali', $p->id) }}" method="POST" class="form-kembali">
                                @csrf
                                <input type="hidden" name="denda_input" value="{{ $dendaTampil }}">
                                <button type="button" class="btn-return" data-denda="{{ $dendaTampil }}" data-judul="{{ $p->buku->judul }}">
                                    <i class="fa-solid fa-arrow-rotate-left"></i> Kembalikan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <span class="empty-icon">🎉</span>
                                <div class="empty-title">Semua Buku Sudah Kembali!</div>
                                <div class="empty-sub">Kamu tidak punya pinjaman aktif saat ini.</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div id="modal-overlay" style="
        display:none; position:fixed; inset:0; z-index:200;
        background:rgba(80,60,20,0.35); backdrop-filter:blur(4px);
        align-items:center; justify-content:center;
    ">
        <div id="modal-box" style="
            background:white; border-radius:28px; border:3px solid #f0dfc0;
            padding:36px 32px; max-width:420px; width:90%;
            box-shadow:0 12px 0 #e0cfa8;
            position:relative; overflow:hidden;
            transform:scale(0.85) translateY(20px);
            transition:all 0.35s cubic-bezier(0.34,1.56,0.64,1);
        ">
            <div style="position:absolute;top:0;left:0;right:0;height:7px;background:linear-gradient(90deg,var(--orange),var(--pink),var(--purple));border-radius:28px 28px 0 0;"></div>
            <div style="text-align:center;margin-bottom:20px;">
                <div style="font-size:52px;margin-bottom:12px;animation:floatBob 3s ease-in-out infinite;">🔄</div>
                <div style="font-family:'Fredoka One',cursive;font-size:22px;color:#4a3a20;margin-bottom:6px;">
                    Konfirmasi Pengembalian
                </div>
                <div id="modal-desc" style="font-size:13px;font-weight:700;color:#9b8b70;line-height:1.6;"></div>
            </div>
            <div style="display:flex;gap:12px;">
                <button id="modal-cancel" style="
                    flex:1;padding:13px;border-radius:14px;border:2.5px solid #f0dfc0;
                    background:var(--cream);color:#7a6a50;font-family:'Fredoka One',cursive;
                    font-size:16px;cursor:pointer;box-shadow:0 4px 0 #e0cfa8;
                    transition:all 0.2s;
                ">Batal</button>
                <button id="modal-confirm" style="
                    flex:1;padding:13px;border-radius:14px;border:none;
                    background:var(--green);color:white;font-family:'Fredoka One',cursive;
                    font-size:16px;cursor:pointer;box-shadow:0 4px 0 #1a8a4a;
                    transition:all 0.2s;
                ">Ya, Kembalikan!</button>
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
    <div class="toast" style="border-left-color: var(--green);">{{ session('toast_success') }}</div>
    @endif

    @if(session('toast_error'))
    <div class="toast" style="border-left-color: var(--red); color: var(--red);">{{ session('toast_error') }}</div>
    @endif

    <script>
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

        const overlay = document.getElementById('modal-overlay');
        const modalBox = document.getElementById('modal-box');
        const modalDesc = document.getElementById('modal-desc');
        let targetForm = null;

        function openModal(judul, denda, form) {
            targetForm = form;
            const dendaText = denda > 0 ?
                `<br>Kamu memiliki denda <strong style="color:#c0300a;">Rp ${Number(denda).toLocaleString('id-ID')}</strong> yang akan diproses.` :
                `<br>Tidak ada denda. Terima kasih sudah tepat waktu!`;
            modalDesc.innerHTML = `Kembalikan buku<br><strong style="color:#4a3a20;">"${judul}"</strong>?${dendaText}`;
            overlay.style.display = 'flex';
            requestAnimationFrame(() => {
                modalBox.style.transform = 'scale(1) translateY(0)';
                modalBox.style.opacity = '1';
            });
        }

        function closeModal() {
            modalBox.style.transform = 'scale(0.85) translateY(20px)';
            modalBox.style.opacity = '0';
            setTimeout(() => {
                overlay.style.display = 'none';
                targetForm = null;
            }, 300);
        }

        document.querySelectorAll('.btn-return').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const el = document.createElement('span');
                el.classList.add('ripple-el');
                const rect = this.getBoundingClientRect();
                el.style.top = (e.clientY - rect.top) + 'px';
                el.style.left = (e.clientX - rect.left) + 'px';
                this.appendChild(el);
                el.addEventListener('animationend', () => el.remove());
                openModal(this.dataset.judul, this.dataset.denda, this.closest('form'));
            });
        });

        document.getElementById('modal-cancel').addEventListener('click', closeModal);
        overlay.addEventListener('click', e => {
            if (e.target === overlay) closeModal();
        });
        document.getElementById('modal-confirm').addEventListener('click', function() {
            if (targetForm) targetForm.submit();
        });

        document.getElementById('modal-cancel').addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 6px 0 #e0cfa8';
        });
        document.getElementById('modal-cancel').addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '0 4px 0 #e0cfa8';
        });
        document.getElementById('modal-confirm').addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 6px 0 #1a8a4a';
        });
        document.getElementById('modal-confirm').addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '0 4px 0 #1a8a4a';
        });
    </script>

</body>

</html>