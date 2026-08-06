@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
  <div>
    <h3 class="fw-bold mb-0">Edit Role: <span class="text-capitalize">{{ $role->name }}</span></h3>
    <div class="text-muted">Choose what this role can do</div>
  </div>
  <a class="btn btn-outline-secondary" href="{{ route('admin.roles.index') }}">Back</a>
</div>

<form method="POST" action="{{ route('admin.roles.update', $role) }}">
  @csrf

  <div class="row g-3">
    @foreach($grouped as $group => $perms)
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 class="fw-semibold mb-0 text-capitalize">{{ $group }}</h6>
              <button type="button" class="btn btn-sm btn-outline-dark"
                onclick="toggleGroup('{{ $group }}')">
                Toggle all
              </button>
            </div>

            @foreach($perms as $p)
              <div class="form-check">
                <input class="form-check-input perm-{{ $group }}"
                       type="checkbox"
                       name="permissions[]"
                       value="{{ $p->name }}"
                       id="perm_{{ md5($p->name) }}"
                       @checked(in_array($p->name, $rolePermissions))>
                <label class="form-check-label" for="perm_{{ md5($p->name) }}">
                  {{ $p->name }}
                </label>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-3 d-flex justify-content-end">
    <button class="btn btn-dark">Save Permissions</button>
  </div>
</form>

<script>
  function toggleGroup(group) {
    const boxes = document.querySelectorAll('.perm-' + group);
    const allChecked = Array.from(boxes).every(b => b.checked);
    boxes.forEach(b => b.checked = !allChecked);
  }
</script>
@endsection