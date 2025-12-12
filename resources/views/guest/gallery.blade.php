<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Sekolah</title>

    <!-- Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: #31326F; /* biru tua */
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
        }

        .navbar a:hover {
            opacity: 0.8;
        }

        .hero {
            width: 100%;
            height: 90vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* gambar hero */
        .hero-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            filter: blur(4px);
            left: 0;
            z-index: 1;
        }

        /* overlay gelap */
        .hero::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.64);
            z-index: 2;
        }

        .hero-text {
            position: relative;
            color: white;
            text-align: center;
            z-index: 3;
        }

        .hero-text h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .hero-text h3 {
            font-size: 22px;
            font-weight: 500;
            letter-spacing: 1px;
        }

        /* SECTION PROFIL */
        .profil-section {
            padding: 60px 50px;
            background: #ffffff;
            margin-top: -60px;
            border-radius: 30px 30px 0 0;
            position: relative;
        }

        .profil-title {
            font-size: 28px;
            font-weight: 700;
            color: #003c94;
            margin-bottom: 20px;
        }

        .profil-section p, 
        .profil-section ul {
            font-size: 16px;
            line-height: 1.7;
            color: #333;
            max-width: 900px;
        }

        .profil-section ul {
            padding-left: 20px;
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
            <a href="/login">Login</a>
        </div>
    </div>

    <!-- HERO -->
    <section class="hero">

        <!-- GAMBAR HERO -->
        <img src="/img/sekolah.jpg" alt="Background Sekolah" class="hero-img">

        <div class="hero-text">
            <h1>SMK Negeri 4 Bogor</h1>
            <h3>Selamat Datang Di Web Galeri Sekolah Kami</h3>
        </div>

    </section>

    <!-- PROFIL SEKOLAH -->
    <section class="profil-section">

        <div class="profil-title">Tentang Sekolah</div>

        <p>
            SMK Negeri 4 Bogor merupakan salah satu sekolah kejuruan yang berkomitmen 
            mencetak lulusan unggul, kreatif, serta siap bersaing di dunia kerja. Dengan 
            fasilitas modern dan lingkungan belajar yang kondusif, sekolah ini terus 
            berkembang menjadi lembaga pendidikan yang bermutu.
        </p>

        <br>

        <div class="profil-title" style="font-size:24px;">Visi</div>
        <p>
            Menjadi sekolah kejuruan unggul yang menghasilkan lulusan kompeten, berkarakter, 
            dan mampu bersaing secara global.
        </p>

        <br>

        <div class="profil-title" style="font-size:24px;">Misi</div>
        <ul>
            <li>Menyelenggarakan pendidikan kejuruan berbasis teknologi dan kebutuhan industri.</li>
            <li>Membentuk peserta didik yang berkarakter, disiplin, dan bertanggung jawab.</li>
            <li>Menjalin kerja sama dengan berbagai dunia usaha dan industri.</li>
            <li>Mengembangkan potensi peserta didik melalui kegiatan ekstrakurikuler dan pembelajaran kreatif.</li>
        </ul>

    </section>

</body>
</html>