<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Siswa - AksaraFlow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin/kelola-siswa-admin.css') }}">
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
            <div class="page-header-left">
                <div class="page-header-text">
                    <h1>Kelola Siswa</h1>
                    <p>Kelola data siswa yang terdaftar di perpustakaan</p>
                </div>
            </div>
            <button class="btn-add" onclick="openTambah()">Tambah Siswa</button>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswas as $s)
                    <tr>
                        <td>
                            <img src="{{ $s->foto ? asset('storage/'.$s->foto) : 'https://ui-avatars.com/api/?name='.urlencode($s->nama).'&background=FF6B35&color=fff' }}"
                                class="img-siswa" alt="{{ $s->nama }}">
                        </td>
                        <td><strong>{{ $s->nama }}</strong></td>
                        <td style="color:#9b8b70;">{{ $s->email }}</td>
                        <td>
                            <div class="action-btns">
                                <button class="btn-icon btn-edit" onclick="editSiswa('{{ $s->id }}', '{{ $s->nama }}', '{{ $s->email }}')">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.siswa.delete', $s->id) }}" method="POST" onsubmit="return confirm('Hapus siswa ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon btn-delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-overlay" id="modalTambah">
        <div class="modal-box">
            <button class="modal-close" onclick="closeTambah()" type="button"><i class="fa-solid fa-xmark"></i></button>
            <p class="modal-title">Tambah Siswa Baru</p>
            <form action="{{ route('admin.siswa.store') }}" method="POST">
                @csrf
                <div class="fg">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                </div>
                <div class="fg">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="nama@email.com" required>
                </div>
                <div class="fg">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min. 5 karakter" required>
                </div>
                <button type="submit" class="btn-submit">Daftarkan Siswa</button>
                <button type="button" class="btn-cancel-text" onclick="closeTambah()">Batal</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modalEdit">
        <div class="modal-box">
            <button class="modal-close" onclick="closeEdit()" type="button"><i class="fa-solid fa-xmark"></i></button>
            <p class="modal-title">Edit Akses Siswa</p>

            <form id="formEdit" method="POST">
                @csrf @method('PUT')
                
                <div class="fg">
                    <label>Email Baru</label>
                    <input type="email" name="email" id="editEmail" placeholder="email@siswa.com" required>
                </div>
                
                <div class="fg">
                    <label>Password Baru (Kosongkan jika tidak ingin ganti)</label>
                    <input type="password" name="password" id="editPassword" placeholder="Masukkan password baru...">
                </div>

                <button type="submit" class="btn-submit">Simpan Perubahan</button>
                <button type="button" class="btn-cancel-text" onclick="closeEdit()">Batal</button>
            </form>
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
                <div class="p-form-group">
                    <label class="p-form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="p-form-input" value="{{ $admin->nama }}" required>
                </div>
                <div class="p-form-group">
                    <label class="p-form-label">Foto Profil</label>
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
    <div class="toast" id="toast">{{ session('toast_success') }}</div>
    @elseif(session('toast_error'))
    <div class="toast toast-error" id="toast">{{ session('toast_error') }}</div>
    @elseif($errors->any())
    <div class="toast toast-error" id="toast">{{ $errors->first() }}</div>
    @endif

    <script>
        function openTambah() { document.getElementById('modalTambah').classList.add('open'); }
        function closeTambah() { document.getElementById('modalTambah').classList.remove('open'); }

        function editSiswa(id, nama, email) {
            document.getElementById('formEdit').action = `/admin/siswa/update/${id}`;
            document.getElementById('editEmail').value = "";
            document.getElementById('editPassword').value = "";
            document.getElementById('modalEdit').classList.add('open');
        }
        function closeEdit() { document.getElementById('modalEdit').classList.remove('open'); }

        function openModal() { document.getElementById('profileModal').classList.add('open'); }
        function closeModal() { document.getElementById('profileModal').classList.remove('open'); }

        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('modalTambah')) closeTambah();
            if (e.target === document.getElementById('modalEdit')) closeEdit();
            if (e.target === document.getElementById('profileModal')) closeModal();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') { closeTambah(); closeEdit(); closeModal(); }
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

        @if($errors->any())
            document.getElementById('modalEdit').classList.add('open');
        @endif

        const toast = document.getElementById('toast');
        if (toast) {
            setTimeout(() => toast.classList.add('show'), 50);
            setTimeout(() => toast.classList.remove('show'), 3500);
        }
    </script>
</body>
</html>