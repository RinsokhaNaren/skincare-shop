@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Audit Logs</h3>
    <div class="text-muted">Tracks staff/admin actions</div>
  </div>
</div>

<form class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Action</label>
        <select class="form-select" name="action">
          <option value="">All</option>
          @foreach($actions as $a)
            <option value="{{ $a }}" @selected(request('action')===$a)>{{ $a }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Entity</label>
        <select class="form-select" name="entity_type">
          <option value="">All</option>
          @foreach($types as $t)
            <option value="{{ $t }}" @selected(request('entity_type')===$t)>{{ $t }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">User ID</label>
        <input class="form-control" name="user_id" value="{{ request('user_id') }}" placeholder="e.g. 1">
      </div>

      <div class="col-md-2 d-grid">
        <button class="btn btn-dark">Filter</button>
      </div>
    </div>
  </div>
</form>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Time</th>
            <th>User</th>
            <th>Action</th>
            <th>Entity</th>
            <th>Meta</th>
          </tr>
        </thead>
        <tbody>
          @forelse($logs as $l)
            <tr>
              <td class="text-muted small">{{ $l->created_at->format('Y-m-d H:i:s') }}</td>
              <td>
                <div class="fw-semibold">{{ $l->user->name ?? 'System' }}</div>
                <div class="text-muted small">{{ $l->user->email ?? '' }}</div>
              </td>
              <td class="fw-semibold">{{ $l->action }}</td>
              <td class="text-muted">
                {{ $l->entity_type }} #{{ $l->entity_id }}
              </td>
              <td style="max-width:420px;">
                <pre class="small bg-light p-2 rounded mb-0" style="max-height:200px; overflow:auto; white-space:pre-wrap; word-break:break-word;">{{ json_encode($l->meta, JSON_PRETTY_PRINT) }}</pre>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No logs yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $logs->links() }}
  </div>
</div>
@endsection