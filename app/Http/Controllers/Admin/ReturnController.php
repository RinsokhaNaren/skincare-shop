<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductReturn;
use App\Models\Sale;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index()
    {
        $returns = ProductReturn::with(['customer', 'staff', 'sale', 'details.product'])
            ->latest('return_date')
            ->paginate(12)
            ->withQueryString();

        return view('admin.stock.returns.index', compact('returns'));
    }

    public function create()
    {
        return view('admin.stock.returns.form', [
            'customers' => Customer::orderBy('name')->get(),
            'staff' => Staff::orderBy('name')->get(),
            'sales' => Sale::latest()->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'return_date' => ['required', 'date'],
            'invoice_no' => ['nullable', 'string', 'max:255'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'staff_id' => ['nullable', 'exists:staff,id'],
            'sale_id' => ['nullable', 'exists:sales,id'],
            'note' => ['nullable', 'string'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'exists:products,id'],
            'qty' => ['required', 'array', 'min:1'],
            'qty.*' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($data) {
            $return = ProductReturn::create([
                'return_date' => $data['return_date'],
                'invoice_no' => $data['invoice_no'] ?? null,
                'customer_id' => $data['customer_id'] ?? null,
                'staff_id' => $data['staff_id'] ?? null,
                'sale_id' => $data['sale_id'] ?? null,
                'note' => $data['note'] ?? null,
            ]);

            foreach ($data['product_id'] as $i => $productId) {
                $detail = $return->details()->create([
                    'product_id' => $productId,
                    'qty' => (int) $data['qty'][$i],
                ]);

                $product = Product::lockForUpdate()->findOrFail($detail->product_id);
                $oldStock = (int) $product->stock;
                $product->increment('stock', (int) $detail->qty);
                $product->refresh();
                $product->logStockChange((int) $detail->qty, 'return_restore', auth()->id(), "Return #{$return->id}", $oldStock, (int) $product->stock);
            }
        });

        return redirect()->route('admin.returns.index')->with('success', 'Return saved and stock restored.');
    }

    public function show(ProductReturn $return)
    {
        $return->load(['customer', 'staff', 'sale', 'details.product']);

        return view('admin.stock.returns.show', compact('return'));
    }

    public function destroy(ProductReturn $return)
    {
        DB::transaction(function () use ($return) {
            $return->load('details');

            foreach ($return->details as $detail) {
                $product = Product::lockForUpdate()->findOrFail($detail->product_id);
                $oldStock = (int) $product->stock;
                $product->stock = max(0, $oldStock - (int) $detail->qty);
                $product->save();
                $product->logStockChange(-((int) $detail->qty), 'return_deleted', auth()->id(), "Deleted return #{$return->id}", $oldStock, (int) $product->stock);
            }

            $return->delete();
        });

        return back()->with('success', 'Return deleted and stock reversed.');
    }
}
