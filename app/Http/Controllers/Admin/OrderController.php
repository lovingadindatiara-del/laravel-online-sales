<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('code', 'like', '%' . $request->q . '%');
            })
            ->latest('ordered_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'shippingService']);

        return view('admin.orders.show', compact('order'));
    }

    public function validateOrder(Order $order)
    {
        DB::transaction(function () use ($order) {
            $order = Order::lockForUpdate()->findOrFail($order->id);

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pesanan pending yang dapat divalidasi.',
                ]);
            }

            $order->update([
                'status' => 'confirmed',
                'validated_by' => auth()->id(),
                'validated_at' => now(),
            ]);
        });

        return back()->with('success', 'Pesanan berhasil divalidasi.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:processed,shipped,completed'],
        ]);

        $allowed = [
            'confirmed' => 'processed',
            'processed' => 'shipped',
            'shipped' => 'completed',
        ];

        if (($allowed[$order->status] ?? null) !== $validated['status']) {
            return back()->withErrors([
                'status' => 'Perubahan status tidak sesuai urutan.',
            ]);
        }

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function cancel(Order $order)
    {
        DB::transaction(function () use ($order) {
            $order = Order::with('items')
                ->lockForUpdate()
                ->findOrFail($order->id);

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pesanan pending yang dapat dibatalkan.',
                ]);
            }

            foreach ($order->items as $item) {
                $product = Product::lockForUpdate()
                    ->find($item->product_id);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'product' => 'Produk pesanan tidak ditemukan.',
                    ]);
                }

                $product->increment('stock', $item->quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'IN',
                    'quantity' => $item->quantity,
                    'unit_cost' => $item->price,
                    'reference' => 'CANCEL-' . $order->code,
                    'note' => 'Pengembalian stok karena pesanan dibatalkan',
                    'movement_at' => now(),
                ]);
            }

            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }
}