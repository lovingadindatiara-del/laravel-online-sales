
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Stok</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p>
        <a href="{{ route('admin.stock.create') }}">
            + Catat Barang Masuk
        </a>
    </p>

    <hr>

    <h3>Riwayat Pergerakan Stok</h3>

    <form method="GET" action="{{ route('admin.stock.index') }}">
        <label>Filter Produk:</label>
        <select name="product_id">
            <option value="">Semua Produk</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}"
                    @selected(request('product_id') == $product->id)>
                    {{ $product->name }}
                </option>
            @endforeach
        </select>

        <label>Filter Tipe:</label>
        <select name="type">
            <option value="">Semua Tipe</option>
            <option value="IN" @selected(request('type') == 'IN')>
                Barang Masuk
            </option>
            <option value="OUT" @selected(request('type') == 'OUT')>
                Barang Keluar
            </option>
        </select>

        <button type="submit">Filter</button>
        <a href="{{ route('admin.stock.index') }}">Reset</a>
    </form>

    <br>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Biaya Satuan</th>
                <th>Referensi</th>
                <th>Tanggal</th>
                <th>Petugas</th>
                <th>Catatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($movements as $movement)
                <tr>
                    <td>{{ $movements->firstItem() + $loop->index }}</td>
                    <td>{{ $movement->product->name ?? '-' }}</td>
                    <td>{{ $movement->type }}</td>
                    <td>{{ $movement->quantity }}</td>
                    <td>{{ $movement->unit_cost ?? '-' }}</td>
                    <td>{{ $movement->reference ?? '-' }}</td>
                    <td>{{ $movement->movement_at }}</td>
                    <td>{{ $movement->user->name ?? '-' }}</td>
                    <td>{{ $movement->note ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" align="center">
                        Belum ada riwayat pergerakan stok.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    {{ $movements->links() }}
</div>
@endsection
