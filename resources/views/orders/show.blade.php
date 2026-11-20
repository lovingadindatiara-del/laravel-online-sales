
@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container">
    <h1>Detail Pesanan</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <h4>{{ $order->code }}</h4>

            <p>Status: {{ $order->status }}</p>
            <p>Nama penerima: {{ $order->recipient_name }}</p>
            <p>Nomor telepon: {{ $order->phone }}</p>
            <p>Alamat: {{ $order->address }}</p>

            <p>
                Ekspedisi:
                {{ $order->shipping_courier }}
                - {{ $order->shipping_service }}
            </p>
        </div>
    </div>

    <h3>Produk Pesanan</h3>

    @foreach ($order->items as $item)
        <div class="card mb-2">
            <div class="card-body">
                <strong>{{ $item->product_name }}</strong>

                <p>
                    Harga:
                    Rp{{ number_format($item->price, 0, ',', '.') }}
                </p>

                <p>Jumlah: {{ $item->quantity }}</p>

                <p>
                    Subtotal:
                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                </p>
            </div>
        </div>
    @endforeach

    <hr>

    <p>
        Subtotal:
        Rp{{ number_format($order->subtotal, 0, ',', '.') }}
    </p>

    <p>
        Ongkir:
        Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}
    </p>

    <h4>
        Total:
        Rp{{ number_format($order->grand_total, 0, ',', '.') }}
    </h4>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">
        Kembali ke Riwayat Pesanan
    </a>
</div>
@endsection
