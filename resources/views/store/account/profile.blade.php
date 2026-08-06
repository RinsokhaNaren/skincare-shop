@extends('layouts.app')

@section('content')
<h3>My Profile</h3>

<form method="POST" action="{{ route('account.profile.update') }}" class="card p-3">
  @csrf
  <div class="mb-2">
    <label class="form-label">Name</label>
    <input class="form-control" name="name" value="{{ old('name', auth()->user()->name) }}" required>
  </div>

  <div class="mb-2">
    <label class="form-label">Email</label>
    <input class="form-control" value="{{ auth()->user()->email }}" disabled>
  </div>

  <button class="btn btn-dark">Save</button>
</form>
@endsection