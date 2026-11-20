
@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">

    <h1 class="mb-4">Checkout</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Ringkasan produk --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Ringkasan Pesanan</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item['product']->name }}</td>
                                <td>
                                    Rp{{ number_format($item['product']->price, 0, ',', '.') }}
                                </td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>
                                    Rp{{ number_format($item['lineTotal'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end">
                <h5>
                    Subtotal:
                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                </h5>
            </div>
        </div>
    </div>

    {{-- Form checkout --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Informasi Pengiriman</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="recipient_name" class="form-label">
                        Nama Penerima
                    </label>

                    <input
                        type="text"
                        name="recipient_name"
                        id="recipient_name"
                        class="form-control"
                        value="{{ old('recipient_name', auth()->user()->name) }}"
                        maxlength="120"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        maxlength="30"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">
                        Alamat Lengkap
                    </label>

                    <textarea
                        name="address"
                        id="address"
                        rows="4"
                        maxlength="2000"
                        class="form-control"
                        required
                    >{{ old('address') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="shipping_service_id" class="form-label">
                        Pilih Ekspedisi
                    </label>

                    <select
                        name="shipping_service_id"
                        id="shipping_service_id"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Ekspedisi --</option>

                        @foreach ($shippingServices as $service)
                            <option
                                value="{{ $service->id }}"
                                data-cost="{{ $service->cost }}"
                                @selected(old('shipping_service_id') == $service->id)
                            >
                                {{ $service->courier }}
                                - {{ $service->service }}
                                (Rp{{ number_format($service->cost, 0, ',', '.') }})
                                @if ($service->eta)
                                    - {{ $service->eta }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @if ($shippingServices->isEmpty())
                        <small class="text-danger">
                            Belum ada layanan ekspedisi aktif.
                            Silakan hubungi admin.
                        </small>
                    @endif
                </div>

                {{-- Ringkasan pembayaran --}}
                <div class="card bg-light mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal Produk</span>
                            <strong>
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkos Kirim</span>
                            <strong id="shipping-cost">Rp0</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <h5>Total Pembayaran</h5>
                            <h5 id="grand-total">
                                Rp{{ number_format($subtotal, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('cart.index') }}"
                       class="btn btn-outline-secondary">
                        Kembali ke Keranjang
                    </a>

                    <button
                        type="submit"
                        class="btn btn-success"
                        @disabled($shippingServices->isEmpty())
                    >
                        Buat Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const shippingSelect = document.getElementById('shipping_service_id');
    const shippingCostElement = document.getElementById('shipping-cost');
    const grandTotalElement = document.getElementById('grand-total');

    const subtotal = {{ (float) $subtotal }};

    function formatRupiah(value) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
    }

    function updateTotal() {
        const selectedOption = shippingSelect.options[shippingSelect.selectedIndex];
        const shippingCost = Number(selectedOption?.dataset.cost || 0);

        shippingCostElement.textContent = formatRupiah(shippingCost);
        grandTotalElement.textContent = formatRupiah(subtotal + shippingCost);
    }

    shippingSelect.addEventListener('change', updateTotal);
    updateTotal();
});
</script>
@endsection
