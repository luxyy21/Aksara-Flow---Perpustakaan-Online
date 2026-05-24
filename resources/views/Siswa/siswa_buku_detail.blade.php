<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $buku->judul }} - AksaraFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Fredoka+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/siswa/siswa-buku-detial.css') }}">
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
    <div class="deco-star" style="bottom:25%;left:4%;animation-duration:6s;animation-delay:0.5s;font-size:18px;">🌟</div>

    <div class="toast" id="toast">
        <span id="toast-icon">⭐</span>
        <span id="toast-msg">Rating berhasil disimpan!</span>
    </div>

    <div class="page">

        <a href="{{ route('siswa.katalog') }}" class="back-btn">
            Kembali ke Katalog
        </a>

        <div class="detail-card">

            <div class="book-visual">
                @php $url = ($buku->tipe_sampul == 'url') ? $buku->sampul : asset('storage/' . $buku->sampul); @endphp
                <div class="book-cover-wrap">
                    <img src="{{ $url }}" alt="{{ $buku->judul }}">
                </div>

                <div class="status-badge {{ $buku->stok > 0 ? 'tersedia' : 'habis' }}">
                    {{ $buku->stok > 0 ? 'Tersedia untuk Dipinjam' : 'Stok Habis' }}
                </div>
            </div>

            <div class="book-info">
                <div class="book-author">{{ $buku->penulis }}</div>
                <h1 class="book-title" id="book-title">{{ $buku->judul }}</h1>

                <div class="rating-row">
                    <div class="stars" id="star-container">
                        @for ($i = 1; $i <= 5; $i++)
                            <span
                            class="star {{ $i <= floor($buku->rating) ? '' : 'empty' }}"
                            data-val="{{ $i }}"
                            onclick="submitRating({{ $i }})">★</span>
                            @endfor
                    </div>
                    <span class="rating-num" id="rating-text">{{ number_format($buku->rating, 1) }}</span>
                    <span class="rating-reviews" id="review-text">
                        ({{ $buku->total_review >= 100 ? '100+' : $buku->total_review }} Review)
                    </span>
                </div>

                <div class="meta-grid">
                    <div class="meta-item">
                        <span class="meta-label">Kategori</span>
                        <span class="meta-value">{{ $buku->kategori ?? 'Umum' }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Tahun Terbit</span>
                        <span class="meta-value">{{ $buku->tahun_terbit ?? '-' }}</span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Halaman</span>
                        <span class="meta-value" data-val="{{ $buku->halaman ?? 0 }}" data-sfx=" Hal">
                            {{ $buku->halaman ?? '0' }} Hal
                        </span>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Sisa Stok</span>
                        <span class="meta-value" id="stok-value" data-val="{{ $buku->stok }}" data-sfx=" Buku">
                            {{ $buku->stok }} Buku
                        </span>
                    </div>
                </div>

                <div class="synopsis">
                    <div class="synopsis-title">Sinopsis Buku</div>
                    <p>{{ $buku->deskripsi }}</p>
                </div>

                <form action="{{ route('siswa.buku.pinjam', $buku->id) }}" method="POST">
                    @csrf
                    <div class="duration-section">
                        <div class="duration-title">Pilih Durasi Peminjaman</div>
                        <div class="duration-grid">
                            <label class="duration-label">
                                <input type="radio" name="durasi" value="1" checked required>
                                <div class="duration-box">
                                    <span class="dur-opt">Opsi 1</span>
                                    <span class="dur-val">1 Hari</span>
                                </div>
                            </label>
                            <label class="duration-label">
                                <input type="radio" name="durasi" value="3">
                                <div class="duration-box">
                                    <span class="dur-opt">Opsi 2</span>
                                    <span class="dur-val">3 Hari</span>
                                </div>
                            </label>
                            <label class="duration-label">
                                <input type="radio" name="durasi" value="6">
                                <div class="duration-box">
                                    <span class="dur-opt">Opsi 3</span>
                                    <span class="dur-val">6 Hari</span>
                                </div>
                            </label>
                            <label class="duration-label">
                                <input type="radio" name="durasi" value="7">
                                <div class="duration-box">
                                    <span class="dur-opt">Opsi 4</span>
                                    <span class="dur-val">1 Minggu</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    @if($adaDenda)
                    <a href="{{ route('siswa.denda') }}" class="btn-pinjam btn-denda">
                        Lunasi Denda Dulu!
                    </a>
                    @elseif($sudahDipinjam)
                    <div class="btn-pinjam disabled">
                        Sedang Dipinjam!
                    </div>
                    @elseif($buku->stok > 0)
                    <button type="submit" class="btn-pinjam" id="btn-pinjam">
                        Pinjam Buku Sekarang!
                    </button>
                    @else
                    <div class="btn-pinjam disabled">
                        Buku Tidak Tersedia!
                    </div>
                    @endif
                </form>

                <div class="komentar-section">
                    <div class="komentar-header">
                        <span class="komentar-title">Komentar Pembaca</span>
                        <span class="komentar-count">{{ $komentar->count() }} Komentar</span>
                    </div>

                    @auth('siswa')
                    @if(!$sudahKomentar)
                    <form action="{{ route('siswa.buku.komentar', $buku->id) }}" method="POST" class="komentar-form">
                        @csrf
                        <textarea
                            name="komentar"
                            class="komentar-input"
                            placeholder="Tulis komentarmu tentang buku ini..."
                            maxlength="500"
                            required></textarea>
                        <div class="komentar-form-footer">
                            <span class="komentar-hint">Maksimal 500 karakter. Kamu hanya bisa komentar sekali.</span>
                            <button type="submit" class="btn-komentar">Kirim Komentar</button>
                        </div>
                    </form>
                    @else
                    <div class="komentar-sudah">
                        Kamu sudah memberikan komentar untuk buku ini, Terima kasih atas masukannya!
                    </div>
                    @endif
                    @else
                    <div class="komentar-sudah">
                        <a href="{{ route('siswa.login') }}" style="color:var(--purple);font-weight:800;">Login</a> untuk menulis komentar.
                    </div>
                    @endauth

                    <div class="komentar-list" id="komentar-list">
                        @forelse($komentar as $item)
                        <div class="komentar-item">
                            <div class="komentar-avatar">
                                {{ strtoupper(substr($item->nama_siswa, 0, 1)) }}
                            </div>
                            <div class="komentar-body">
                                <div class="komentar-meta">
                                    <span class="komentar-nama">{{ $item->nama_siswa }}</span>
                                    <span class="komentar-waktu">{{ $item->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="komentar-teks">{{ $item->komentar }}</p>
                            </div>
                            @auth('siswa')
                            @if(Auth::guard('siswa')->id() === $item->siswa_id)
                            <form action="{{ route('siswa.komentar.hapus', $item->id) }}" method="POST" class="komentar-hapus-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus-komentar" title="Hapus komentar">✕</button>
                            </form>
                            @endif
                            @endauth
                        </div>
                        @empty
                        <div class="komentar-kosong">
                            Belum ada komentar untuk buku ini, Jadilah yang pertama memberikan komentar!
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>
        (function() {
            const el = document.getElementById('book-title');
            const fullText = el.textContent.trim();
            el.textContent = '';
            el.classList.remove('typed');

            let i = 0;
            const speed = 60;

            function type() {
                if (i < fullText.length) {
                    el.textContent += fullText.charAt(i);
                    i++;
                    setTimeout(type, speed);
                } else {
                    el.classList.add('typed');
                }
            }
            type();
        })();

        function submitRating(val) {
            val = parseInt(val);
            $.ajax({
                url: "{{ route('siswa.buku.rate', $buku->id) }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    rating: val
                },
                success: function(res) {
                    if (document.getElementById('rating-text')) {
                        document.getElementById('rating-text').textContent = res.new_rating;
                    }
                    if (document.getElementById('review-text')) {
                        document.getElementById('review-text').textContent = '(' + res.new_review_display + ' Review)';
                    }
                    const starContainer = document.getElementById('star-container');
                    if (starContainer) {
                        starContainer.innerHTML = '';
                        for (let i = 1; i <= 5; i++) {
                            const s = document.createElement('span');
                            s.className = 'star' + (i > res.selected_rating ? ' empty' : '');
                            s.textContent = '★';
                            (function(starVal) {
                                s.onclick = function() {
                                    submitRating(starVal);
                                };
                            })(i);
                            starContainer.appendChild(s);
                        }
                    }
                    showToast('⭐', 'Rating kamu diperbarui!');
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.error || 'Terjadi kesalahan';
                    showToast('', msg, true);
                }
            });
        }

        let toastTimer;

        function showToast(icon, msg, isError = false) {
            const t = document.getElementById('toast');
            const tIcon = document.getElementById('toast-icon');
            const tMsg = document.getElementById('toast-msg');
            tIcon.textContent = icon;
            tMsg.textContent = msg;
            if (isError) {
                t.classList.add('error');
            } else {
                t.classList.remove('error');
            }
            t.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => t.classList.remove('show'), 3500);
        }

        const btnPinjam = document.getElementById('btn-pinjam');
        if (btnPinjam) {
            btnPinjam.addEventListener('click', function(e) {
                const el = document.createElement('span');
                el.classList.add('ripple-el');
                const rect = this.getBoundingClientRect();
                el.style.top = (e.clientY - rect.top) + 'px';
                el.style.left = (e.clientX - rect.left) + 'px';
                this.appendChild(el);
                el.addEventListener('animationend', () => el.remove());
            });
        }

        function animateCount(el, target, suffix = '', duration = 900) {
            const num = parseInt(target);
            if (isNaN(num)) {
                el.textContent = target + suffix;
                return;
            }
            let start = null;

            function step(ts) {
                if (!start) start = ts;
                const p = Math.min((ts - start) / duration, 1);
                const ease = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.floor(ease * num) + suffix;
                if (p < 1) requestAnimationFrame(step);
                else el.textContent = num + suffix;
            }
            requestAnimationFrame(step);
        }

        const obs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    animateCount(e.target, e.target.dataset.val, e.target.dataset.sfx || '');
                    obs.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.5
        });

        document.querySelectorAll('.meta-value[data-val]').forEach(el => obs.observe(el));

        @if(session('toast_success'))
        showToast('', "{{ session('toast_success') }}");
        @endif

        @if(session('toast_error'))
        showToast('', "{{ session('toast_error') }}", true);
        @endif
    </script>

</body>

</html>