<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Panier stocké en session sous la forme [product_id => quantité].
 * On ne garde jamais le prix en session : il est relu en base à chaque affichage.
 */
class Cart
{
    private const SESSION_KEY = 'cart';

    public const MAX_QUANTITY = 20;

    public function add(Product $product, int $quantity = 1): void
    {
        $items = $this->raw();
        $current = $items[$product->id] ?? 0;
        $items[$product->id] = min($current + $quantity, self::MAX_QUANTITY);

        session()->put(self::SESSION_KEY, $items);
    }

    public function update(Product $product, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($product);

            return;
        }

        $items = $this->raw();
        $items[$product->id] = min($quantity, self::MAX_QUANTITY);

        session()->put(self::SESSION_KEY, $items);
    }

    public function remove(Product $product): void
    {
        $items = $this->raw();
        unset($items[$product->id]);

        session()->put(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Lignes du panier avec le produit chargé depuis la base.
     * Les produits supprimés ou devenus indisponibles sont ignorés.
     *
     * @return Collection<int, array{product: Product, quantity: int, subtotal: int}>
     */
    public function lines(): Collection
    {
        $items = $this->raw();

        if (empty($items)) {
            return collect();
        }

        return Product::available()
            ->whereIn('id', array_keys($items))
            ->get()
            ->map(fn (Product $product) => [
                'product' => $product,
                'quantity' => $items[$product->id],
                'subtotal' => $product->price * $items[$product->id],
            ]);
    }

    public function total(): int
    {
        return $this->lines()->sum('subtotal');
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    private function raw(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }
}
