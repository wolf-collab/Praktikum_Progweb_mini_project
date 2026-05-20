<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TanganPengharapan - Sistem Crowdfunding Sosial</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER -->
<header>
    <div class="header-inner">
        <a href="index.html" class="logo">
            <span class="logo-text">Tangan<span>Pengharapan</span></span>
        </a>
        <nav>
            <a href="index.html" class="active">Beranda</a>
            <a href="index.html">Kampanye</a>
            <a href="index.html">Tentang Kami</a>
            <a href="login.html" class="btn-login-nav">Masuk</a>
        </nav>
    </div>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-inner">
        <h1>Bersama Kita Bisa <span>Mengubah</span><br>Kehidupan Sesama</h1>
        <p>Platform crowdfunding sosial terpercaya untuk membantu masyarakat yang membutuhkan di seluruh Indonesia.</p>
        <a href="#kampanye" class="btn btn-orange">Lihat Kampanye Aktif ↓</a>
        <div class="hero-stats">
            <div>
                <div class="hero-stat-num">Rp 4,2 M+</div>
                <div class="hero-stat-label">Dana Terkumpul</div>
            </div>
            <div>
                <div class="hero-stat-num">128</div>
                <div class="hero-stat-label">Kampanye Aktif</div>
            </div>
            <div>
                <div class="hero-stat-num">8.400+</div>
                <div class="hero-stat-label">Donatur</div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN CONTENT -->
