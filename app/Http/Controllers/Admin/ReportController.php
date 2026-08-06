<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\ProductReturn;
use App\Models\Sale;

class ReportController extends Controller
{
    public function stock()
    {
        $products = Product::with(['category', 'brand'])
            ->withSum('purchaseDetails as purchased_qty', 'qty')
            ->withSum('saleDetails as sold_qty', 'qty')
            ->withSum('returnDetails as returned_qty', 'qty')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.reports.stock', compact('products'));
    }

    public function purchases()
    {
        $purchases = Purchase::with(['supplier', 'staff', 'details.product'])->latest('purchase_date')->paginate(20);

        return view('admin.reports.purchases', compact('purchases'));
    }

    public function sales()
    {
        $sales = Sale::with(['customer', 'staff', 'details.product'])->latest('sale_date')->paginate(20);

        return view('admin.reports.sales', compact('sales'));
    }

    public function returns()
    {
        $returns = ProductReturn::with(['customer', 'staff', 'sale', 'details.product'])->latest('return_date')->paginate(20);

        return view('admin.reports.returns', compact('returns'));
    }
}
