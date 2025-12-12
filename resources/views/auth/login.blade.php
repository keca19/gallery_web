<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Galeri Sekolah</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f2f2f7;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            width: 100%;
            background: #31326F;
            padding: 15px 20px; /* FIX SUPAYA TIDAK KE KANAN */
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .navbar .logo {
            font-size: 20px;
        }

        .navbar .menu {
            display: flex;
            gap: 18px; /* LEBIH RAPIH */
        }

        .navbar .menu a {
            color: white;
            text-decoration: none;
        }

        .navbar .menu a:hover {
            opacity: 0.8;
        }

        /* ================= LOGIN FORM ================= */
        .login-container {
            margin-top: 140px;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            background: white;
            width: 450px;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0px 5px 18px rgba(0,0,0,0.12);
            text-align: center;
        }

        .login-box h2 {
            color: #31326F;
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .login-box p {
            font-size: 15px;
            color: #555;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px;
            margin-top: 18px;
            border: 1px solid #ccc;
            border-radius: 10px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background: #31326F;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        button:hover {
            opacity: 0.9;
        }

        .error-message {
            margin-top: 20px;
            padding: 10px;
            background: #ffbaba;
            color: #b40000;
            border-radius: 8px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">GALERI SEKOLAH</div>

        <div class="menu">
            <a href="/">Beranda</a>
            <a href="/galeri">Galeri</a>
            <a href="/login">Login</a>
        </div>
    </div>

    <!-- LOGIN FORM -->
    <div class="login-container">
        <div class="login-box">

            <h2>Login Admin</h2>
            <p>Masukkan email dan password untuk mengelola galeri.</p>

            @if(session('error'))
                <div class="error-message">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf

                <input type="text" name="email" placeholder="Email Admin" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Masuk</button>
            </form>

        </div>
    </div>

</body>
</html>
