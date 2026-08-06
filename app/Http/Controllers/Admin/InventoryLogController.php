<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryLog;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryLogController extends Controller
{
    public function index(Request $request)
    {
        $q = InventoryLog::query()->with(['product','user'])->latest();

        if ($request->filled('product_id')) {
            $q->where('product_id', $request->product_id);
        }

        if ($request->filled('action')) {
            $q->where('action', $request->action);
        }

        $logs = $q->paginate(20)->withQueryString();
        $products = Product::orderBy('name')->get(['id','name']);

        return view('admin.inventory_logs.index', compact('logs','products'));
    }
}
