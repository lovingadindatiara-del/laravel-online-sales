
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Ruang Belanja')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <header class="site-header">
        <nav class="nav container">
            <a href="{{ route('shop.index') }}" class="brand">
                <span class="brand-mark">R</span>
                Ruang Belanja
            </a>

            @auth
                <span class="account">
                    Halo, {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}" class="btn">Daftar</a>
            @endauth
        </nav>
    </header>

    <main class="container">
        @include('layouts.flash')
        @yield('content')
    </main>

</body>
</html>
