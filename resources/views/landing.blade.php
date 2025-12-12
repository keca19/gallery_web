<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Sekolah</title>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Montserrat', sans-serif; background: #ffffff; }

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: #31326F;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            position: fixed;
            top: 0;
            z-index: 1000;
        }
        .navbar a { color: white; text-decoration: none; margin-left: 25px; font-weight: 500; }
        .navbar a:hover { opacity: 0.8; }

        /* HERO */
        .hero {
            width: 100%;
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .hero-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            filter: blur(4px);
            z-index: 1;
        }
        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.64);
            z-index: 2;
        }
        .hero-text {
            position: relative;
            color: white;
            text-align: center;
            z-index: 3;
        }
        .hero-text h1 { font-size: 48px; font-weight: 800; margin-bottom: 10px; }
        .hero-text h3 { font-size: 22px; font-weight: 500; }

        /* SECTION WRAPPER */
        .section {
            padding: 60px 50px;
            max-width: 1200px;
            margin: auto;
        }
        .section-title {
            font-size: 30px;
            font-weight: 800;
            color: #31326F;
            text-align: center;
            margin-bottom: 30px;
        }

        /* PROFIL */
        .profil-section {
            background: white;
            margin-top: -60px;
            padding: 60px 50px;
            border-radius: 30px 30px 0 0;
        }
        .profil-section p, .profil-section ul {
            font-size: 16px;
            line-height: 1.7;
            color: #333;
        }

        /* JURUSAN */
        .jurusan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
            gap: 25px;
        }
        .jurusan-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            border: 2px solid #e8e8e8;
            transition: .3s;
        }
        .jurusan-card:hover {
            transform: translateY(-5px);
            border-color: #31326F;
        }
        .jurusan-card h3 { font-size: 22px; color: #31326F; margin-bottom: 10px; }
        .jurusan-card p { font-size: 14px; color: #555; }

        /* ESKUL */
        .eskul-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(230px,1fr));
            gap: 25px;
        }
        .eskul-card {
            background: #f9f9ff;
            border-radius: 15px;
            padding: 25px;
            border: 1px solid #dcdcff;
            transition: 0.3s ease;
        }
        .eskul-card:hover {
            background: #31326F;
            color: white;
            transform: translateY(-5px);
        }
        .eskul-card h4 { margin: 0 0 10px; font-size: 18px; font-weight: 700; }

        /* FOOTER */
        .footer {
            background: #31326F;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">GALERI SEKOLAH</div>
        <div>
            <a href="/">Beranda</a>
            <a href="/galeri">Galeri</a>
            
        </div>
    </div>

    <!-- HERO -->
    <section class="hero">
        <img src="/img/sekolah.jpg" class="hero-img">
        <div class="hero-text">
            <h1>SMK Negeri 4 Bogor</h1>
            <h3>Selamat Datang Di Web Galeri Sekolah Kami</h3>
        </div>
    </section>

    <!-- PROFIL SEKOLAH -->
    <section class="profil-section section">

        <div style="margin-top: 48px;" class="section-title">Tentang Sekolah</div>

        <p>
            SMK Negeri 4 Bogor merupakan sekolah kejuruan yang berkomitmen mencetak lulusan unggul,
            kreatif, serta siap bersaing di dunia kerja. Dengan fasilitas modern dan lingkungan belajar
            yang nyaman, sekolah ini terus berkembang menjadi lembaga pendidikan yang bermutu.
        </p>

        <br><br>

        <div class="section-title">Visi</div>
        <p>
            Menjadi sekolah kejuruan unggul yang menghasilkan lulusan kompeten, berkarakter, dan mampu bersaing secara global.
        </p>

        <br><br>

        <div class="section-title">Misi</div>
        <ul>
            <li>Menyelenggarakan pendidikan kejuruan berbasis teknologi dan kebutuhan industri.</li>
            <li>Membentuk peserta didik yang berkarakter, disiplin, dan bertanggung jawab.</li>
            <li>Menjalin kerja sama dengan berbagai dunia usaha dan industri.</li>
            <li>Mengembangkan potensi peserta didik melalui kegiatan ekstrakurikuler.</li>
        </ul>
    </section>

    <!-- JURUSAN -->
    <section class="section">
        <div class="section-title">Daftar Jurusan</div>

        <div class="jurusan-grid">

            <div class="jurusan-card">
                <h3>TJKT</h3>
                <p>Teknik Jaringan Komputer & Telekomunikasi. Mempelajari jaringan, server, fiber optik, dan perangkat IT.</p>
            </div>

            <div class="jurusan-card">
                <h3>PPLG</h3>
                <p>Pengembangan Perangkat Lunak & Gim. Fokus pada coding, UI/UX, aplikasi web, mobile, dan game.</p>
            </div>

            <div class="jurusan-card">
                <h3>TKRO</h3>
                <p>Teknik Kendaraan Ringan Otomotif. Mempelajari perawatan, perbaikan, dan teknologi kendaraan.</p>
            </div>

            <div class="jurusan-card">
                <h3>TPFL</h3>
                <p>Teknik Pengelasan. Fokus pada teknik las modern dan manufaktur logam.</p>
            </div>

        </div>
    </section>

    <!-- ESKUL -->
    <section class="section">
        <div class="section-title">Ekstrakurikuler</div>

        <div class="eskul-grid">

            <div class="eskul-card"><h4>PMR</h4><p>Palang Merah Remaja, pelatihan pertolongan pertama & kemanusiaan.</p></div>

            <div class="eskul-card"><h4>Pramuka</h4><p>Membentuk karakter disiplin, mandiri, dan kepemimpinan.</p></div>

            <div class="eskul-card"><h4>Rohis</h4><p>Kegiatan keagamaan untuk meningkatkan akhlak & spiritual.</p></div>

            <div class="eskul-card"><h4>Seni Tari & Suara</h4><p>Mengembangkan bakat seni tari, vokal, musik, dan kreatifitas.</p></div>

            <div class="eskul-card"><h4>Silat</h4><p>Beladiri tradisional untuk ketangkasan & kedisiplinan.</p></div>

            <div class="eskul-card"><h4>Paskibra</h4><p>Pendidikan baris-berbaris & pembentukan karakter tangguh.</p></div>

            <div class="eskul-card"><h4>Basket</h4><p>Olahraga, teamwork, fisik, dan kompetisi antar sekolah.</p></div>

            <div class="eskul-card"><h4>Futsal</h4><p>Fokus olahraga bola cepat & teknik permainan modern.</p></div>

        </div>
    </section>

  
  <!-- FOOTER -->
<footer class="footer">

    <div class="footer-container">

        <!-- KIRI -->
        <div class="footer-left">
            <h2>SMKN 4 BOGOR</h2>

            <p>Jl. Raya Tajur No. 2, Kel. Pakuan,</p>
            <p>Kec. Bogor Selatan, Kota Bogor, Jawa Barat 16134</p>
            <p class="mt-2">Telp: (0251) 8242411</p>
        </div>

        <!-- KANAN -->
        <div class="footer-right">
            <h2>Hubungi Kami</h2>

            <div class="footer-icon-row">
                <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24">
                    <path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 
                    5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 
                    2c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 
                    0-3-1.35-3-3V7c0-1.65 1.35-3 3-3h10zm-5 3a5 5 0 
                    100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-.75a1.25 
                    1.25 0 11-2.5 0 1.25 1.25 0 012.5 0z"/>
                </svg>
                <span>@smkn4bogor_official</span>
            </div>

            <div class="footer-icon-row">
                <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24">
                    <path d="M21.8 8a3 3 0 00-2.12-2.12C17.88 5.5 
                    12 5.5 12 5.5s-5.88 0-7.68.38A3 3 0 002.2 8 31.4 31.4 
                    0 002 12a31.4 31.4 0 00.2 4 3 3 0 002.12 2.12C6.12 
                    18.5 12 18.5 12 18.5s5.88 0 7.68-.38A3 3 0 0021.8 16 
                    31.4 31.4 0 0022 12a31.4 31.4 0 00-.2-4zM10 
                    15V9l5 3-5 3z"/>
                </svg>
                <span>SMKN 4 Bogor Channel</span>
            </div>

            <div class="footer-icon-row">
                <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24">
                    <path d="M20 4H4a2 2 0 00-2 2v12a2 2 0 
                    002 2h16a2 2 0 002-2V6a2 2 0 00-2-2zm0 
                    2v.01L12 13 4 6.01V6h16zM4 18V8.236l7.445 
                    5.85a1 1 0 001.11 0L20 8.236V18H4z"/>
                </svg>
                <span>smkn4bogor@gmail.com</span>
            </div>
        </div>

    </div>

    <div class="footer-copy">
        ©2025 SMKN 4 BOGOR – Galeri Sekolah
    </div>

</footer>

<style>
.footer {
    background: #31326F;
    color: white;
    padding: 35px 30px 15px;
    margin-top: 40px;
    font-size: 15px;
}

.footer-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.footer-left, 
.footer-right {
    width: 45%;
    text-align: left !important;
}

.footer-left h2,
.footer-right h2 {
    font-size: 20px;
    margin-bottom: 10px;
    font-weight: 700;
}

.footer-icon-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}

.footer-icon-row svg {
    width: 20px;
    height: 20px;
}

.footer-copy {
    text-align: center;
    margin-top: 25px;
    padding-top: 10px;
    border-top: 1px solid rgba(255,255,255,0.25);
    font-size: 14px;
}
</style>

</body>
</html>
