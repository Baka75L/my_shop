<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request, Cart $cart)
    {
        $validated = $request->validate([
            'customer_name'  => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'note'           => 'nullable|string|max:255',
        ]);

        $items = $cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста');
        }

        $problems = [];
        foreach ($items as $item) {
            $available = $item['item']->amount;
            if ($available < $item['amount']) {
                $problems[] = "{$item['item']->name}: доступно {$available} шт., в корзине {$item['amount']} шт.";
            }
        }

        if ($problems) {
            throw ValidationException::withMessages([
                'cart' => 'Недостаточно товара на складе: ' . implode('; ', $problems),
            ]);
        }

        $order = DB::transaction(function () use ($items, $validated) {
            $order = Order::create([
                'customer_name'  => $validated['customer_name'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'customer_email' => $validated['customer_email'] ?? null,
                'total'          => $items->sum(fn ($item) => $item['total']),
                'status'         => Order::STATUS_PENDING,
                'note'           => $validated['note'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = $item['item'];
                $order->items()->create([
                    'item_id'        => $product->id,
                    'amount'       => $item['amount'],
                    'sale_price'     => $product->price,
                    'purchase_price' => $product->purchase_price,
                    'total'          => $item['amount'] * $product->price,
                ]);
            }

            return $order;
        });

        $cart->clear();

        return redirect()->route('checkout.thank-you', $order);
    }

    public function thankYou(Order $order)
    {
        return view('checkout.thank-you', compact('order'));
    }
}