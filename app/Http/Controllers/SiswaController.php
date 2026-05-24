<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginSiswa;
use App\Models\DaftarSiswa;
use App\Models\Aktivitas;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\RatingBuku;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{

    // Proses Login Siswa

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $userCheck = LoginSiswa::where('email', $request->email)->first();

        if (!$userCheck) {
            return redirect()->route('siswa.login')
                ->with('to_register', true)
                ->withErrors(['email' => __('Account not found. Please register first.')]);
        }

        if ($userCheck->password !== $request->password) {
            return redirect()->back()
                ->withErrors(['password' => __('Email or password is wrong')]);
        }

        Auth::guard('siswa')->login($userCheck);
        $request->session()->regenerate();
        $request->session()->put('siswa_id', $userCheck->id);

        return redirect()->route('siswa.dashboard')
            ->with('toast_success', __('Welcome') . ', ' . $userCheck->nama . '!');
    }

    // Proses Register Siswa Baru
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'     => 'required|unique:login_siswas,nama',
            'email'    => 'required|email|unique:login_siswas,email',
            'password' => 'required|min:8'
        ], [
            'email.unique' => __('The email has already been taken.'),
            'nama.unique'  => __('The name has already been taken')
        ]);

        if ($validator->fails()) {
            $errors   = $validator->errors();
            $namaFail = $errors->has('nama');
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

            return redirect()->back()
                ->withErrors($validator);
        }

        $siswa = DaftarSiswa::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        LoginSiswa::create([
            'id'       => $siswa->id,
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        return redirect()->route('siswa.login')
            ->with('toast_success', __('Registration Successful! Please Login'))
            ->with('reg_success', true);
    }

    // Fitur Lupa Password - Kirim Link Reset
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = LoginSiswa::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => __('Email not found')]);
        }

        $resetLink = URL::temporarySignedRoute(
            'password.reset',
            now()->addMinutes(1),
            ['email' => $user->email]
        );

        Mail::send('emails.siswa_reset', ['user' => $user, 'resetLink' => $resetLink], function ($message) use ($user) {
            $message->to($user->email)->subject('Password Reset Link');
        });

        return back()->with('toast_success', 'Link reset terkirim (1 menit)!');
    }
    // Menampilkan Form Reset
    public function showResetForm(Request $request, $email)
    {

        if (! $request->hasValidSignature()) {
            return view('emails.expired-siswa');
        }

        return view('emails.reset_form', ['email' => $email]);
    }
    // Proses Update Password Siswa
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:5',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $user = LoginSiswa::where('email', $request->email)->first();

        if ($user) {
            $user->update(['password' => $request->password]);
            DaftarSiswa::where('email', $request->email)->update(['password' => $request->password]);

            Aktivitas::create([
                'judul' => __('Student Security'),
                'pesan' => __('Student') . ' ' . $user->nama . ' ' . __('updated password'),
                'warna' => 'b'
            ]);

            return redirect()->route('siswa.login')->with('toast_success', 'Password berhasil diupdate!');
        }

        return redirect()->route('siswa.login')->withErrors(['email' => __('Failed, email not found')]);
    }

    // Proses Logout Siswa
    public function logout(Request $request)
    {
        Auth::guard('siswa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('siswa.login')->with('toast_success', __('Successfully logged out.'));
    }

    // Menampilkan Halaman Utama
    public function index()
    {
        $totalSiswa = DaftarSiswa::count();
        $totalBuku  = Buku::count();
        $aktivitas = Aktivitas::latest()->take(5)->get();

        return view('welcome-siswa', compact('totalSiswa', 'totalBuku', 'aktivitas'));
    }

    // Menampilkan Dashboard Siswa
    public function dashboard()
    {
        $user = Auth::guard('siswa')->user();

        if (!$user) {
            return redirect()->route('siswa.login')->with('error', __('Please login first'));
        }

        $totalPinjam = Peminjaman::where('siswa_id', $user->id)->count();
        $sedangDipinjam = Peminjaman::where('siswa_id', $user->id)
            ->where('status', 'dipinjam')
            ->count();
        $totalDenda = Peminjaman::where('siswa_id', $user->id)->sum('denda');

        $pinjamanAktif = Peminjaman::with('buku')
            ->where('siswa_id', $user->id)
            ->where('status', 'dipinjam')
            ->take(3)
            ->get();

        $rekomendasiBuku = Buku::withCount('peminjamans')
            ->orderBy('peminjamans_count', 'desc')
            ->take(5)
            ->get();

        return view('Siswa.dashboard', compact(
            'user',
            'totalPinjam',
            'sedangDipinjam',
            'totalDenda',
            'pinjamanAktif',
            'rekomendasiBuku'
        ));
    }
    
    // Proses Update Profil Siswa
    public function updateProfil(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();

        $validator = Validator::make($request->all(), [
            'nama' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('login_siswas', 'nama')->ignore($siswa->id),
            ],
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama.unique' => 'Nama ini sudah digunakan siswa lain!',
        ]);

        if ($validator->fails()) {
            return back()->with('toast_error', $validator->errors()->first());
        }

        $data = ['nama' => $request->nama];

        if ($request->hasFile('foto')) {
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_siswa', 'public');
        }

        LoginSiswa::where('id', $siswa->id)->update($data);
        DaftarSiswa::where('email', $siswa->email)->update($data);

        return back()->with('toast_success', 'Profil berhasil diperbarui!');
    }

    // Menampilkan Katalog Buku
    public function katalog(Request $request)
    {
        $siswaId = Auth::guard('siswa')->id();
        $search = $request->input('search');
        $kategori = $request->input('kategori');

        $bukus = Buku::when($search, function ($query) use ($search) {
            return $query->where('judul', 'like', '%' . $search . '%');
        })
            ->when($kategori, function ($query) use ($kategori) {
                return $query->where('kategori', $kategori);
            })
            ->get();

        $kategoriList = Buku::select('kategori')->distinct()->pluck('kategori');

        $adaDenda = Peminjaman::where('siswa_id', $siswaId)
            ->where('denda', '>', 0)
            ->where('status', '!=', 'lunas')
            ->exists();

        if ($request->ajax()) {
            return view('Siswa._daftar_buku', compact('bukus', 'adaDenda'))->render();
        }

        return view('Siswa.katalog', compact('bukus', 'kategoriList', 'adaDenda'));
    }

    // Menampilkan Detail Buku
    public function showDetailBuku($id)
{
    $buku     = Buku::findOrFail($id);
    $siswaId  = Auth::guard('siswa')->id();
 
    $sudahDipinjam = Peminjaman::where('siswa_id', $siswaId)
        ->where('buku_id', $id)
        ->where('status', 'dipinjam')
        ->exists();
 
    $adaDenda = Peminjaman::where('siswa_id', $siswaId)
        ->where('denda', '>', 0)
        ->where('status', '!=', 'lunas')
        ->exists();
 
    // Ambil semua komentar buku ini, terbaru di atas
    $komentar = \App\Models\KomentarBuku::where('buku_id', $id)
        ->latest()
        ->get();
 
    // Cek apakah siswa yang login sudah pernah komentar
    $sudahKomentar = \App\Models\KomentarBuku::where('buku_id', $id)
        ->where('siswa_id', $siswaId)
        ->exists();
 
    return view('Siswa.siswa_buku_detail', compact(
        'buku',
        'sudahDipinjam',
        'adaDenda',
        'komentar',
        'sudahKomentar'
    ));
}
 
    // Proses Rating Buku
    public function rateBuku(Request $request, $id)
    {
        $siswaId = Auth::guard('siswa')->id();

        if (!$siswaId) {
            return response()->json(['error' => __('Please login first')], 401);
        }

        $sudahRating = RatingBuku::where('buku_id', $id)
            ->where('siswa_id', $siswaId)
            ->exists();

        if ($sudahRating) {
            return response()->json(['error' => __('You have already rated this book!')], 403);
        }

        RatingBuku::create([
            'buku_id'  => $id,
            'siswa_id' => $siswaId,
            'rating'   => (int)$request->rating
        ]);

        $buku = Buku::findOrFail($id);

        $newRating = RatingBuku::where('buku_id', $id)->avg('rating');
        $newTotalReview = RatingBuku::where('buku_id', $id)->count();

        $buku->update([
            'rating' => round($newRating, 1),
            'total_review' => $newTotalReview
        ]);

        return response()->json([
            'new_rating' => number_format($newRating, 1),
            'new_review_display' => $newTotalReview >= 100 ? '100+' : $newTotalReview
        ]);
    }


    // Proses Peminjaman Buku
    public function pinjamBuku($id, Request $request)
    {
        $buku = Buku::findOrFail($id);
        $siswaId = Auth::guard('siswa')->id();

        // ✅ Blokir jika masih ada denda belum lunas
        $adaDenda = Peminjaman::where('siswa_id', $siswaId)
            ->where('denda', '>', 0)
            ->where('status', '!=', 'lunas')
            ->exists();

        if ($adaDenda) {
            return back()->with('toast_error', __('Lunasi denda kamu terlebih dahulu sebelum meminjam buku!'));
        }

        $sudahPinjamBukuIni = Peminjaman::where('siswa_id', $siswaId)
            ->where('buku_id', $id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($sudahPinjamBukuIni) {
            return back()->with('toast_error', __('Please return the book before borrowing again'));
        }

        if ($buku->stok <= 0) {
            return back()->with('toast_error', __('Sorry, this book is out of stock!'));
        }



        DB::transaction(function () use ($buku, $siswaId, $request) {
            $durasi = (int) $request->input('durasi', 1);

            Peminjaman::create([
                'siswa_id'       => $siswaId,
                'nama_siswa'     => Auth::guard('siswa')->user()->nama,
                'buku_id'        => $buku->id,
                'tanggal_pinjam' => now(),
                'batas_kembali'  => now()->addDays($durasi),
                'denda'          => 0,
                'status'         => 'dipinjam'
            ]);

            $buku->decrement('stok');

            Aktivitas::create([
                'siswa_id' => $siswaId,
                'judul'    => 'Buku Dipinjam',
                'pesan'    => Auth::guard('siswa')->user()->nama . ' meminjam buku ' . $buku->judul,
                'warna'    => 'b'
            ]);
        });

        return back();
    }

    // Menampilkan Halaman Pengembalian Buku
    public function pengembalian()
    {
        $siswaId = Auth::guard('siswa')->id();

        $pinjamanAktif = Peminjaman::where('siswa_id', $siswaId)
            ->where('status', 'dipinjam')
            ->with('buku')
            ->get();
        return view('Siswa.pengembalian', compact('pinjamanAktif'));
    }

    // Proses Pengembalian Buku
    public function kembalikanBuku(Request $request, $peminjamanId)
    {
        $pinjam = Peminjaman::findOrFail($peminjamanId);
        $tglKembaliReal = \Carbon\Carbon::now();
        $tglBatas = \Carbon\Carbon::parse($pinjam->batas_kembali)->startOfDay();
        $tglSekarang = \Carbon\Carbon::now()->startOfDay();

        $selisihHari = (int) $tglBatas->diffInDays($tglSekarang, false);
        $denda = ($selisihHari > 0) ? $selisihHari * 5000 : 0;

        DB::transaction(function () use ($pinjam, $denda, $tglKembaliReal, $selisihHari) {
            $pinjam->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => $tglKembaliReal,
                'denda' => $denda
            ]);

            $pinjam->buku->increment('stok');
            $judulBuku = $pinjam->buku->judul;

            if ($denda > 0) {
                \App\Models\Aktivitas::create([
                    'siswa_id' => $pinjam->siswa_id,
                    'judul'    => '💰 Tagihan Denda',
                    'pesan'    => 'Buku "' . $judulBuku . '" terlambat ' . $selisihHari . ' hari. Denda: Rp ' . number_format($denda, 0, ',', '.'),
                    'warna'    => 'y',
                    'created_at' => now()->addSecond()
                ]);
            }

            \App\Models\Aktivitas::create([
                'siswa_id' => $pinjam->siswa_id,
                'judul'    => '📚 Buku Dikembalikan',
                'pesan'    => 'Buku "' . $judulBuku . '" telah dikembalikan.',
                'warna'    => 'g',
                'created_at' => now()
            ]);
        });

        return back()->with('toast_success', __('Book successfully returned!'));
    }


    // Menampilkan Riwayat Peminjaman & Pengembalian Siswa
    public function riwayat()
    {
        $siswaId = Auth::guard('siswa')->id();

        $riwayat = Aktivitas::where('siswa_id', $siswaId)
            ->whereIn('judul', [
                'Buku Dipinjam',
                '💰 Tagihan Denda',
                '📚 Buku Dikembalikan',
                '✅ Pembayaran Lunas',
                '📌 Pinjaman Manual'
            ])
            ->latest()
            ->get();

        return view('Siswa.riwayat', compact('riwayat'));
    }

    // Menampilkan Halaman Denda Siswa
    public function denda()
    {
        $siswaId = Auth::guard('siswa')->id();
        $listDenda = Peminjaman::where('siswa_id', $siswaId)
            ->where('denda', '>', 0)
            ->with('buku')
            ->latest()
            ->get();

        $totalDenda = $listDenda->where('status', '!=', 'lunas')->sum('denda');

        return view('Siswa.denda', compact('listDenda', 'totalDenda'));
    }

    // Proses Bayar Denda
    public function bayarDenda()
    {
        $userId = Auth::guard('siswa')->id();

        $dendaBelumLunas = \App\Models\Peminjaman::where('siswa_id', $userId)
            ->where('denda', '>', 0)
            ->where('status', '!=', 'lunas')
            ->get();

        $totalBayar = $dendaBelumLunas->sum('denda');

        if ($totalBayar <= 0) {
            return redirect()->back()->with('toast_error', __('You have no outstanding fines.'));
        }

        DB::transaction(function () use ($userId, $totalBayar, $dendaBelumLunas) {
            foreach ($dendaBelumLunas as $pinjam) {
                $pinjam->update(['status' => 'lunas']);
            }

            \App\Models\Aktivitas::where('siswa_id', $userId)
                ->where(function ($q) {
                    $q->where('judul', 'like', '%Tagihan%')
                        ->orWhere('judul', 'like', '%Denda%');
                })->delete();

            \App\Models\Aktivitas::create([
                'siswa_id' => $userId,
                'judul'    => '✅ Pembayaran Lunas',
                'pesan'    => 'Rp ' . number_format($totalBayar, 0, ',', '.') . ' lunas. Terima kasih!',
                'warna'    => 'g',
            ]);
        });

        return redirect()->back()->with('toast_success', __('Fine paid off!'));
    }
    public function hapusKomentar($komentarId)
{
    $siswaId  = Auth::guard('siswa')->id();
    $komentar = \App\Models\KomentarBuku::findOrFail($komentarId);
 
    if ($komentar->siswa_id !== $siswaId) {
        return back()->with('toast_error', 'Kamu tidak bisa menghapus komentar orang lain!');
    }
 
    $komentar->delete();
 
    return back()->with('toast_success', 'Komentar berhasil dihapus!');
}
 
public function simpanKomentar(Request $request, $id)
{
    $siswaId = Auth::guard('siswa')->id();
 
    if (!$siswaId) {
        return response()->json(['error' => 'Silakan login terlebih dahulu'], 401);
    }
 
    $request->validate([
        'komentar' => 'required|string|max:500',
    ]);
 
    // Cek apakah sudah pernah komentar
    $sudah = \App\Models\KomentarBuku::where('buku_id', $id)
        ->where('siswa_id', $siswaId)
        ->exists();
 
    if ($sudah) {
        return back()->with('toast_error', 'Kamu sudah memberikan komentar untuk buku ini!');
    }
 
    \App\Models\KomentarBuku::create([
        'buku_id'     => $id,
        'siswa_id'    => $siswaId,
        'nama_siswa'  => Auth::guard('siswa')->user()->nama,
        'komentar'    => $request->komentar,
    ]);
 
    return back()->with('toast_success', 'Komentar berhasil ditambahkan!');
}
}
