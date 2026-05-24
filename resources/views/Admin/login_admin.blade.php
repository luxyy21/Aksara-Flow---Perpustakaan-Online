<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Login Admin - AksaraFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/admin/login-admin.css') }}">
</head>

<body>

    <div class="bg-wrap">
        <div class="bg-clouds"></div>
        <div class="floating-shape" style="width:180px;height:180px;background:#FF6B35;opacity:.08;top:8%;left:5%;animation-duration:7s;"></div>
        <div class="floating-shape" style="width:120px;height:120px;background:#9B59B6;opacity:.07;top:20%;right:8%;animation-duration:6s;animation-delay:.8s;"></div>
        <div class="floating-shape" style="width:100px;height:100px;background:#3498DB;opacity:.07;bottom:25%;left:12%;animation-duration:8s;animation-delay:1.5s;"></div>
        <div class="floating-shape" style="width:90px;height:90px;background:#FFD93D;opacity:.08;bottom:15%;right:15%;animation-duration:5.5s;animation-delay:2s;"></div>
    </div>

    <div class="deco-star" style="top:18%;left:3%;animation-duration:4s;">🔑</div>
    <div class="deco-star" style="top:35%;right:4%;animation-duration:5s;animation-delay:1s;font-size:22px;">📋</div>
    <div class="deco-star" style="bottom:30%;left:5%;animation-duration:6s;animation-delay:0.5s;font-size:20px;">🛡️</div>
    <div class="deco-star" style="bottom:20%;right:3%;animation-duration:4.5s;animation-delay:1.5s;font-size:18px;">✨</div>

    <nav>
        <a href="{{ route('homeadmin') }}" class="logo">
            <div class="logo-name">Aksara<span>Flow</span></div>
        </a>
        <div class="nav-right">
            <a href="{{ route('homeadmin') }}" class="back-btn">Kembali Beranda</a>
        </div>
    </nav>

    <div class="page">
        <div class="main-wrap">
            <div class="hero">
                <div class="badge-pill">
                    Selamat Datang, Admin
                </div>
                <h1 class="hero-title">
                    <span class="line1">Panel Khusus</span>
                    <span class="line2">Petugas!</span>
                </h1>
                <p class="hero-sub">
                    Kelola buku, peminjaman, dan data anggota perpustakaan AksaraFlow dengan mudah dan efisien
                </p>
            </div>

            <div class="card">

                <div class="tabs" id="tabs-wrap">
                    <button class="tab-btn {{ session('to_register') || $errors->has('nama') || session('reg_keep_nama') || session('reg_keep_email_password') ? '' : 'active' }}" id="btn-login" onclick="toggleTab('login')">Masuk</button>
                    <button class="tab-btn {{ session('to_register') || $errors->has('nama') || session('reg_keep_nama') || session('reg_keep_email_password') ? 'active' : '' }}" id="btn-signup" onclick="toggleTab('signup')">Daftar</button>
                </div>

                <div class="form-panel {{ session('to_register') || $errors->has('nama') || session('reg_keep_nama') || session('reg_keep_email_password') ? '' : 'active' }}" id="login-form">
                    <form action="{{ route('admin.login.post') }}" method="POST">
                        @csrf
                        <div class="field">
                            <label>Alamat Email</label>
                            <div class="input-wrap">
                                <span class="input-icon"></span>
                                <input type="email" name="email" required placeholder="nama@email.com" />
                            </div>
                        </div>
                        <div class="field">
                            <label>Kata Sandi</label>
                            <div class="input-wrap">
                                <span class="input-icon"></span>
                                <input type="password" name="password" required placeholder="••••••••" />
                            </div>
                            <div class="forgot">
                                <a href="javascript:void(0)" onclick="openForgot()">Lupa Password?</a>
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">Masuk Sekarang</button>
                    </form>
                </div>

                <div class="form-panel {{ session('to_register') || $errors->has('nama') || session('reg_keep_nama') || session('reg_keep_email_password') ? 'active' : '' }}" id="signup-form">
                    <form action="{{ route('admin.register.post') }}" method="POST">
                        @csrf
                        <div class="field">
                            <label>Nama Lengkap</label>
                            <div class="input-wrap">
                                <span class="input-icon"></span>
                                <input type="text" name="nama"
                                    value="{{ session('reg_keep_nama') ? old('nama') : '' }}"
                                    required placeholder="Masukkan nama lengkap" />
                            </div>
                        </div>
                        <div class="field">
                            <label>Alamat Email</label>
                            <div class="input-wrap">
                                <span class="input-icon"></span>
                                <input type="email" name="email"
                                    value="{{ session('reg_keep_email_password') ? old('email') : '' }}"
                                    required placeholder="nama@email.com" />
                            </div>
                        </div>
                        <div class="field">
                            <label>Password (Min. 8 Karakter)</label>
                            <div class="input-wrap">
                                <span class="input-icon"></span>
                                <input type="password" id="reg-password" name="password"
                                    minlength="8" required placeholder="Minimal 8 karakter" />
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">Buat Akun Admin</button>
                    </form>
                </div>

                <div class="form-panel" id="forgot-panel">
                    <div class="forgot-header">
                        <h3>Pulihkan Kata Sandi</h3>
                        <p>Masukkan email untuk menerima link reset</p>
                    </div>
                    <form action="{{ route('admin.password.email') }}" method="POST">
                        @csrf
                        <div class="field">
                            <label>Email Terdaftar</label>
                            <div class="input-wrap">
                                <input type="email" name="email" required placeholder="nama@email.com" />
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">Kirim Link Reset</button>
                        <div style="text-align:center;margin-top:16px;">
                            <a href="{{ route('homeadmin') }}"
                                style="font-size:13px;font-weight:800;color:var(--orange);text-decoration:none;">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

    @if(session('toast_success'))
    <div class="toast" id="toast">{{ session('toast_success') }}</div>
    @elseif($errors->any())
    <div class="toast toast-error" id="toast">{{ $errors->first() }}</div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const tabs = document.getElementById('tabs-wrap');
        const loginForm = document.getElementById('login-form');
        const signupForm = document.getElementById('signup-form');
        const forgotPanel = document.getElementById('forgot-panel');
        const btnLogin = document.getElementById('btn-login');
        const btnSignup = document.getElementById('btn-signup');

        function toggleTab(tab) {
            if (tabs) tabs.style.display = 'flex';
            loginForm.classList.remove('active');
            signupForm.classList.remove('active');
            forgotPanel.classList.remove('active');

            if (tab === 'login') {
                loginForm.classList.add('active');
                if (btnLogin) btnLogin.classList.add('active');
                if (btnSignup) btnSignup.classList.remove('active');
            } else {
                signupForm.classList.add('active');
                if (btnSignup) btnSignup.classList.add('active');
                if (btnLogin) btnLogin.classList.remove('active');
            }
        }

        function openForgot() {
            if (tabs) tabs.style.display = 'none';
            loginForm.classList.remove('active');
            signupForm.classList.remove('active');
            forgotPanel.classList.add('active');
        }

        document.addEventListener('DOMContentLoaded', function () {
            @if(session('to_register') || $errors->has('nama') || session('reg_keep_nama') || session('reg_keep_email_password'))
                toggleTab('signup');
            @endif

            const toast = document.getElementById('toast');
            if (toast) {
                setTimeout(() => toast.classList.add('show'), 50);
                setTimeout(() => toast.classList.remove('show'), 3500);
            }
        });
    </script>

</body>

</html>