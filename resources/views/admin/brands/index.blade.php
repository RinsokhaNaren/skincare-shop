@extends('admin.layout')

@section('title', 'Brands')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">

        <h3>Brands</h3>

        <a href="{{ route('admin.brands.create') }}"
           class="btn btn-primary">
            Add Brand
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th width="180">Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($brands as $brand)

                        <tr>

                            <td>{{ $brand->id }}</td>

                            <td>

                                @if($brand->logo)

                                    <img src="{{ asset('storage/'.$brand->logo) }}"
                                         width="60"
                                         class="rounded">

                                @endif

                            </td>

                            <td>{{ $brand->name }}</td>

                            <td>{{ $brand->slug }}</td>

                            <td>

                                @if($brand->is_active)

                                    <span class="badge bg-success">
                                        Active
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('admin.brands.edit', $brand) }}"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form action="{{ route('admin.brands.destroy', $brand) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this brand?')">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center">

                                No Brands Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>
            </div>

            {{ $brands->links() }}

        </div>

    </div>

</div>

@endsection
