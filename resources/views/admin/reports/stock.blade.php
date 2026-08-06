@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Stock Report</h3>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Brand</th>
            <th class="text-end">Purchased</th>
            <th class="text-end">Sold</th>
            <th class="text-end">Returned</th>
            <th class="text-end">Current Stock</th>
          </tr>
        </thead>
        <tbody>
        @forelse($products as $product)
          <tr>
            <td class="fw-semibold">{{ $product->name }}</td>
            <td>{{ $product->category?->name ?? '-' }}</td>
            <td>{{ $product->brand?->name ?? '-' }}</td>
            <td class="text-end">{{ (int) $product->purchased_qty }}</td>
            <td class="text-end">{{ (int) $product->sold_qty }}</td>
            <td class="text-end">{{ (int) $product->returned_qty }}</td>
            <td class="text-end"><span class="badge bg-dark">{{ $product->stock }}</span></td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">No products yet.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $products->links() }}
  </div>
</div>
@endsection
