<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $key = 'cart_items';

    public function rawItems(): array
    {
        return (array) Session::get($this->key, []);
    }

    public function add(int $productId, int $qty = 1, array $options = []): void
    {
        $items = $this->rawItems();
        $lineKey = $this->lineKey($productId, $options);

        if (isset($items[$lineKey])) {
            $items[$lineKey]['qty'] += max(1, $qty);
        } else {
            $items[$lineKey] = [
                'product_id' => $productId,
                'qty'        => max(1, $qty),
                'options'    => $options,
            ];
        }

        $this->clampToStock($items);
        Session::put($this->key, $items);
    }

    public function update(string $lineKey, int $qty): void
    {
        $items = $this->rawItems();
        if (! isset($items[$lineKey])) return;

        if ($qty <= 0) {
            unset($items[$lineKey]);
        } else {
            $items[$lineKey]['qty'] = $qty;
            $this->clampToStock($items);
        }

        Session::put($this->key, $items);
    }

    public function remove(string $lineKey): void
    {
        $items = $this->rawItems();
        unset($items[$lineKey]);
        Session::put($this->key, $items);
    }

    public function clear(): void
    {
        Session::forget($this->key);
    }

    public function count(): int
    {
        return array_sum(array_column($this->rawItems(), 'qty'));
    }

    public function subtotal(): float
    {
        $subtotal = 0;
        foreach ($this->detailedItems() as $row) {
            $subtotal += (float) $row['product']->base_price * $row['qty'];
        }
        return $subtotal;
    }

    /**
     * @return Collection<int,array{product: Product, qty:int, options:array, line_key:string, subtotal:float}>
     */
    public function detailedItems(): Collection
    {
        $items = $this->rawItems();
        if (empty($items)) return collect();

        $productIds = array_values(array_unique(array_column($items, 'product_id')));
        $products   = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');

        $out = [];
        foreach ($items as $lineKey => $row) {
            $product = $products->get($row['product_id']);
            if (! $product) continue;
            $out[] = [
                'product'  => $product,
                'qty'      => (int) $row['qty'],
                'options'  => (array) ($row['options'] ?? []),
                'line_key' => $lineKey,
                'subtotal' => (float) $product->base_price * (int) $row['qty'],
            ];
        }

        return collect($out);
    }

    protected function lineKey(int $productId, array $options): string
    {
        ksort($options);
        return $productId . ':' . md5(json_encode($options));
    }

    protected function clampToStock(array &$items): void
    {
        $productIds = array_values(array_unique(array_column($items, 'product_id')));
        $stocks     = Product::whereIn('id', $productIds)->pluck('available_quantity', 'id');
        foreach ($items as $k => &$row) {
            $max = (int) ($stocks[$row['product_id']] ?? 0);
            if ($max <= 0) {
                unset($items[$k]);
                continue;
            }
            if ($row['qty'] > $max) $row['qty'] = $max;
            if ($row['qty'] < 1)    $row['qty'] = 1;
        }
    }
}