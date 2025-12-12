<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="{{ route('galeri.index') }}">Admin Panel</a>

        <div>
            <a href="{{ route('logout') }}" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin mau logout?')">
                Logout
            </a>
        </div>

    </div>
</nav>

<div class="container py-4">
    @yield('content')
</div>

</body>
</html>
