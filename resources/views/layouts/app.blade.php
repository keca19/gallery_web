<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Galeri Sekolah' }}</title>

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- TAILWIND (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f7f7f7;
        }

        .navbar {
            background: #31326F;
            padding: 15px 25px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .navbar a:hover {
            opacity: .7;
        }
    </style>

    @yield('style')
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <a style="text-transform: uppercase;" href="/">Galeri Sekolah</a>

        <div class="flex gap-5">
            <a href="/">Beranda</a>
            <a href="/galeri">Galeri</a>

            @auth
                <a href="/dashboard">Dashboard</a>
                <a href="/logout">Logout</a>
            @else
                <!-- Login sengaja disembunyikan sesuai permintaan -->
            @endauth
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="min-h-screen">
        @yield('content')
    </div>


   <!-- FOOTER -->
<footer class="bg-[#31326F] text-white mt-10 px-6 py-10">

    <div class="ma<footer class="footer>

    <div class="footer-container">

        <!-- KIRI -->
        <div class="footer-left">
            <h2>SMKN 4 BOGOR</h2>

            <p>
                Jl. Raya Tajur No. 2, Kel. Pakuan,<br>
                Kec. Bogor Selatan, Kota Bogor, Jawa Barat 16134
            </p>

            <p>Telp: (0251) 8242411</p>
        </div>

        <!-- KANAN -->
        <div class="footer-right">
            <h2>Hubungi Kami</h2>

            <!-- IG -->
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

            <!-- YT -->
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

            <!-- Email -->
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


     <style>
    /* FOOTER */
.footer {
    background: #31326F;
    color: white;
    padding: 25px 30px 15px;
    margin-top: 40px;
    font-size: 14px;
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
    min-width: 260px;
}

.footer-left h2,
.footer-right h2 {
    font-size: 18px;
    margin-bottom: 8px;
    font-weight: 700;
}

.footer-left p,
.footer-right p,
.footer-right span {
    font-size: 14px;
    line-height: 1.5;
}

.footer-icon-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
}

.footer-icon-row svg {
    width: 18px;
    height: 18px;
}

.footer-copy {
    text-align: center;
    margin-top: 18px;
    padding-top: 10px;
    border-top: 1px solid rgba(255,255,255,0.25);
    font-size: 13px;
}
</style>




    
</footer>
</body>
</html>
