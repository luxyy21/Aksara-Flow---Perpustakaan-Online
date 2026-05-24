<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            padding: 30px;
            color: #111;
        }

        .page {
            max-width: 780px;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 20px;
            border-bottom: 2px solid #111;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 20px;
            font-weight: 700;
        }

        .header p {
            font-size: 12px;
            color: #888;
            margin-top: 4px;
        }

        .header .logo {
            font-size: 18px;
            font-weight: 800;
            text-align: right;
        }

        .header .logo small {
            display: block;
            font-size: 11px;
            color: #888;
            font-weight: 400;
            margin-top: 2px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1px;
            background: #e0e0e0;
            border: 1px solid #e0e0e0;
            margin-bottom: 28px;
        }

        .stat {
            background: #fff;
            padding: 16px;
            text-align: center;
        }

        .stat b {
            display: block;
            font-size: 22px;
            font-weight: 800;
        }

        .stat span {
            font-size: 11px;
            color: #888;
            margin-top: 3px;
            display: block;
        }

        .stat.dark {
            background: #111;
        }

        .stat.dark b {
            color: #fff;
        }

        .stat.dark span {
            color: #aaa;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }

        th {
            padding: 9px 12px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #111;
            color: #555;
        }

        td {
            padding: 11px 12px;
            border-bottom: 1px solid #eee;
            color: #333;
            vertical-align: middle;
        }

        td strong {
            color: #111;
        }

        td:last-child {
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: 700;
            border-radius: 3px;
        }

        .status.dipinjam {
            border: 1px solid #111;
            color: #111;
        }

        .status.kembali {
            background: #111;
            color: #fff;
        }

        .footer {
            margin-top: 28px;
            padding-top: 16px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #aaa;
        }
    </style>
</head>

<body>
    <div class="page">

        <div class="header">
            <div>
                <h1>Laporan Bulanan — {{ $stats['bulan_nama'] }} {{ date('Y') }}</h1>
                <p>Ringkasan transaksi peminjaman buku</p>
            </div>
            <div class="logo">
                AksaraFlow
                <small>Dicetak: {{ now()->format('d/m/Y H:i') }}</small>
            </div>
        </div>

        <div class="stats">
            <div class="stat"><b>{{ $stats['total'] }}</b><span>Total Transaksi</span></div>
            <div class="stat"><b>{{ $stats['dipinjam'] }}</b><span>Dipinjam</span></div>
            <div class="stat"><b>{{ $stats['kembali'] }}</b><span>Kembali</span></div>
            <div class="stat dark"><b>Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</b><span>Total Denda</span></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Siswa</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dataLaporan as $i => $l)
                <tr>
                    <td style="color:#bbb;">{{ $i + 1 }}</td>
                    <td><strong>{{ $l->siswa->nama ?? $l->nama_siswa }}</strong></td>
                    <td>{{ $l->buku->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($l->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>
                        <span class="status {{ strtolower($l->status) }}">{{ strtoupper($l->status) }}</span>
                    </td>
                    <td>Rp {{ number_format($l->denda, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <span>Dicetak oleh: Admin AksaraFlow</span>
            <span>{{ now()->format('d F Y, H:i') }} WIB</span>
        </div>

    </div>
</body>

</html>