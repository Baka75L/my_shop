<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        $items = $cart->items();
        $total = $cart->total();

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Item $item, Cart $cart)
    {
        $qty = max(1, (int) $request->input('amount', 1));
        $added = $cart->add($item, $qty);

        if ($request->expectsJson()) {
            return response()->json([
                'added' => $added,
                'cartCount' => $cart->count(),
                'type' => $added > 0 ? 'success' : 'error',
                'message' => $added > 0
                    ? "Товар «{$item->name}» добавлен в корзину ({$added} шт.)"
                    : "Товар «{$item->name}» закончился или уже весь в корзине",
            ]);
        }

        if ($added > 0) {
            return redirect()->back()->with('success', "Товар «{$item->name}» добавлен в корзину ({$added} шт.)");
        }

        return redirect()->back()->with('error', "Товар «{$item->name}» закончился или уже весь в корзине");
    }

    public function update(Request $request, Item $item, Cart $cart)
    {
        $qty = max(0, (int) $request->input('amount', 0));
        $cart->update($item, $qty);

        $actual = $cart->getRaw()[$item->id] ?? 0;
        $lineTotal = $actual * (float) $item->price;
        $limited = $actual < $qty;

        if ($request->expectsJson()) {
            return response()->json([
                'amount' => $actual,
                'lineTotal' => $lineTotal,
                'cartTotal' => $cart->total(),
                'cartCount' => $cart->count(),
                'removed' => $actual === 0,
                'limited' => $limited,
                'message' => $limited
                    ? ($item->amount > 0
                        ? "Доступно только {$item->amount} шт."
                        : "Товар закончился и удалён из корзины")
                    : null,
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request, Item $item, Cart $cart)
    {
        $cart->remove($item);

        if ($request->expectsJson()) {
            return response()->json([
                'removed' => true,
                'cartTotal' => $cart->total(),
                'cartCount' => $cart->count(),
            ]);
        }

        return redirect()->route('cart.index');
    }
}
