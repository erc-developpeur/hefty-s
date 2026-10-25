<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    // Laravel injecte automatiquement une instance de Cart
    public function __construct(private Cart $cart) {}

    public function index(): View
    {
        return view('cart.index', [
            'lines' => $this->cart->lines(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        if (! $product->is_available) {
            return back()->with('error', "{$product->name} n'est pas disponible pour le moment.");
        }

        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.Cart::MAX_QUANTITY],
        ]);

        $this->cart->add($product, $data['quantity'] ?? 1);

        return back()->with('success', "{$product->name} ajouté au panier.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:'.Cart::MAX_QUANTITY],
        ]);

        $this->cart->update($product, $data['quantity']);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return redirect()->route('cart.index')->with('success', "{$product->name} retiré du panier.");
    }
}
