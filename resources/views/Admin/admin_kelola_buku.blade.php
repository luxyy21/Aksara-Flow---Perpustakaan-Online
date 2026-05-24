<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku Admin - AksaraFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/kelola-buku-admin.css') }}">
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
                <h1>Kelola Buku</h1>
                <p>Manajemen seluruh koleksi buku perpustakaan</p>
            </div>
        </div>

        <div class="table-container">
            <div class="header-table">
                <h3 style="font-family:'Fredoka One',cursive; font-size:22px; color:#4a3a20;">Daftar Koleksi Buku</h3>
                <button class="btn-add" onclick="openBukuModal()">
                    <i class="fa-solid fa-plus"></i> Tambah Buku
                </button>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Sampul</th>
                        <th>Judul & Penulis</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukus as $b)
                    <tr>
                        <td>
                            <img src="{{ $b->tipe_sampul == 'url' ? $b->sampul : asset('storage/'.$b->sampul) }}" class="img-preview" alt="{{ $b->judul }}">
                        </td>
                        <td>
                            <strong style="display: block; margin-bottom: 4px; color:#4a3a20;">{{ $b->judul }}</strong>
                            <span style="font-size: 12px; color: #9b8b70;">{{ $b->penulis }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 800; color: {{ $b->stok > 0 ? '#2ECC71' : '#E74C3C' }}; font-family:'Fredoka One',cursive; font-size:18px;">
                                {{ $b->stok }}
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <button type="button" class="btn-edit" title="Edit"
                                    onclick="openEditModal({{ json_encode($b) }})">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>

                                <form action="{{ route('admin.buku.delete', $b->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 60px; color: #9b8b70;">
                            <span style="font-size:48px; display:block; margin-bottom:12px;">📭</span>
                            <span style="font-family:'Fredoka One',cursive; font-size:20px;">Belum ada koleksi buku</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-buku-overlay" id="modalBukuOverlay" onclick="handleBukuOverlayClick(event)">
        <div class="modal-buku">
            <div class="modal-buku-header">
                <h3><i class="fa-solid fa-book-open" style="margin-right:10px;"></i>Tambah Buku Baru</h3>
                <button class="modal-close-btn" onclick="closeBukuModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">

                    <div class="form-group full">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" placeholder="Masukkan judul buku" value="{{ old('judul') }}" required>
                        @error('judul') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" placeholder="Nama penulis" value="{{ old('penulis') }}" required>
                        @error('penulis') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" placeholder="Misal: Fiksi, Sains..." value="{{ old('kategori') }}" required>
                        @error('kategori') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" placeholder="2024" value="{{ old('tahun_terbit') }}" required>
                        @error('tahun_terbit') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Jumlah Halaman</label>
                        <input type="number" name="halaman" placeholder="300" value="{{ old('halaman') }}" required>
                        @error('halaman') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group full">
                        <label>Stok Tersedia</label>
                        <input type="number" name="stok" placeholder="5" value="{{ old('stok') }}" required>
                        @error('stok') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group full">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" placeholder="Tulis sinopsis atau deskripsi buku..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <hr class="form-divider">

                    <div class="form-group full">
                        <label>Sampul Buku</label>
                        <div class="sampul-toggle">
                            <label id="tambah-label-url" class="active" onclick="setSampulType('url', 'tambah')">
                                <input type="radio" name="tipe_sampul" value="url" checked>
                                <span><i class="fa-solid fa-link"></i> Link URL</span>
                            </label>
                            <label id="tambah-label-file" onclick="setSampulType('file', 'tambah')">
                                <input type="radio" name="tipe_sampul" value="file">
                                <span><i class="fa-solid fa-upload"></i> Upload File</span>
                            </label>
                        </div>

                        <div class="sampul-input-section active" id="tambah-sampul-url-section">
                            <input type="text" name="sampul_url" placeholder="https://example.com/cover.jpg" value="{{ old('sampul_url') }}">
                            @error('sampul_url') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="sampul-input-section" id="tambah-sampul-file-section">
                            <input type="file" name="sampul_file" accept="image/jpeg,image/png,image/jpg"
                                style="display:block; width:100%; padding:12px 16px; background:#fff8f0; border:2.5px dashed #f0dfc0; border-radius:12px; color:#4a3a20; cursor:pointer;">
                            @error('sampul_file') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Buku
                    </button>

                </div>
            </form>
        </div>
    </div>

    <div class="modal-buku-overlay" id="modalEditBukuOverlay" onclick="handleEditOverlayClick(event)">
        <div class="modal-buku">
            <div class="modal-buku-header">
                <h3><i class="fa-solid fa-pen-to-square" style="margin-right:10px;"></i>Edit Detail Buku</h3>
                <button class="modal-close-btn" onclick="closeEditModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="formEditBuku" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-grid">

                    <div class="form-group full">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" id="edit_judul" required>
                    </div>

                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" id="edit_penulis" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" id="edit_kategori" required>
                    </div>

                    <div class="form-group">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" id="edit_tahun_terbit" required>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Halaman</label>
                        <input type="number" name="halaman" id="edit_halaman" required>
                    </div>

                    <div class="form-group full">
                        <label>Stok Tersedia</label>
                        <input type="number" name="stok" id="edit_stok" required>
                    </div>

                    <div class="form-group full">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" rows="3" required></textarea>
                    </div>

                    <hr class="form-divider">

                    <div class="form-group full">
                        <label>Sampul Buku</label>
                        <div class="sampul-toggle">
                            <label id="edit-label-url" class="active" onclick="setSampulType('url', 'edit')">
                                <input type="radio" name="tipe_sampul" value="url" id="edit_radio_url" checked>
                                <span><i class="fa-solid fa-link"></i> Link URL</span>
                            </label>
                            <label id="edit-label-file" onclick="setSampulType('file', 'edit')">
                                <input type="radio" name="tipe_sampul" value="file" id="edit_radio_file">
                                <span><i class="fa-solid fa-upload"></i> Upload File Baru</span>
                            </label>
                        </div>

                        <div class="sampul-input-section active" id="edit-sampul-url-section">
                            <input type="text" name="sampul_url" id="edit_url" placeholder="https://example.com/cover.jpg">
                        </div>

                        <div class="sampul-input-section" id="edit-sampul-file-section">
                            <input type="file" name="sampul_file" id="edit_file" accept="image/jpeg,image/png,image/jpg"
                                style="display:block; width:100%; padding:12px 16px; background:#fff8f0; border:2.5px dashed #f0dfc0; border-radius:12px; color:#4a3a20; cursor:pointer;">
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>

                </div>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="profileModal">
        <div class="modal-box">
            <button class="modal-close-btn" onclick="closeProfileModal()" type="button">
                <i class="fa-solid fa-xmark"></i>
            </button>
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
                <div class="form-group-modal">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-input-modal" value="{{ $admin->nama }}" required>
                </div>
                <div class="form-group-modal">
                    <label class="form-label">Foto Profil</label>
                    <label class="file-upload-label" for="fotoInput">
                        <i class="fa-solid fa-image"></i>
                        <span id="fileLabel">Pilih foto baru...</span>
                    </label>
                    <input type="file" id="fotoInput" name="foto" accept="image/*" onchange="previewFoto(this)">
                </div>
                <button type="submit" class="btn-submit-modal">Simpan Perubahan</button>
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

        function closeProfileModal() {
            document.getElementById('profileModal').classList.remove('open');
        }
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('profileModal')) closeProfileModal();
        });


        function openBukuModal() {
            document.getElementById('modalBukuOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeBukuModal() {
            document.getElementById('modalBukuOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        function handleBukuOverlayClick(e) {
            if (e.target === document.getElementById('modalBukuOverlay')) closeBukuModal();
        }

        function openEditModal(buku) {
            const form = document.getElementById('formEditBuku');
            form.action = `/admin/update-buku/${buku.id}`;
            document.getElementById('edit_judul').value = buku.judul;
            document.getElementById('edit_penulis').value = buku.penulis;
            document.getElementById('edit_kategori').value = buku.kategori;
            document.getElementById('edit_stok').value = buku.stok;
            document.getElementById('edit_tahun_terbit').value = buku.tahun_terbit;
            document.getElementById('edit_halaman').value = buku.halaman ?? '';
            document.getElementById('edit_deskripsi').value = buku.deskripsi;
            setSampulType(buku.tipe_sampul, 'edit');
            if (buku.tipe_sampul === 'url') {
                document.getElementById('edit_url').value = buku.sampul;
            }
            document.getElementById('modalEditBukuOverlay').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeEditModal() {
            document.getElementById('modalEditBukuOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        function handleEditOverlayClick(e) {
            if (e.target === document.getElementById('modalEditBukuOverlay')) closeEditModal();
        }

        function setSampulType(type, prefix) {
            const labelUrl = document.getElementById(prefix + '-label-url');
            const labelFile = document.getElementById(prefix + '-label-file');
            const urlSec = document.getElementById(prefix + '-sampul-url-section');
            const fileSec = document.getElementById(prefix + '-sampul-file-section');
            if (type === 'url') {
                labelUrl.classList.add('active');
                labelFile.classList.remove('active');
                urlSec.classList.add('active');
                fileSec.classList.remove('active');
                const radioUrl = document.querySelector(`#${prefix}-label-url input[type="radio"]`);
                if (radioUrl) radioUrl.checked = true;
            } else {
                labelFile.classList.add('active');
                labelUrl.classList.remove('active');
                fileSec.classList.add('active');
                urlSec.classList.remove('active');
                const radioFile = document.querySelector(`#${prefix}-label-file input[type="radio"]`);
                if (radioFile) radioFile.checked = true;
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeBukuModal();
                closeEditModal();
                closeProfileModal();
            }
        });

        @if($errors -> any())
        openBukuModal();
        @endif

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