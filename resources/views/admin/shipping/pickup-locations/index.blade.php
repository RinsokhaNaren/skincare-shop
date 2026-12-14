@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Pickup Locations</h3>
    <div class="text-muted">Branches customers can choose to pick up their order from.</div>
  </div>
  <a href="{{ route('admin.pickup-locations.create') }}" class="btn btn-dark">+ Add</a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Address</th>
            <th>City</th>
            <th>Phone</th>
            <th>Hours</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($locations as $location)
            <tr>
              <td class="fw-semibold">{{ $location->name }}</td>
              <td>{{ $location->address }}</td>
              <td>{{ $location->city ?: '-' }}</td>
              <td>{{ $location->phone ?: '-' }}</td>
              <td>{{ $location->opening_hours ?: '-' }}</td>
              <td><span class="badge {{ $location->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $location->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td class="text-end">
                <a href="{{ route('admin.pickup-locations.edit', $location) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                <form method="POST" action="{{ route('admin.pickup-locations.destroy', $location) }}" class="d-inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this location?')">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No pickup locations yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
