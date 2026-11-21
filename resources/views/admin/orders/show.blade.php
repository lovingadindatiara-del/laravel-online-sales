
@extends('layouts.app')

@section('title', 'Detail Pesanan Admin')

@section('content')
<div class="container">

    <h1>Detail Pesanan</h1>

    {{-- Informasi Pesanan --}}
    <div class="card">
        <h2>Informasi Pesanan</h2>

        <p>
            <strong>Kode Pesanan:</strong>
            {{ $order->code }}
        </p>

        <p>
            <strong>Tanggal:</strong>
            {{ $order->created_at->format('d-m-Y H:i') }}
        </p>

        <p>
            <strong>Status:</strong>
            <span class="badge">
                {{ strtoupper($order->status) }}
            </span>
        </p>

        {{-- Validasi Pesanan --}}
        @if ($order->status === 'pending')
            <form action="{{ route('admin.orders.validate', $order) }}" method="POST">
                @csrf

                <button type="submit">
                    Validasi Pesanan
                </button>
            </form>
        @endif

        {{-- Ubah Status Pesanan --}}
        @php
            $nextStatus = [
                'confirmed' => 'processed',
                'processed' => 'shipped',
                'shipped' => 'completed',
            ];
        @endphp

        @if (isset($nextStatus[$order->status]))
            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf
                @method('PATCH')

                <label for="status">Ubah Status Pesanan:</label>

                <select name="status" id="status" required>
                    <option value="{{ $nextStatus[$order->status] }}">
                        {{ strtoupper($nextStatus[$order->status]) }}
                    </option>
                </select>

                <button type="submit">Simpan Status</button>
            </form>
        @endif

        {{-- Pembatalan Pesanan --}}
        @if (in_array($order->status, ['pending', 'confirmed']))
            <form
                action="{{ route('admin.orders.cancel', $order) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
            >
                @csrf
                @method('PATCH')

                <button type="submit">
                    Batalkan Pesanan
                </button>
            </form>
        @endif

    </div>

    {{-- Informasi Pengiriman --}}
    <div class="card">
        <h2>Informasi Pengiriman</h2>

        <p><strong>Nama Penerima:</strong> {{ $order->recipient_name }}</p>
        <p><strong>Nomor Telepon:</strong> {{ $order->phone }}</p>
        <p><strong>Alamat:</strong> {{ $order->address }}</p>
        <p><strong>Ekspedisi:</strong> {{ $order->shipping_courier }} - {{ $order->shipping_service }}</p>
        <p><strong>Estimasi:</strong> {{ $order->shipping_eta ?: '-' }}</p>
    </div>

    {{-- Produk Pesanan --}}
    <div class="card">
        <h2>Produk Pesanan</h2>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Rincian Pembayaran --}}
    <div class="card">
        <h2>Rincian Pembayaran</h2>

        <p>Subtotal: Rp{{ number_format($order->subtotal, 0, ',', '.') }}</p>
        <p>Ongkos Kirim: Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</p>

        <hr>

        <h3>Total: Rp{{ number_format($order->grand_total, 0, ',', '.') }}</h3>
    </div>

    {{-- Tombol Kembali --}}
    <div class="actions">
        <a href="{{ route('admin.orders.index') }}">
            Kembali ke Daftar Pesanan
        </a>
    </div>

</div>
@endsection
