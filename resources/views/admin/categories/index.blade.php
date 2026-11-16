
@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')

<h1>Kategori</h1>

<div class="card">
    <h2>Tambah Kategori</h2>

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        <label>
            Nama Kategori
            <input
                class="input"
                type="text"
                name="name"
                placeholder="Masukkan nama kategori"
                required
            >
        </label>

        <button class="btn" type="submit">Tambah</button>
    </form>
</div>

<div class="card">
    <h2>Daftar Kategori</h2>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jumlah Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>
                            <form class="row" method="POST"
                                action="{{ route('admin.categories.update', $category) }}">
                                @csrf
                                @method('PUT')

                                <input
                                    class="input"
                                    type="text"
                                    name="name"
                                    value="{{ $category->name }}"
                                    required
                                    style="max-width:240px"
                                >

                                <button class="btn" type="submit">
                                    Simpan
                                </button>
                            </form>
                        </td>

                        <td>{{ $category->products_count }}</td>

                        <td>
                            <form method="POST"
                                action="{{ route('admin.categories.destroy', $category) }}">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger" type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
