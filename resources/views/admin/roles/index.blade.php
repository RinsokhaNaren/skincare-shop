@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Roles</h3>
    <div class="text-muted">Manage access permissions</div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Role</th>
            <th class="text-end">Users</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($roles as $r)
            <tr>
              <td class="fw-semibold text-capitalize">{{ $r->name }}</td>
              <td class="text-end">{{ $r->users_count }}</td>
              <td class="text-end">
                <a class="btn btn-outline-dark btn-sm" href="{{ route('admin.roles.edit', $r) }}">
                  Edit Permissions
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

