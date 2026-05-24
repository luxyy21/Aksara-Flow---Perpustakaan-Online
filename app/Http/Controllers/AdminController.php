<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginAdmin;
use App\Models\DaftarAdmin;
use App\Models\DaftarSiswa;
use App\Models\Aktivitas;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{

    // Proses Login Admin
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $adminCheck = LoginAdmin::where('email', $request->email)->first();

        if (!$adminCheck) {
            return redirect()->route('admin.login')
                ->with('to_register', true)
                ->withErrors(['email' => __('Admin email not found. Please register first.')]);
        }

        if ($adminCheck->password !== $request->password) {
            return redirect()->back()
                ->withErrors(['password' => __('Admin email or password is wrong')]);
        }

        Auth::guard('admin')->login($adminCheck);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('toast_success', __('Welcome') . ', Admin ' . $adminCheck->nama . '!');
    }

    // Proses Register Admin
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'     => 'required|unique:login_admins,nama',
            'email'    => 'required|email|unique:login_admins,email',
            'password' => 'required|min:8'
        ], [
            'email.unique' => __('The email has already been taken.'),
            'nama.unique'  => __('The name has already been taken')
        ]);

        if ($validator->fails()) {
            $errors    = $validator->errors();
            $namaFail  = $errors->has('nama');
            $emailFail = $errors->has('email');

            $redirect = redirect()->back()
                ->withInput()
                ->withErrors($validator);

            if ($namaFail && !$emailFail) {
                return $redirect->with('reg_keep_email_password', true);
            }

            if (!$namaFail && $emailFail) {
                return $redirect->with('reg_keep_nama', true);
            }

            return redirect()->back()->withErrors($validator);
        }

        $admin = DaftarAdmin::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        LoginAdmin::create([
            'id'       => $admin->id,
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        Aktivitas::create([
            'admin_id' => $admin->id,
            'judul'    => __('New Admin!'),
            'pesan'    => __('Admin') . ' ' . $request->nama . ' ' . __('just joined'),
            'warna'    => 'p'
        ]);

        return redirect()->route('admin.login')
            ->with('toast_success', __('Admin successfully registered! Please Login'))
            ->with('reg_success', true);
    }

    // Lupa Password Admin - Kirim Email Link
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = LoginAdmin::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => __('Admin email not found')]);
        }


        $resetLink = URL::temporarySignedRoute(
            'admin.password.reset',
            now()->addMinutes(1),
            ['email' => $user->email]
        );

        try {
            Mail::send('emails.admin_reset', ['user' => $user, 'resetLink' => $resetLink], function ($message) use ($user) {
                $message->to($user->email)->subject('Reset Password Admin AksaraFlow');
            });
            return back()->with('toast_success', 'Link reset terkirim (1 menit)!');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email']);
        }
    }

    // Form Reset Password dari Link Email
    public function showResetForm(Request $request, $email)
    {

        if (! $request->hasValidSignature()) {
            return view('emails.expired-admin');
        }

        return view('emails.reset_form', ['email' => $email]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:5|confirmed',
        ]);

        $admin = LoginAdmin::where('email', $request->email)->first();

        if ($admin) {
            $admin->update(['password' => $request->password]);
            DaftarAdmin::where('email', $request->email)->update(['password' => $request->password]);

            return redirect()->route('admin.login')
                ->with('toast_success', __('Admin Password Successfully Updated!'));
        }

        return back()->withErrors(['email' => __('Failed to update, email not found')]);
    }

    // Logout Admin
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('toast_success', __('Successfully logged out.'));
    }


    // Menampilkan Halaman Login Admin 
    public function index()
    {
        $totalSiswa = DaftarSiswa::count();
        $aktivitas = Aktivitas::latest()->take(5)->get();
        return view('admin.login_admin', compact('totalSiswa', 'aktivitas'));
    }

    // Menampilkan Dashboard Admin
    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();

        $totalSiswa = \App\Models\DaftarSiswa::count();
        $totalBuku  = \App\Models\Buku::count();
        $bukus      = \App\Models\Buku::all();
        $aktivitas  = \App\Models\Aktivitas::latest()->take(5)->get();

        $grafik = \App\Models\Peminjaman::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->pluck('total', 'bulan')
            ->all();

        $dataBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataBulanan[] = $grafik[$i] ?? 0;
        }

        return view('admin.admin_dashboard', compact('admin', 'totalSiswa', 'totalBuku', 'aktivitas', 'bukus', 'dataBulanan'));
    }

    // Proses Update Profil Admin
    public function updateProfil(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $validator = Validator::make($request->all(), [
            'nama' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('login_admins', 'nama')->ignore($admin->id),
            ],
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama.unique' => 'Nama ini telah digunakan admin lain!',
        ]);

        if ($validator->fails()) {
            return back()->with('toast_error', $validator->errors()->first());
        }

        $data = ['nama' => $request->nama];

        if ($request->hasFile('foto')) {
            if ($admin->foto && Storage::disk('public')->exists($admin->foto)) {
                Storage::disk('public')->delete($admin->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_admin', 'public');
        }

        LoginAdmin::where('id', $admin->id)->update($data);
        DaftarAdmin::where('email', $admin->email)->update($data);

        return back()->with('toast_success', 'Profil berhasil diperbarui!');
    }

    // Menampilkan Daftar Siswa
    public function kelolaSiswa()
    {
        $siswas = \App\Models\DaftarSiswa::latest()->get();
        return view('Admin.admin_kelola_siswa', compact('siswas'));
    }

    // Tambah Siswa Baru (oleh Admin)
    public function tambahSiswa(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'     => 'required|string|max:255|unique:daftar_siswas,nama',
            'email'    => 'required|email|unique:daftar_siswas,email',
            'password' => 'required|min:5',
        ], [
            'nama.required'     => __('Name is required!'),
            'nama.unique'       => __('This name is already used by another student!'),
            'email.required'    => __('Email is required!'),
            'email.email'       => __('Invalid email format!'),
            'email.unique'      => __('This email is already used by another student!'),
            'password.required' => __('Password is required!'),
            'password.min'      => __('Password must be at least 5 characters!'),
        ]);

        if ($validator->fails()) {
            return back()->with('toast_error', $validator->errors()->first());
        }

        \App\Models\DaftarSiswa::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        \App\Models\LoginSiswa::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        return back()->with('toast_success', __('Student successfully added!'));
    }

    // Update Data Login Siswa (oleh Admin)
    public function updateSiswa(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email|unique:daftar_siswas,email,' . $id,
            'password' => 'nullable|min:5'
        ], [
            'email.unique'   => __('This email is already used by another student!'),
            'email.required' => __('Email is required!'),
            'email.email'    => __('Invalid email format!'),
            'password.min'   => __('Password must be at least 5 characters!'),
        ]);

        if ($validator->fails()) {
            return back()->with('toast_error', $validator->errors()->first());
        }

        $siswa = \App\Models\DaftarSiswa::findOrFail($id);
        $emailLama = $siswa->email;

        $updateData = ['email' => $request->email];
        if ($request->filled('password')) {
            $updateData['password'] = $request->password;
        }

        $siswa->update($updateData);
        \App\Models\LoginSiswa::where('email', $emailLama)->update($updateData);

        return back()->with('toast_success', __('Student login data successfully updated!'));
    }

    // Hapus Siswa
    public function hapusSiswa($id)
    {
        $siswa = \App\Models\DaftarSiswa::findOrFail($id);

        $sedangMeminjam = \App\Models\Peminjaman::where('siswa_id', $id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sedangMeminjam) {
            return back()->with('toast_error', 'Siswa "' . $siswa->nama . '" ' . __('cannot be deleted because they still have an active loan!'));
        }

        $masihAdaDenda = \App\Models\Peminjaman::where('siswa_id', $id)
            ->where('denda', '>', 0)
            ->exists();

        if ($masihAdaDenda) {
            return back()->with('toast_error', 'Siswa "' . $siswa->nama . '" ' . __('cannot be deleted because they still have unpaid fines!'));
        }

        \App\Models\LoginSiswa::where('email', $siswa->email)->delete();
        $siswa->delete();

        return back()->with('toast_success', __('Student successfully deleted!'));
    }


    // Menampilkan Daftar Buku
    public function kelolaBuku()
    {
        $bukus = Buku::latest()->get();
        return view('admin.admin_kelola_buku', compact('bukus'));
    }

    // Tambah Buku Baru
    public function tambahbuku(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul'        => 'required',
            'penulis'      => 'required',
            'deskripsi'    => 'required',
            'kategori'     => 'required',
            'tahun_terbit' => 'required|numeric',
            'halaman'      => 'required|numeric',
            'stok'         => 'required|numeric',
            'tipe_sampul'  => 'required|in:url,file',
            'sampul_url'   => 'required_if:tipe_sampul,url',
            'sampul_file'  => 'required_if:tipe_sampul,file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $bukuExisting = Buku::whereRaw('LOWER(judul) = ?', [strtolower($request->judul)])->first();

        if ($bukuExisting) {

            $bukuExisting->increment('stok', $request->stok);

            Aktivitas::create([
                'judul' => 'Stok Diperbarui!',
                'pesan' => 'Admin menambah stok buku: "' . $bukuExisting->judul . '" (+' . $request->stok . ')',
                'warna' => 'b'
            ]);

            return redirect()->route('admin.buku.index')
                ->with('toast_success', 'Buku "' . $bukuExisting->judul . '" sudah ada! Stok berhasil ditambah +' . $request->stok . '');
        }

        $sampul = null;
        if ($request->tipe_sampul == 'file') {
            if ($request->hasFile('sampul_file')) {
                $sampul = $request->file('sampul_file')->store('sampul_buku', 'public');
            } else {
                return back()->withErrors(['sampul_file' => __('Book cover file is required.')])->withInput();
            }
        } else {
            $sampul = $request->sampul_url;
        }

        Buku::create([
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'deskripsi'    => $request->deskripsi,
            'kategori'     => $request->kategori,
            'tahun_terbit' => $request->tahun_terbit,
            'halaman'      => $request->halaman,
            'stok'         => $request->stok,
            'tipe_sampul'  => $request->tipe_sampul,
            'sampul'       => $sampul,
            'rating'       => 0,
            'total_review' => 0
        ]);

        Aktivitas::create([
            'judul' => __('New Book!'),
            'pesan' => __('Admin added a book: ') . $request->judul,
            'warna' => 'g'
        ]);

        return redirect()->route('admin.buku.index')->with('toast_success', __('Book successfully added!'));
    }

    // Tampilkan Halaman Edit Buku
    public function editBuku($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.edit_buku', compact('buku'));
    }

    // Proses Update Buku
    public function updateBuku(Request $request, $id)
    {
        $request->validate([
            'judul'        => 'required',
            'penulis'      => 'required',
            'deskripsi'    => 'required',
            'kategori'     => 'required',
            'tahun_terbit' => 'required|numeric',
            'halaman'      => 'required|numeric',
            'stok'         => 'required|numeric',
            'tipe_sampul'  => 'required|in:url,file',
            'sampul_url'   => 'required_if:tipe_sampul,url',
            'sampul_file'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $buku = Buku::findOrFail($id);

        $buku->judul        = $request->judul;
        $buku->penulis      = $request->penulis;
        $buku->deskripsi    = $request->deskripsi;
        $buku->kategori     = $request->kategori;
        $buku->tahun_terbit = $request->tahun_terbit;
        $buku->halaman      = $request->halaman;
        $buku->stok         = $request->stok;

        if ($request->tipe_sampul == 'file') {
            if ($request->hasFile('sampul_file')) {
                if ($buku->tipe_sampul == 'file' && Storage::disk('public')->exists($buku->sampul)) {
                    Storage::disk('public')->delete($buku->sampul);
                }
                $path = $request->file('sampul_file')->store('sampul_buku', 'public');
                $buku->sampul = $path;
            }
            $buku->tipe_sampul = 'file';
        } else {
            if ($buku->tipe_sampul == 'file' && Storage::disk('public')->exists($buku->sampul)) {
                Storage::disk('public')->delete($buku->sampul);
            }
            $buku->sampul      = $request->sampul_url;
            $buku->tipe_sampul = 'url';
        }

        $buku->save();

        return redirect()->route('admin.buku.index')->with('toast_success', __('Book successfully updated!'));
    }

    // Hapus Buku
    public function hapusBuku($id)
    {
        $buku = Buku::findOrFail($id);

        $sedangDipinjam = \App\Models\Peminjaman::where('buku_id', $id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sedangDipinjam) {
            return back()->with('toast_error', 'Buku "' . $buku->judul . '" ' . __('cannot be deleted because it is currently borrowed!'));
        }

        if ($buku->tipe_sampul == 'file' && Storage::disk('public')->exists($buku->sampul)) {
            Storage::disk('public')->delete($buku->sampul);
        }

        $buku->delete();

        return back()->with('toast_success', __('Book successfully deleted!'));
    }

    // Menampilkan Semua Data Peminjaman
    public function tampilkanPeminjaman()
    {
        $semuaPeminjaman = \App\Models\Peminjaman::with(['siswa', 'buku'])
            ->latest()
            ->get();

        $siswas = \App\Models\DaftarSiswa::all();
        $bukus  = \App\Models\Buku::where('stok', '>', 0)->get();

        return view('Admin.admin_kelola_peminjaman', compact('semuaPeminjaman', 'siswas', 'bukus'));
    }

    // Catat Peminjaman Baru (Manual oleh Admin)
    public function catatPeminjamanBaru(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:daftar_siswas,id',
            'buku_id'  => 'required|exists:bukus,id',
            'durasi'   => 'required|in:1,3,6,7',
        ]);

        $sudahPinjamBukuIni = \App\Models\Peminjaman::where('siswa_id', $request->siswa_id)
            ->where('buku_id', $request->buku_id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjamBukuIni) {
            return back()->with('toast_error', __('This student is still borrowing this book. Please return it first!'));
        }

        $siswa        = \App\Models\DaftarSiswa::findOrFail($request->siswa_id);
        $buku         = \App\Models\Buku::findOrFail($request->buku_id);
        $batasKembali = \Carbon\Carbon::now()->addDays((int) $request->durasi);

        \App\Models\Peminjaman::create([
            'siswa_id'       => $request->siswa_id,
            'nama_siswa'     => $siswa->nama,
            'buku_id'        => $request->buku_id,
            'tanggal_pinjam' => now(),
            'batas_kembali'  => $batasKembali,
            'status'         => 'dipinjam',
            'denda'          => 0,
        ]);

        $buku->decrement('stok');

        \App\Models\Aktivitas::create([
            'siswa_id' => $siswa->id,
            'judul'    => '📌 Pinjaman Manual',
            'pesan'    => 'Buku "' . $buku->judul . '" telah ditambahkan oleh Admin.',
            'warna'    => 'b'
        ]);

        return back()->with('toast_success', __('Manual loan data successfully recorded!'));
    }

    // Konfirmasi Pengembalian Buku (oleh Admin)
    public function konfirmasiBukuKembali($id)
    {
        $pinjam = \App\Models\Peminjaman::findOrFail($id);

        $tglBatas    = \Carbon\Carbon::parse($pinjam->batas_kembali)->startOfDay();
        $tglSekarang = \Carbon\Carbon::now()->startOfDay();
        $selisihHari = (int) $tglBatas->diffInDays($tglSekarang, false);
        $denda       = ($selisihHari > 0) ? $selisihHari * 5000 : 0;

        $pinjam->update([
            'status'          => 'kembali',
            'tanggal_kembali' => now(),
            'denda'           => $denda
        ]);

        $buku = \App\Models\Buku::find($pinjam->buku_id);
        $buku->increment('stok');

        if ($denda > 0) {
            \App\Models\Aktivitas::create([
                'siswa_id' => $pinjam->siswa_id,
                'judul'    => '💰 Tagihan Denda',
                'pesan'    => 'Buku "' . $buku->judul . '" dikonfirmasi admin. Terlambat ' . $selisihHari . ' hari. Denda: Rp ' . number_format($denda, 0, ',', '.'),
                'warna'    => 'y'
            ]);
        }

        return back()->with('toast_success', __('Book received.') . ' ' . ($denda > 0 ? __('Fine recorded: Rp') . $denda : __('No fine.')));
    }

    // Menampilkan Daftar Denda
    public function kelolaDenda()
    {
        $semuaDenda = \App\Models\Peminjaman::with('buku')
            ->where(function ($q) {
                $q->where('denda', '>', 0)
                    ->orWhere('status', 'lunas');
            })
            ->latest()
            ->get();

        return view('Admin.admin_kelola_denda', compact('semuaDenda'));
    }
    
    // Unduh laporan peminjaman PDF
    public function unduhLaporanPDF(Request $request)
    {
        $bulan = $request->bulan;
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $dataLaporan = \App\Models\Peminjaman::with(['siswa', 'buku'])
            ->where(function ($q) use ($bulan) {

                $q->whereMonth('tanggal_pinjam', $bulan)
                    ->whereYear('tanggal_pinjam', 2026);
            })
            ->orWhere(function ($q) use ($bulan) {

                $q->whereMonth('tanggal_kembali', $bulan)
                    ->whereYear('tanggal_kembali', 2026)
                    ->where('status', 'dikembalikan');
            })
            ->get();

        $stats = [
            'total'       => $dataLaporan->count(),
            'dipinjam'    => $dataLaporan->where('status', 'dipinjam')->count(),
            'kembali'     => $dataLaporan->where('status', 'dikembalikan')->count(),
            'total_denda' => $dataLaporan->sum('denda'),
            'bulan_nama'  => $namaBulan[$bulan] ?? 'Laporan'
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan_pdf', compact('dataLaporan', 'stats'));

        return $pdf->download('Laporan_AksaraFlow_' . $stats['bulan_nama'] . '_2026.pdf');
    }

    // Unduh laporan denda PDF
    public function unduhLaporanDendaPDF(Request $request)
    {
        $bulan = $request->bulan;
        $namaBulan = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $dataLaporan = \App\Models\Peminjaman::with(['buku'])
            ->where('denda', '>', 0)
            ->whereMonth('tanggal_kembali', $bulan)
            ->whereYear('tanggal_kembali', date('Y'))
            ->get();


        $stats = [
            'total'            => $dataLaporan->count(),
            'belum_bayar'      => $dataLaporan->whereNotIn('status', ['lunas'])->count(),
            'lunas'            => $dataLaporan->where('status', 'lunas')->count(),
            'total_denda'      => $dataLaporan->sum('denda'),
            'total_denda_belum' => $dataLaporan->whereNotIn('status', ['lunas'])->sum('denda'), // ← tambah ini
            'bulan_nama'       => $namaBulan[$bulan - 1] ?? 'Laporan',
        ];


        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan_denda_pdf', compact('dataLaporan', 'stats'));
        return $pdf->download('Laporan_Denda_AksaraFlow_' . $stats['bulan_nama'] . '_' . date('Y') . '.pdf');
    }
}
