
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title','Dashboard') · Admin Ruang Belanja</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .admin-wrap {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-side {
            width: 250px;
            min-height: 100vh;
            background: #243b55;
            color: white;
            padding: 25px 20px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            color: white;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
            margin-bottom: 35px;
        }

        .eyebrow {
            font-size: 12px;
            text-transform: uppercase;
            color: #aabbd0;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .admin-side > a:not(.brand) {
            display: block;
            padding: 13px 15px;
            margin-bottom: 7px;
            color: #e5edf5;
            text-decoration: none;
            border-radius: 7px;
            transition: 0.2s;
        }

        .admin-side > a:hover,
        .admin-side > a[aria-current="page"] {
            background: #385879;
            color: white;
        }

        .admin-side form {
            margin-top: auto;
            padding-top: 20px;
        }

        .btn-light {
            width: 100%;
            padding: 12px;
            background: white;
            color: #243b55;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-light:hover {
            background: #e5edf5;
        }

        /* Main content */
        .admin-main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .admin-context {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-bottom: 20px;
            margin-bottom: 25px;
            border-bottom: 1px solid #ddd;
            color: #64748b;
            font-size: 14px;
        }

        /* Content */
        .admin-main h1 {
            font-size: 27px;
            margin-bottom: 20px;
            color: #243b55;
        }

        .admin-main h2 {
            margin-bottom: 15px;
        }

        .admin-main input,
        .admin-main select,
        .admin-main textarea {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            max-width: 100%;
        }

        .admin-main button,
        .admin-main .btn {
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .admin-main button:hover,
        .admin-main .btn:hover {
            background: #1d4ed8;
        }

        .admin-main table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        .admin-main th,
        .admin-main td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .admin-main th {
            background: #f1f5f9;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-wrap {
                flex-direction: column;
            }

            .admin-side {
                width: 100%;
                min-height: auto;
            }

            .admin-side form {
                margin-top: 10px;
            }

            .admin-main {
                padding: 18px;
            }

            .admin-context {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrap">

    <aside class="admin-side">

        <a class="brand" href="{{ route('admin.dashboard') }}">
            ruangbelanja.
        </a>

        <div class="eyebrow">Ruang Pengelola</div>

        @foreach([
            ['admin.dashboard','Ringkasan'],
            ['admin.categories.index','Kategori'],
            ['admin.products.index','Produk'],
            ['admin.stock.index','Stok & Barang Masuk'],
            ['admin.shipping.index','Ekspedisi'],
            ['admin.orders.index','Transaksi']
        ] as [$route,$label])

            @if(Route::has($route))
                <a href="{{ route($route) }}"
                    @if(request()->routeIs($route==='admin.dashboard'?$route:str_replace('.index','.*',$route)))
                        aria-current="page"
                    @endif>
                    {{ $label }}
                </a>
            @endif

        @endforeach

        <a href="{{ route('shop.index') }}">↗ Lihat Toko</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-light">Keluar</button>
        </form>

    </aside>

    <main class="admin-main">

        <div class="admin-context">
            <span>Administrasi / @yield('title','Dashboard')</span>
            <span>{{ auth()->user()->name }} · Admin</span>
        </div>

        @include('layouts.flash')

        @yield('content')

    </main>

</div>

<script src="{{ asset('js/store.js') }}" defer></script>

</body>
</html>
