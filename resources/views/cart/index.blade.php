
@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">

    <h1 class="mb-4">Keranjang Belanja</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if ($items->isEmpty())

        <div class="card p-4 text-center">
            <h5>Keranjang masih kosong.</h5>
            <p>Silakan pilih produk terlebih dahulu.</p>

            <a href="{{ route('shop.index') }}" class="btn btn-primary">
                Belanja Sekarang
            </a>
        </div>

    @else

        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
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
                                <td>
                                    <strong>{{ $item['product']->name }}</strong>
                                </td>

                                <td>
                                    Rp{{ number_format($item['product']->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item['product']->stock }}
                                </td>

                                <td>
                                    <form
                                        action="{{ route('cart.update', $item['product']->id) }}"
                                        method="POST"
                                        class="d-flex flex-wrap gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            max="{{ $item['product']->stock }}"
                                            class="form-control"
                                            style="width: 85px;"
                                            required
                                        >

                                        <button type="submit" class="btn btn-warning btn-sm">
                                            Update
                                        </button>
                                    </form>
                                </td>

                                <td>
                                    Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}
                                </td>

                                <td>
                                    <form
                                        action="{{ route('cart.destroy', $item['product']->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card p-4 mt-4">
            <h4>Ringkasan Belanja</h4>

            <div class="d-flex justify-content-between mt-3">
                <span>Total Belanja</span>
                <strong>
                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                </strong>
            </div>

            <hr>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('shop.index') }}"
                   class="btn btn-outline-primary">
                    Lanjut Belanja
                </a>

                <a href="{{ route('checkout.index') }}"
                   class="btn btn-success">
                    Checkout
                </a>
            </div>
        </div>

    @endif

</div>
@endsection
