<div class="table-responsive">
  <table class="table align-middle" id="lineItemsTable">
    <thead>
      <tr>
        <th style="min-width:220px;">Product</th>
        <th style="width:140px;min-width:100px;">Qty</th>
        @if($withPrice ?? false)
          <th style="width:180px;min-width:130px;">Unit Price</th>
        @endif
        <th style="width:70px;min-width:70px;"></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td style="min-width:220px;">
          <select name="product_id[]" class="form-select" required>
            <option value="">Select product</option>
            @foreach($products as $product)
              <option value="{{ $product->id }}">{{ $product->name }} (Stock: {{ $product->stock }})</option>
            @endforeach
          </select>
        </td>
        <td style="min-width:100px;"><input type="number" name="qty[]" min="1" class="form-control" required value="1"></td>
        @if($withPrice ?? false)
          <td style="min-width:130px;"><input type="number" name="unit_price[]" min="0" step="0.01" class="form-control" required value="0"></td>
        @endif
        <td><button type="button" class="btn btn-outline-danger btn-sm" data-remove-line>&times;</button></td>
      </tr>
    </tbody>
  </table>
</div>

<button type="button" class="btn btn-outline-dark btn-sm" id="addLineBtn">
  <i class="bi bi-plus-lg me-1"></i> Add line
</button>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const table = document.getElementById('lineItemsTable');
  const add = document.getElementById('addLineBtn');

  if (!table || !add) return;

  add.addEventListener('click', function () {
    const row = table.querySelector('tbody tr').cloneNode(true);
    row.querySelectorAll('input').forEach((input) => input.value = input.name === 'qty[]' ? 1 : 0);
    row.querySelectorAll('select').forEach((select) => select.value = '');
    table.querySelector('tbody').appendChild(row);
  });

  table.addEventListener('click', function (event) {
    if (!event.target.matches('[data-remove-line]')) return;
    if (table.querySelectorAll('tbody tr').length > 1) {
      event.target.closest('tr').remove();
    }
  });
});
</script>
