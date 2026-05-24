<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Password - AksaraFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/email/reset_form.css') }}">
</head>
<body class="{{ request()->is('admin*') ? 'theme-admin' : 'theme-siswa' }}">

    <div class="card">
        <div class="header">
            <div class="badge">{{ request()->is('admin*') ? 'Akses Admin' : 'Akses Siswa' }}</div>
            <h2>Password Baru</h2>
            <p>Masukkan password baru untuk:<br>
               <span class="email-text">{{ $email }}</span>
            </p>
        </div>

        <form action="{{ request()->is('admin*') ? route('admin.password.update') : route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            
            <div class="input-group">
                <label>PASSWORD BARU</label>
                <input type="password" name="password" placeholder="Minimal 5 karakter" required minlength="5" autofocus>
            </div>

            <div class="input-group">
                <label>KONFIRMASI PASSWORD</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
            </div>

            <button type="submit">Update Password</button>
        </form>
    </div>

</body>
</html>