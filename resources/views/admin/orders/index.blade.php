@extends('layouts.admin')

@section('title', 'Transaksi')

@section('content')
<h1>Daftar Pesanan</h1>

@if(session('success'))
    <div style="padding:12px;background:#dcfce7;color:#166534;margin-bottom:15px;border-radius:6px">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="color:red;margin-bottom:15px">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="GET" action="{{ route('admin.orders.index') }}">
    <input
        type="text"
        name="q"
        placeholder="Cari kode pesanan"
        value="{{ request('q') }}"
    >

    <select name="status">
        <option value="">Semua Status</option>
        @foreach(['pending', 'confirmed', 'processed', 'shipped', 'completed', 'cancelled'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>

    <button type="submit">Filter</button>
    <a href="{{ route('admin.orders.index') }}">Reset</a>
</form>

<table>
    <thead>
        <tr>
            <th>Kode Pesanan</th>
            <th>Customer</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->code }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>{{ $order->ordered_at }}</td>
                <td>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}">
                        Detail
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Belum ada pesanan.</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $orders->links() }}

@endsection