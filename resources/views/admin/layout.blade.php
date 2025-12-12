<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Paneli')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> <!-- CSS fayllarını əlavə edin -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}"> <!-- Admin panel üçün xüsusi CSS fayllarını əlavə edin -->
</head>
<body>
<header>
    <!-- Admin panelin başlığı və naviqasiya -->
    <nav>
        <!-- Naviqasiya menyusu -->
        <ul>
            <li><a href="">Ana Səhifə</a></li>
            <li><a href="">Elanlar</a></li>
            <li><a href="">Kateqoriyalar</a></li>

        </ul>
    </nav>
</header>

<main>
    @yield('content')
</main>

<footer>
    <p>&copy; 2024 Admin Paneli</p>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

