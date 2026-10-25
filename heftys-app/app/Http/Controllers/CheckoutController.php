<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function create(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('menu.index')->with('error', 'Votre panier est vide.');
        }

        return view('checkout.create', [
            'lines' => $this->cart->lines(),
            'total' => $this->cart->total(),
            'slots' => config('heftys.pickup_slots'),
            'deliveryFee' => config('heftys.delivery_fee'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $lines = $this->cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('menu.index')->with('error', 'Votre panier est vide.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'mode' => ['required', Rule::in(['emporter', 'livraison'])],
            'address' => ['required_if:mode,livraison', 'nullable', 'string', 'max:255'],
            'pickup_time' => ['required', Rule::in(config('heftys.pickup_slots'))],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'address.required_if' => 'L\'adresse est obligatoire pour une livraison.',
        ]);

        // Le total est recalculé ici, à partir des prix en base
        $total = $lines->sum('subtotal');
        if ($data['mode'] === 'livraison') {
            $total += config('heftys.delivery_fee');
        }

        // Transaction : soit tout est enregistré, soit rien
        $order = DB::transaction(function () use ($data, $lines, $total, $request) {
            $order = Order::create([
                ...$data,
                'user_id' => $request->user()?->id,
                'reference' => Order::generateReference(),
                'total' => $total,
                'status' => OrderStatus::Pending,
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'unit_price' => $line['product']->price,
                    'quantity' => $line['quantity'],
                ]);
            }

            // 1 € dépensé = 1 point fidélité
            $request->user()?->increment('loyalty_points', intdiv($total, 100));

            return $order;
        });

        $this->cart->clear();

        // Permet à un visiteur non connecté de revoir sa confirmation
        session()->put('last_order', $order->reference);

        return redirect()->route('checkout.show', $order);
    }

    public function show(Request $request, Order $order): View
    {
        $isOwner = $request->user() && $order->user_id === $request->user()->id;
        $isSameSession = session('last_order') === $order->reference;

        abort_unless($isOwner || $isSameSession || $request->user()?->is_admin, 403);

        return view('checkout.show', [
            'order' => $order->load('items'),
        ]);
    }
}
