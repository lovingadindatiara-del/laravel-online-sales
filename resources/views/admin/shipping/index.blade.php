
@extends('layouts.app')

@section('content')
<div class="container">

    <h1 class="mb-4">Manajemen Ekspedisi</h1>

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form tambah ekspedisi --}}
    <div class="card mb-4">
        <div class="card-header">
            Tambah Layanan Ekspedisi
        </div>

        <div class="card-body">
            <form action="{{ route('admin.shipping.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Kurir</label>
                    <input
                        type="text"
                        name="courier"
                        class="form-control"
                        placeholder="Contoh: JNE"
                        value="{{ old('courier') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Layanan</label>
                    <input
                        type="text"
                        name="service"
                        class="form-control"
                        placeholder="Contoh: REG"
                        value="{{ old('service') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Estimasi Pengiriman</label>
                    <input
                        type="text"
                        name="eta"
                        class="form-control"
                        placeholder="Contoh: 2-3 hari"
                        value="{{ old('eta') }}"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Biaya Pengiriman (Rp)</label>
                    <input
                        type="number"
                        name="cost"
                        class="form-control"
                        min="0"
                        step="1"
                        placeholder="Contoh: 15000"
                        value="{{ old('cost') }}"
                        required
                    >
                </div>

                <div class="form-check mb-3">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        id="is_active"
                        checked
                    >
                    <label class="form-check-label" for="is_active">
                        Aktif
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Ekspedisi
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar ekspedisi --}}
    <div class="card">
        <div class="card-header">
            Daftar Layanan Ekspedisi
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kurir</th>
                            <th>Layanan</th>
                            <th>Estimasi</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $service->courier }}</td>
                                <td>{{ $service->service }}</td>
                                <td>{{ $service->eta ?? '-' }}</td>
                                <td>Rp{{ number_format($service->cost, 0, ',', '.') }}</td>

                                <td>
                                    @if ($service->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($service->is_active)
                                        <form
                                            action="{{ route('admin.shipping.destroy', $service) }}"
                                            method="POST"
                                            onsubmit="return confirm('Nonaktifkan layanan ekspedisi ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">Tidak ada aksi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada layanan ekspedisi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
