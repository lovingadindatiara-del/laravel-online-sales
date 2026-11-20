
@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container">
    <h1>Riwayat Pesanan</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($orders as $order)
        <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $order->code }}</h5>

                <p>Status: {{ $order->status }}</p>

                <p>
                    Total:
                    Rp{{ number_format($order->grand_total, 0, ',', '.') }}
                </p>

                <a href="{{ route('orders.show', $order) }}"
                   class="btn btn-primary">
                    Detail Pesanan
                </a>
            </div>
        </div>
    @empty
        <p>Belum ada pesanan.</p>
    @endforelse
</div>
@endsection
