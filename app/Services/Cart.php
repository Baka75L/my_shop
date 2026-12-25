<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Collection;

class Cart
{
    private const SESSION_KEY = 'cart';

    public function getRaw(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    public function add(Item $item, int $qty = 1): int
    {
        $cart = $this->getRaw();
        $current = $cart[$item->id] ?? 0;

        $available = max(0, $item->amount - $current);
        $toAdd = min($qty, $available);

        if ($toAdd > 0) {
            $cart[$item->id] = $current + $toAdd;
            session()->put(self::SESSION_KEY, $cart);
        }

        return $toAdd;
    }

    public function update(Item $item, int $qty): void
    {
        $cart = $this->getRaw();
        $qty = max(0, min($qty, $item->amount));

        if ($qty === 0) {
            unset($cart[$item->id]);
        } else {
            $cart[$item->id] = $qty;
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(Item $item): void
    {
        $cart = $this->getRaw();
        unset($cart[$item->id]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum($this->getRaw());
    }

    public function isEmpty(): bool
    {
        return empty($this->getRaw());
    }


    public function items(): Collection
    {
        $cart = $this->getRaw();
        if (empty($cart)) {
            return collect();
        }

        $items = Item::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)
            ->map(function ($qty, $itemId) use ($items) {
                $item = $items->get($itemId);
                if (!$item) {
                    return null; // товар удалён из БД — пропускаем
                }
                return [
                    'item' => $item,
                    'amount' => $qty,
                    'total' => $qty * (float) $item->price,
                ];
            })
            ->filter()->values();
    }

    public function total(): float
    {
        return (float) $this->items()->sum('total');
    }
}