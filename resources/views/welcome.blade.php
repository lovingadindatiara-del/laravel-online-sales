
@extends('layouts.app')

@section('title', 'Katalog Produk - Ruang Belanja')

@section('content')

<div class="container">

    <h1>Katalog Produk</h1>

    @if (isset($products) && $products->count() > 0)

        <div class="products">

            @foreach ($products as $product)

                <div class="product">

                    @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                        >
                    @endif

                    <h3>{{ $product->name }}</h3>

                    <p class="price">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p>Stok: {{ $product->stock }}</p>

                </div>

            @endforeach

        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>

    @else

        <p>Belum ada produk yang tersedia.</p>

    @endif

</div>

@endsection
