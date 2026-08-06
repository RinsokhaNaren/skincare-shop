<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Staff;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'staff', 'details.product'])
            ->latest('purchase_date')
            ->paginate(12)
            ->withQueryString();

        return view('admin.stock.purchases.index', compact('purchases'));
    }

    public function create()
    {
        return view('admin.stock.purchases.form', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $purchase = Purchase::create($data['header']);

            foreach ($data['lines'] as $line) {
                $detail = $purchase->details()->create($line);
                $product = Product::lockForUpdate()->findOrFail($detail->product_id);
                $oldStock = (int) $product->stock;
                $product->increment('stock', (int) $detail->qty);
                $product->refresh();
                $product->logStockChange((int) $detail->qty, 'purchase_add', auth()->id(), "Purchase #{$purchase->id}", $oldStock, (int) $product->stock);
            }
        });

        return redirect()->route('admin.purchases.index')->with('success', 'Purchase saved and stock added.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'staff', 'details.product']);

        return view('admin.stock.purchases.show', compact('purchase'));
    }

    public function destroy(Purchase $purchase)
    {
        DB::transaction(function () use ($purchase) {
            $purchase->load('details.product');

            foreach ($purchase->details as $detail) {
                $product = Product::lockForUpdate()->findOrFail($detail->product_id);
                $oldStock = (int) $product->stock;
                $product->stock = max(0, $oldStock - (int) $detail->qty);
                $product->save();
                $product->logStockChange(-((int) $detail->qty), 'purchase_deleted', auth()->id(), "Deleted purchase #{$purchase->id}", $oldStock, (int) $product->stock);
            }

            $purchase->delete();
        });

        return back()->with('success', 'Purchase deleted and stock reversed.');
    }

    private function formData(): array
    {
        return [
            'suppliers' => Supplier::orderBy('name')->get(),
            'staff' => Staff::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'purchase_date' => ['required', 'date'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'staff_id' => ['nullable', 'exists:staff,id'],
            'note' => ['nullable', 'string'],
            'product_id' => ['required', 'array', 'min:1'],
            'product_id.*' => ['required', 'exists:products,id'],
            'qty' => ['required', 'array', 'min:1'],
            'qty.*' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'array', 'min:1'],
            'unit_price.*' => ['required', 'numeric', 'min:0'],
        ]);

        return [
            'header' => [
                'purchase_date' => $data['purchase_date'],
                'supplier_id' => $data['supplier_id'] ?? null,
                'staff_id' => $data['staff_id'] ?? null,
                'note' => $data['note'] ?? null,
            ],
            'lines' => collect($data['product_id'])->map(fn ($productId, $i) => [
                'product_id' => $productId,
                'qty' => (int) $data['qty'][$i],
                'unit_price' => (float) $data['unit_price'][$i],
            ])->all(),
        ];
    }
}
