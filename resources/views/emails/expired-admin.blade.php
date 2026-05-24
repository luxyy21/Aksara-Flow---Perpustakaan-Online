<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Kedaluwarsa - AksaraFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/email/expired-admin.css') }}">
</head>

<body>
    <div class="card">
        <h2>Ops</h2>
        <p>Maaf, link atau kode reset password kamu sudah <strong>kedaluwarsa</strong> (melebihi 1 menit)</p>
        <p>Silakan lakukan permintaan reset password ulang</p>
        <a href="{{ route('admin.login') }}" class="btn">Kembali</a>
    </div>
</body>

</html>