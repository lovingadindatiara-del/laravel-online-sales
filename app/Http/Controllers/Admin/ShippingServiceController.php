<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShippingServiceController extends Controller
{
    // Menampilkan daftar layanan ekspedisi
    public function index(): View
    {
        $services = ShippingService::orderBy('courier')
            ->orderBy('service')
            ->get();

        return view('admin.shipping.index', compact('services'));
    }

    // Menambahkan layanan ekspedisi
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'courier' => ['required', 'max:80'],
            'service' => ['required', 'max:80'],
            'eta' => ['nullable', 'max:80'],
            'cost' => ['required', 'numeric', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        ShippingService::create($data);

        return redirect()
            ->route('admin.shipping.index')
            ->with('success', 'Layanan ekspedisi berhasil ditambahkan.');
    }

    // Mengubah layanan ekspedisi
    public function update(
        Request $request,
        ShippingService $shippingService
    ): RedirectResponse {
        $data = $request->validate([
            'courier' => ['required', 'max:80'],
            'service' => ['required', 'max:80'],
            'eta' => ['nullable', 'max:80'],
            'cost' => ['required', 'numeric', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $shippingService->update($data);

        return redirect()
            ->route('admin.shipping.index')
            ->with('success', 'Layanan ekspedisi berhasil diperbarui.');
    }

    // Menonaktifkan layanan ekspedisi
    public function destroy(
        ShippingService $shippingService
    ): RedirectResponse {
        $shippingService->update([
            'is_active' => false
        ]);

        return redirect()
            ->route('admin.shipping.index')
            ->with('success', 'Layanan ekspedisi berhasil dinonaktifkan.');
    }
}
