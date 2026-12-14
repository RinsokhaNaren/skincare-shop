{{-- Date-range filter + CSV/PDF export buttons, shared by every report page. --}}
<div class="card mb-3">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-end">
      <div class="col-auto">
        <label class="form-label small text-muted mb-1">From</label>
        <input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control form-control-sm">
      </div>
      <div class="col-auto">
        <label class="form-label small text-muted mb-1">To</label>
        <input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control form-control-sm">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-dark btn-sm">
          <i class="bi bi-funnel me-1"></i> Apply
        </button>
        <a href="{{ url()->current() }}" class="btn btn-outline-secondary btn-sm">Reset</a>
      </div>
      <div class="col-auto ms-auto d-flex gap-2">
        <a href="{{ route($csvRoute, ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="btn btn-outline-dark btn-sm">
          <i class="bi bi-filetype-csv me-1"></i> Export CSV
        </a>
        <a href="{{ route($pdfRoute, ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="btn btn-outline-dark btn-sm">
          <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
      </div>
    </form>
  </div>
</div>
