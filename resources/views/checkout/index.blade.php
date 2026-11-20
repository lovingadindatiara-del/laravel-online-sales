
@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container">
    <h1>Checkout</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="recipient_name">Nama Penerima</label>
            <input
                type="text"
                name="recipient_name"
                id="recipient_name"
                class="form-control"
                value="{{ old('recipient_name') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label for="phone">Nomor Telepon</label>
            <input
                type="text"
                name="phone"
                id="phone"
                class="form-control"
                value="{{ old('phone') }}"
                required
            >
        </div>

        <div class="mb-3">
            <label for="address">Alamat Pengiriman</label>
            <textarea
                name="address"
                id="address"
                class="form-control"
                rows="4"
                required
            >{{ old('address') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="shipping_service_id">Pilih Ekspedisi</label>
            <select
                name="shipping_service_id"
                id="shipping_service_id"
                class="form-control"
                required
            >
                <option value="">-- Pilih Ekspedisi --</option>

                @foreach ($shippingServices as $service)
                    <option
                        value="{{ $service->id }}"
                        @selected(old('shipping_service_id') == $service->id)
                    >
                        {{ $service->courier }} -
                        {{ $service->service }}
                        (Rp{{ number_format($service->cost, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </div>

        <h3>Ringkasan Pesanan</h3>

        @foreach ($items as $item)
            <p>
                {{ $item['product']->name }}
                x {{ $item['quantity'] }}
                = Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}
            </p>
        @endforeach

        <hr>

        <h4>
            Subtotal:
            Rp{{ number_format($subtotal, 0, ',', '.') }}
        </h4>

        <button
            type="submit"
            class="btn btn-primary"
            @disabled($shippingServices->isEmpty())
        >
            Buat Pesanan
        </button>

        <a href="{{ route('cart.index') }}" class="btn btn-secondary">
            Kembali ke Keranjang
        </a>
    </form>
</div>
@endsection
