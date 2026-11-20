<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingService;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $items = collect();
        $subtotal = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);

            if (!$product || !$product->is_active) {
                continue;
            }

            $quantity = (int) $quantity;
            $lineTotal = (float) $product->price * $quantity;

            $items->push([
                'product' => $product,
                'quantity' => $quantity,
                'lineTotal' => $lineTotal,
            ]);

            $subtotal += $lineTotal;
        }

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Produk dalam keranjang tidak tersedia.']);
        }

        $shippingServices = ShippingService::where('is_active', true)
            ->orderBy('courier')
            ->orderBy('service')
            ->get();

        return view('checkout.index', compact(
            'items',
            'subtotal',
            'shippingServices'
        ));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        try {
            $order = DB::transaction(function () use ($request, $cart) {
                $shipping = ShippingService::where('is_active', true)
                    ->lockForUpdate()
                    ->findOrFail($request->shipping_service_id);

                $products = [];
                $subtotal = 0;

                foreach ($cart as $productId => $quantity) {
                    $product = Product::whereKey($productId)
                        ->lockForUpdate()
                        ->first();

                    if (!$product || !$product->is_active) {
                        throw new RuntimeException(
                            'Salah satu produk tidak tersedia.'
                        );
                    }

                    $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

                    if (!$quantity || $quantity < 1) {
                        throw new RuntimeException(
                            'Jumlah produk tidak valid.'
                        );
                    }

                    if ($product->stock < $quantity) {
                        throw new RuntimeException(
                            "Stok {$product->name} tidak mencukupi."
                        );
                    }

                    $lineTotal = (float) $product->price * $quantity;
                    $subtotal += $lineTotal;

                    $products[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'subtotal' => $lineTotal,
                    ];
                }

                if (empty($products)) {
                    throw new RuntimeException(
                        'Tidak ada produk yang dapat diproses.'
                    );
                }

                $shippingCost = (float) $shipping->cost;

                $order = Order::create([
                    'code' => 'ORD-' . now()->format('YmdHis')
                        . '-' . Str::upper(Str::random(5)),
                    'user_id' => $request->user()->id,
                    'shipping_service_id' => $shipping->id,
                    'recipient_name' => $request->recipient_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'shipping_courier' => $shipping->courier,
                    'shipping_service' => $shipping->service,
                    'shipping_eta' => $shipping->eta,
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'grand_total' => $subtotal + $shippingCost,
                    'status' => 'pending',
                ]);

                foreach ($products as $item) {
                    $product = $item['product'];
                    $quantity = $item['quantity'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $quantity,
                        'subtotal' => $item['subtotal'],
                    ]);

                    $product->decrement('stock', $quantity);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $request->user()->id,
                        'type' => 'OUT',
                        'quantity' => $quantity,
                        'unit_cost' => $product->price,
                        'reference' => $order->code,
                        'note' => 'Penjualan melalui checkout',
                        'movement_at' => now(),
                    ]);
                }

                return $order;
            });

            session()->forget('cart');

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat.');

        } catch (RuntimeException $e) {
            return redirect()->route('checkout.index')
                ->withErrors(['checkout' => $e->getMessage()])
                ->withInput();
        }
    }

    public function orders(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load('items', 'shippingService');

        return view('orders.show', compact('order'));
    }
}
