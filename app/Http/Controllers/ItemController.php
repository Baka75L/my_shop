<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::all();
        return view('items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'amount' => 'required|integer|min:0',
            'image' => 'nullable|url|max:255',
            'category_id' => 'required|integer|min:0',
        ]);

        Item::create($validated);

        return redirect()->route('items.index')->with('success', 'Товар создан!');
    }

    /**
     * Display the specified resource.
     */
public function show(Item $item)
{
    $item->load('stockReceipts', 'sales');

    $totalReceived = $item->stockReceipts->sum('amount');
    $totalSold     = $item->sales->sum('amount');
    $totalSpent    = $item->stockReceipts->sum('total_cost');
    $totalRevenue  = $item->sales->sum('total_revenue');
    $totalProfit   = $item->sales->sum('profit');

    return view('items.show', compact(
        'item',
        'totalReceived',
        'totalSold',
        'totalSpent',
        'totalRevenue',
        'totalProfit',
    ));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'amount' => 'required|integer|min:0',
            'image' => 'nullable|url|max:255',
            'category_id' => 'required|integer|min:0',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Товар обновлен!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Товар удален!');
    }

    public function restock(Request $request, Item $item)
    {

    $validated = $request->validate([
        'amount'       => 'required|integer|min:1',
        'purchase_price' => 'required|numeric|min:0',
        'note'           => 'nullable|string|max:255',
    ]);

    DB::transaction(function () use ($item, $validated) {

        $item->stockReceipts()->create([
            'amount'       => $validated['amount'],
            'purchase_price' => $validated['purchase_price'],
            'total_cost'     => $validated['amount'] * $validated['purchase_price'],
            'note'           => $validated['note'] ?? null,
        ]);

        $item->increment('amount', $validated['amount']);

        $item->update(['purchase_price' => $validated['purchase_price']]);
    });

    return redirect()
        ->route('items.index', $item);
        //->with('success', "Поступление оформлено: +{$validated['amount']} шт.");
    }


    public function sell(Request $request, Item $item)
    {
    $validated = $request->validate([
        'amount'   => 'required|integer|min:1',
        'price' => 'required|numeric|min:0',
        'note'       => 'nullable|string|max:255',
    ]);

    DB::transaction(function () use ($item, $validated) {
        // Перечитываем товар — на случай, если остаток изменился между запросами
        $item->refresh();

        // 1. Проверка остатка
        if ($item->amount < $validated['amount']) {
            throw ValidationException::withMessages([
                'amount' => "Недостаточно товара на складе: доступно {$item->amount} шт.",
            ]);
        }

        // 2. Фиксируем цены на момент продажи
        $purchasePrice = $item->purchase_price;
        $totalRevenue  = $validated['amount'] * $validated['price'];
        $totalCost     = $validated['amount'] * $purchasePrice;

        // 3. Журнал продажи
        $item->sales()->create([
            'amount'       => $validated['amount'],
            'sale_price'     => $validated['price'],
            'purchase_price' => $purchasePrice,
            'total_revenue'  => $totalRevenue,
            'total_cost'     => $totalCost,
            'profit'         => $totalRevenue - $totalCost,
            'note'           => $validated['note'] ?? null,
        ]);

        // 4. Уменьшаем остаток
        $item->decrement('amount', $validated['amount']);
    });

    return redirect()
        ->route('items.show', $item)
        ->with('success', "Продажа оформлена: −{$validated['amount']} шт.");
    }

}