<div class="page-wrapper" id="kampanye">

    <!-- SEARCH & FILTER -->
    <div class="search-section">
        <div class="search-title">Cari & Filter Kampanye</div>
        <div class="search-grid">
            <div class="form-group">
                <label>Judul Kampanye</label>
                <input type="text" placeholder="Cari berdasarkan judul kampanye...">
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select>
                    <option value="">Semua Kategori</option>
                    <option>Bencana Alam</option>
                    <option>Pendidikan</option>
                    <option>Kesehatan</option>
                    <option>Lingkungan</option>
                    <option>Fasilitas Umum</option>
                </select>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <select>
                    <option value="">Semua Lokasi</option>
                    <option>Jawa Barat</option>
                    <option>Jawa Tengah</option>
                    <option>Jawa Timur</option>
                    <option>Sulawesi Selatan</option>
                    <option>Nusa Tenggara Timur</option>
                </select>
            </div>
        </div>
        <div class="search-range">
            <div class="form-group">
                <label>Target Dana Minimum (Rp)</label>
                <input type="number" placeholder="0">
            </div>
            <div class="form-group">
                <label>Target Dana Maksimum (Rp)</label>
                <input type="number" placeholder="100.000.000">
            </div>
            <div class="form-group">
                <button class="btn btn-primary" style="width:100%"> Cari Kampanye</button>
            </div>
        </div>
    </div>

    <!-- CAMPAIGN LIST -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h2 class="section-title">Kampanye Aktif</h2>
            <p class="section-subtitle">Menampilkan 6 kampanye dari total 128 kampanye aktif</p>
        </div>
        <select style="padding:8px 14px; border-radius:8px; border:1.5px solid #e2e8e4; font-family:inherit; font-size:13px; background:#fff;">
            <option>Terbaru</option>
            <option>Dana Terbesar</option>
            <option>Hampir Selesai</option>
        </select>
    </div>

    <div class="campaign-grid">

        <!-- Card 1 -->
        <div class="card campaign-card">
            <img class="card-img" src="https://images.unsplash.com/photo-1606761568499-6d2451b23c66?w=400&h=220&fit=crop" alt="Banjir Cianjur">
            <div class="card-body">
                <span class="badge badge-bencana">Bencana Alam</span>
                <h3 class="card-title">Bantuan Korban Banjir Bandang Cianjur 2026</h3>
                <p class="card-organizer">Yayasan Peduli Nusantara</p>
                <div class="progress-wrap">
                    <div class="progress-bar" style="width: 73%"></div>
                </div>
                <div class="card-stats">
                    <div>
                        <div class="stat-amount">Rp 219.000.000</div>
                        <div>dari Rp 300.000.000</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="stat-deadline">12 hari lagi</div>
                        <div>73% tercapai</div>
                    </div>
                </div>
                <a href="detail.html" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:14px;">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="card campaign-card">
            <img class="card-img" src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=400&h=220&fit=crop" alt="Beasiswa">
            <div class="card-body">
                <span class="badge badge-pendidikan">Pendidikan</span>
                <h3 class="card-title">Beasiswa 100 Anak Pintar Daerah 3T</h3>
                <p class="card-organizer">Komunitas Generasi Bangsa</p>
                <div class="progress-wrap">
                    <div class="progress-bar" style="width: 58%"></div>
                </div>
                <div class="card-stats">
                    <div>
                        <div class="stat-amount">Rp 87.000.000</div>
                        <div>dari Rp 150.000.000</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="stat-deadline">28 hari lagi</div>
                        <div>58% tercapai</div>
                    </div>
                </div>
                <a href="detail.html" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:14px;">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="card campaign-card">
            <img class="card-img" src="https://images.unsplash.com/photo-1542601906897-f4a8d0f3ff09?w=400&h=220&fit=crop" alt="Taman Kota">
            <div class="card-body">
                <span class="badge badge-lingkungan">Lingkungan</span>
                <h3 class="card-title">1.000 Pohon untuk Kota Yogyakarta</h3>
                <p class="card-organizer">Relawan Hijau Indonesia</p>
                <div class="progress-wrap">
                    <div class="progress-bar" style="width: 90%"></div>
                </div>
                <div class="card-stats">
                    <div>
                        <div class="stat-amount">Rp 45.000.000</div>
                        <div>dari Rp 50.000.000</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="stat-deadline">5 hari lagi</div>
                        <div>90% tercapai</div>
                    </div>
                </div>
                <a href="detail.html" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:14px;">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="card campaign-card">
            <img class="card-img" src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=400&h=220&fit=crop" alt="Kesehatan">
            <div class="card-body">
                <span class="badge badge-kesehatan">Kesehatan</span>
                <h3 class="card-title">Puskesmas Keliling untuk Desa Terpencil NTT</h3>
                <p class="card-organizer">Dokter Berbagi Foundation</p>
                <div class="progress-wrap">
                    <div class="progress-bar" style="width: 42%"></div>
                </div>
                <div class="card-stats">
                    <div>
                        <div class="stat-amount">Rp 210.000.000</div>
                        <div>dari Rp 500.000.000</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="stat-deadline">45 hari lagi</div>
                        <div>42% tercapai</div>
                    </div>
                </div>
                <a href="detail.html" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:14px;">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="card campaign-card">
            <img class="card-img" src="https://images.unsplash.com/photo-1594484208280-efa00f96fc21?w=400&h=220&fit=crop" alt="Masjid">
            <div class="card-body">
                <span class="badge badge-umum">Fasilitas Umum</span>
                <h3 class="card-title">Renovasi Masjid Al-Ikhlas Desa Sukamaju</h3>
                <p class="card-organizer">Takmir Masjid Al-Ikhlas</p>
                <div class="progress-wrap">
                    <div class="progress-bar" style="width: 65%"></div>
                </div>
                <div class="card-stats">
                    <div>
                        <div class="stat-amount">Rp 65.000.000</div>
                        <div>dari Rp 100.000.000</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="stat-deadline">20 hari lagi</div>
                        <div>65% tercapai</div>
                    </div>
                </div>
                <a href="detail.html" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:14px;">Lihat Detail</a>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="card campaign-card">
            <img class="card-img" src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=400&h=220&fit=crop" alt="Pangan">
            <div class="card-body">
                <span class="badge badge-bencana">Bencana Alam</span>
                <h3 class="card-title">Bantuan Pangan Darurat Gempa Sulawesi Tengah</h3>
                <p class="card-organizer">BNPB Volunteer Network</p>
                <div class="progress-wrap">
                    <div class="progress-bar" style="width: 81%"></div>
                </div>
                <div class="card-stats">
                    <div>
                        <div class="stat-amount">Rp 405.000.000</div>
                        <div>dari Rp 500.000.000</div>
                    </div>
                    <div style="text-align:right;">
                        <div class="stat-deadline">8 hari lagi</div>
                        <div>81% tercapai</div>
                    </div>
                </div>
                <a href="detail.html" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:14px;">Lihat Detail</a>
            </div>
        </div>

    </div>

    <div style="text-align:center; margin-top:36px;">
        <a href="index.html" class="btn btn-outline">Lihat Semua Kampanye →</a>
    </div>

</div>

<!-- FOOTER -->
<footer>
    <div class="footer-inner">
        <div class="footer-grid">
            <div class="footer-brand">
                <span class="logo-text">Tangan<span>Pengharapan</span></span>
                <p>Website pengumpulan dana sosial terpercaya yang menghubungkan donatur dengan penggalang dana di seluruh Indonesia.</p>
            </div>
            <div class="footer-col">
                <h4>Navigasi</h4>
                <a href="index.html">Beranda</a>
                <a href="index.html">Kampanye Aktif</a>
                <a href="login.html">Masuk</a>
                <a href="#">Daftarkan Kampanye</a>
            </div>
            <div class="footer-col">
                <h4>Bantuan</h4>
                <a href="#">Cara Donasi</a>
                <a href="#">Cara Membuat Kampanye</a>
                <a href="#">Syarat & Ketentuan</a>
                <a href="#">Kebijakan Privasi</a>
            </div>
        </div>
        <div class="footer-bottom">
            © 2026 TanganPengharapan | Kelompok 9 Kevin Surya (71241150), Jeremy Fidelio (71241071), Gilbert Danelle Lo (71241072)
        </div>
    </div>
</footer>

</body>
</html>
