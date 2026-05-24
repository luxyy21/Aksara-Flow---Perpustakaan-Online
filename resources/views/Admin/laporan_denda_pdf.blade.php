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
            margin-bottom: 20px;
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

        .banner {
            border: 1.5px solid #111;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .banner p {
            font-size: 13px;
            font-weight: 600;
        }

        .banner small {
            font-size: 11px;
            color: #888;
            display: block;
            margin-top: 2px;
        }

        .banner b {
            font-size: 22px;
            font-weight: 800;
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

        th:last-child {
            text-align: right;
        }

        td {
            padding: 11px 12px;
            border-bottom: 1px solid #eee;
            color: #333;
            vertical-align: middle;
        }

        td:last-child {
            text-align: right;
            font-weight: 700;
        }

        td small {
            display: block;
            color: #aaa;
            font-size: 10.5px;
            margin-top: 2px;
        }

        .lunas {
            background: #111;
            color: #fff;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: 700;
            border-radius: 3px;
        }

        .belum {
            border: 1px solid #111;
            color: #111;
            padding: 2px 8px;
            font-size: 10px;
            font-weight: 700;
            border-radius: 3px;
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
                <h1>Laporan Denda — {{ $stats['bulan_nama'] }} {{ date('Y') }}</h1>
                <p>Rekap denda keterlambatan pengembalian buku</p>
            </div>
            <div class="logo">
                AksaraFlow
                <small>Dicetak: {{ now()->format('d/m/Y H:i') }}</small>
            </div>
        </div>

        <div class="stats">
            <div class="stat"><b>{{ $stats['total'] }}</b><span>Total Data</span></div>
            <div class="stat"><b>{{ $stats['belum_bayar'] }}</b><span>Belum Bayar</span></div>
            <div class="stat"><b>{{ $stats['lunas'] }}</b><span>Sudah Lunas</span></div>
            <div class="stat dark"><b>Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</b><span>Total Denda</span></div>
        </div>

        <div class="banner">
            <div>
                <p>Total Tagihan Belum Lunas</p>
                <small>{{ $stats['belum_bayar'] }} siswa belum membayar</small>
            </div>
            <b>Rp {{ number_format($stats['total_denda_belum'], 0, ',', '.') }}</b>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Siswa</th>
                    <th>Judul Buku</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataLaporan as $i => $d)
                <tr>
                    <td style="color:#bbb;">{{ $i + 1 }}</td>
                    <td>
                        {{ $d->nama_siswa }}
                        <small>ID: {{ $d->siswa_id }}</small>
                    </td>
                    <td>{{ $d->buku->judul ?? '-' }}</td>
                    <td>{{ $d->tanggal_kembali ? \Carbon\Carbon::parse($d->tanggal_kembali)->format('d M Y') : '-' }}</td>
                    <td>
                        @if($d->status == 'lunas')
                        <span class="lunas">Lunas</span>
                        @else
                        <span class="belum">Belum Bayar</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($d->denda, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:30px; color:#bbb;">Tidak ada data denda.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <span>Dicetak oleh: Admin AksaraFlow</span>
            <span>{{ now()->format('d F Y, H:i') }} WIB</span>
        </div>

    </div>
</body>

</html>