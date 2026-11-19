
@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<div class="container">

    <h1>Keranjang Belanja</h1>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($items->isEmpty())

        <div class="card">
            <p>Keranjang masih kosong.</p>
            <a href="{{ route('shop.index') }}">
                Belanja sekarang
            </a>
        </div>

    @else

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Stok Tersedia</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            {{-- Nama produk --}}
                            <td>
                                {{ $item['product']->name }}
                            </td>

                            {{-- Harga produk --}}
                            <td>
                                Rp{{ number_format($item['product']->price, 0, ',', '.') }}
                            </td>

                            {{-- Stok tersedia --}}
                            <td>
                                {{ $item['product']->stock }}
                            </td>

                            {{-- Form update quantity --}}
                            <td>
                                <form
                                    method="POST"
                                    action="{{ route('cart.update', ['product' => $item['product']->id]) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="number"
                                        name="quantity"
                                        min="1"
                                        max="{{ $item['product']->stock }}"
                                        value="{{ $item['quantity'] }}"
                                        required
                                        style="width: 75px;"
                                    >

                                    <button type="submit">
                                        Update
                                    </button>
                                </form>
                            </td>

                            {{-- Subtotal produk --}}
                            <td>
                                Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}
                            </td>

                            {{-- Tombol hapus --}}
                            <td>
                                <form
                                    method="POST"
                                    action="{{ route('cart.destroy', ['product' => $item['product']->id]) }}"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Total belanja --}}
        <div class="card" style="margin-top: 18px;">
            <h3>
                Subtotal:
                Rp{{ number_format($subtotal, 0, ',', '.') }}
            </h3>

            @if (Route::has('checkout.index'))
                <a class="btn" href="{{ route('checkout.index') }}">
                    Lanjut Checkout
                </a>
            @endif
        </div>

    @endif

</div>
@endsection
