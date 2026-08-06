<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'staff', 'details.product'])
            ->latest('sale_date')
            ->paginate(12)
            ->withQueryString();

        return view('admin.stock.sales.index', compact('sales'));
    }

    public function create()
    {
        return view('admin.stock.sales.form', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $sale = Sale::create($data['header'] + ['invoice_no' => $this->nextInvoiceNo()]);

            foreach ($data['lines'] as $line) {
                $product = Product::lockForUpdate()->findOrFail($line['product_id']);

                if ($product->stock < $line['qty']) {
                    throw ValidationException::withMessages([
                        'product_id' => "{$product->name} only has {$product->stock} in stock.",
                    ]);
                }

                $detail = $sale->details()->create($line);
                $oldStock = (int) $product->stock;
                $product->decrement('stock', (int) $detail->qty);
                $product->refresh();
                $product->logStockChange(-((int) $detail->qty), 'sale_deduct', auth()->id(), "Sale {$sale->invoice_no}", $oldStock, (int) $product->stock);
            }
        });

        return redirect()->route('admin.sales.index')->with('success', 'Sale saved and stock deducted.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'staff', 'details.product']);

        return view('admin.stock.sales.show', compact('sale'));
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            $sale->load('details');

            foreach ($sale->details as $detail) {
                $product = Product::lockForUpdate()->findOrFail($detail->product_id);
                $oldStock = (int) $product->stock;
                $product->increment('stock', (int) $detail->qty);
                $product->refresh();
                $product->logStockChange((int) $detail->qty, 'sale_deleted', auth()->id(), "Deleted sale {$sale->invoice_no}", $oldStock, (int) $product->stock);
            }

            $sale->delete();
        });

        return back()->with('success', 'Sale deleted and stock restored.');
    }

    private function formData(): array
    {
        return [
            'customers' => Customer::orderBy('name')->get(),
            'staff' => Staff::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'sale_date' => ['required', 'date'],
            'customer_id' => ['nullable', 'exists:customers,id'],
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
                'sale_date' => $data['sale_date'],
                'customer_id' => $data['customer_id'] ?? null,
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

    private function nextInvoiceNo(): string
    {
        $last = Sale::query()->latest('id')->value('invoice_no');
        $number = $last && preg_match('/(\d+)$/', $last, $matches) ? ((int) $matches[1]) + 1 : 1001;

        return (string) $number;
    }
}
