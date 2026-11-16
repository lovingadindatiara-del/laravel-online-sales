
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ruang Belanja')</title>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body>

    <header>
        <nav>
            <a href="{{ route('shop.index') }}">Ruang Belanja</a>

            @auth
                <span>Halo, {{ auth()->user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </nav>
    </header>

    <main>
        @include('layouts.flash')
        @yield('content')
    </main>

</body>
</html>

