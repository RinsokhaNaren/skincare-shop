@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h3 class="fw-bold mb-0">{{ $item ? 'Edit' : 'Add' }} {{ $title }}</h3>
    <div class="text-muted">Keep operational records clean and searchable</div>
  </div>
  <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.'.$route.'.index') }}">Back</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ $item ? route('admin.'.$route.'.update', $item->id) : route('admin.'.$route.'.store') }}">
      @csrf
      @if($item)
        @method('PUT')
      @endif

      <div class="row g-3">
        @foreach($fields as $name => $field)
          <div class="{{ ($field['type'] ?? 'text') === 'textarea' ? 'col-12' : 'col-md-6' }}">
            <label class="form-label">{{ $field['label'] }}</label>
            @if(($field['type'] ?? 'text') === 'textarea')
              <textarea name="{{ $name }}" class="form-control" rows="4">{{ old($name, $item->{$name} ?? '') }}</textarea>
            @else
              <input type="{{ $field['type'] ?? 'text' }}" name="{{ $name }}" class="form-control" value="{{ old($name, $item->{$name} ?? '') }}">
            @endif
          </div>
        @endforeach
      </div>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-dark">{{ $item ? 'Update' : 'Save' }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.'.$route.'.index') }}">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
