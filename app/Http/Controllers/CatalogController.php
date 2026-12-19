<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class CatalogController extends Controller
{
    public function index()
    {
        $items = Item::query()->orderByRaw('amount = 0 ASC')->orderBy('name')->get();
        return view('catalog.index', compact('items'));
    }
}
