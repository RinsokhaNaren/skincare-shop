@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h3 class="fw-bold mb-0">{{ Str::plural($title) }}</h3>
    <div class="text-muted">Manage {{ strtolower(Str::plural($title)) }} records</div>
  </div>
  <a class="btn btn-dark btn-sm" href="{{ route('admin.'.$route.'.create') }}">
    <i class="bi bi-plus-lg me-1"></i> Add {{ $title }}
  </a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            @foreach($fields as $field)
              <th>{{ $field['label'] }}</th>
            @endforeach
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
          <tr>
            @foreach($fields as $name => $field)
              <td>{{ Str::limit($item->{$name}, 80) ?: '-' }}</td>
            @endforeach
            <td class="text-end">
              <div class="d-inline-flex gap-2">
                <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.'.$route.'.edit', $item->id) }}">Edit</a>
                <form method="POST" action="{{ route('admin.'.$route.'.destroy', $item->id) }}">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this record?')">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="{{ count($fields) + 1 }}" class="text-center text-muted py-4">No records yet.</td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $items->links() }}
  </div>
</div>
@endsection
