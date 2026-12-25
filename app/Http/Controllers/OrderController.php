<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Sale;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(20);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function updateItem(Request $request, Order $order, OrderItem $item)
    {
        if ($item->order_id !== $order->id) {
            abort(404);
        }

        if ($order->status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Нельзя менять цену в подтверждённом или отменённом заказе');
        }

        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($order, $item, $validated) {
            $item->update([
                'sale_price' => $validated['price'],
                'total' => $item->amount * $validated['price'],
            ]);

            $order->update([
                'total' => $order->items()->sum('total'),
            ]);
        });

        return back()->with('success', 'Цена позиции обновлена');
    }

    public function confirm(Order $order)
    {
        if ($order->status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Заказ уже подтверждён или отменён');
        }

        try {
            DB::transaction(function () use ($order) {
                $order->load('items.product');

                $problems = [];

                foreach ($order->items as $item) {
                    $product = $item->product;

                    if (!$product) {
                        $problems[] = 'товар из позиции удалён';
                        continue;
                    }

                    if ($product->amount < $item->amount) {
                        $problems[] = "{$product->name}: нужно {$item->amount} шт., доступно {$product->amount} шт.";
                        continue;
                    }

                    $totalRevenue = $item->amount * $item->sale_price;
                    $totalCost = $item->amount * $item->purchase_price;

                    Sale::create([
                        'item_id' => $product->id,
                        'order_id' => $order->id,
                        'amount' => $item->amount,
                        'sale_price' => $item->sale_price,
                        'purchase_price' => $item->purchase_price,
                        'total_revenue' => $totalRevenue,
                        'total_cost' => $totalCost,
                        'profit' => $totalRevenue - $totalCost,
                        'note' => "Заказ №{$order->id}",
                    ]);

                    $product->decrement('amount', $item->amount);
                }

                if ($problems) {
                    throw ValidationException::withMessages([
                        'order' => 'Нельзя подтвердить заказ: ' . implode('; ', $problems),
                    ]);
                }

                $order->update(['status' => Order::STATUS_CONFIRMED]);
            });
        } catch (ValidationException $e) {
            return back()->with('error', $e->validator->errors()->first());
        }

        return back()->with('success', "Заказ №{$order->id} подтверждён. Товар списан, продажа записана в журнал.");
    }
}