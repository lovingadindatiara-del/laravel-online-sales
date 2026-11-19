<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

        $items = collect();
        $subtotal = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);

            if (!$product) {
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

        return view('cart.index', compact('items', 'subtotal'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->session()->get('cart', []);

        $quantity = (int) ($cart[$product->id] ?? 0)
            + (int) $data['quantity'];

        if ($quantity > $product->stock) {
            return back()->withErrors([
                'quantity' => 'Jumlah melebihi stok yang tersedia.',
            ]);
        }

        $cart[$product->id] = $quantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return back()->withErrors([
                'quantity' => 'Produk tidak ditemukan di keranjang.',
            ]);
        }

        $quantity = (int) $data['quantity'];

        if ($quantity > $product->stock) {
            return back()->withErrors([
                'quantity' => "Stok {$product->name} hanya {$product->stock}.",
            ]);
        }

        $cart[$product->id] = $quantity;

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', "Quantity berhasil diperbarui menjadi {$quantity}.");
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        unset($cart[$product->id]);

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
