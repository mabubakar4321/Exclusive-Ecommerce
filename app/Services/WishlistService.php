<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class WishlistService
{
    protected string $key = 'wishlist_items';

    public function ids(): array
    {
        return array_values(array_unique(array_map('intval', (array) Session::get($this->key, []))));
    }

    public function has(int $productId): bool
    {
        return in_array($productId, $this->ids(), true);
    }

    public function add(int $productId): void
    {
        $ids = $this->ids();
        if (! in_array($productId, $ids, true)) {
            $ids[] = $productId;
            Session::put($this->key, $ids);
        }
    }

    public function remove(int $productId): void
    {
        $ids = array_values(array_filter($this->ids(), fn($id) => $id !== $productId));
        Session::put($this->key, $ids);
    }

    /** @return bool true if the item is now in the wishlist */
    public function toggle(int $productId): bool
    {
        if ($this->has($productId)) {
            $this->remove($productId);
            return false;
        }
        $this->add($productId);
        return true;
    }

    public function clear(): void
    {
        Session::forget($this->key);
    }

    public function count(): int
    {
        return count($this->ids());
    }

    /** @return Collection<int,Product> */
    public function items(): Collection
    {
        $ids = $this->ids();
        if (empty($ids)) return collect();
        return Product::with('category')->whereIn('id', $ids)->get();
    }
}