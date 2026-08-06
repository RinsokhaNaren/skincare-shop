@extends('admin.layout')
@section('content')
<h3 class="mb-3">Users</h3>

<div class="table-responsive">
  <table class="table align-middle">
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th style="width:320px;">Change Role</th>
      </tr>
    </thead>
    <tbody>
    @foreach($users as $u)
      <tr>
        <td class="fw-semibold">{{ $u->name }}</td>
        <td class="text-muted">{{ $u->email }}</td>

        {{-- ✅ Show role(s) from Spatie --}}
        <td>
          @php $roles = $u->getRoleNames(); @endphp
          @if($roles->count())
            @foreach($roles as $r)
              <span class="badge bg-dark me-1 text-capitalize">{{ $r }}</span>
            @endforeach
          @else
            <span class="badge bg-secondary">No role</span>
          @endif
        </td>

        {{-- ✅ Dropdown uses Spatie hasRole() --}}
        <td>
          <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-flex gap-2">
            @csrf
            <select name="role" class="form-select form-select-sm" style="max-width:180px" required>
              <option value="customer" @selected($u->hasRole('customer'))>Customer</option>
              <option value="employee" @selected($u->hasRole('employee'))>Employee</option>
              <option value="admin" @selected($u->hasRole('admin'))>Admin</option>
            </select>

            <button class="btn btn-sm btn-dark">Save</button>
          </form>

          {{-- Optional: prevent admin from demoting themselves --}}
          @if(auth()->id() === $u->id)
            <div class="small text-muted mt-1">You are logged in as this user.</div>
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>

{{ $users->links() }}
@endsection