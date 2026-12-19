<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Sale;
use App\Models\StockReceipt;

class TurnoverController extends Controller
{
    public function index()
    {
        // Общие итоги по всему магазину
        $totalSpent   = (float) StockReceipt::sum('total_cost');
        $totalRevenue = (float) Sale::sum('total_revenue');
        $totalCost    = (float) Sale::sum('total_cost');
        $totalProfit  = (float) Sale::sum('profit');

        // Разбивка по товарам — один запрос с подзапросами
        $items = Item::query()
            ->withSum('stockReceipts as total_received', 'amount')
            ->withSum('stockReceipts as total_spent', 'total_cost')
            ->withSum('sales as total_sold', 'amount')
            ->withSum('sales as total_revenue', 'total_revenue')
            ->withSum('sales as total_profit', 'profit')
            ->orderByDesc('total_profit')
            ->get();

        return view('turnover.index', compact(
            'totalSpent',
            'totalRevenue',
            'totalCost',
            'totalProfit',
            'items',
        ));
    }
}
