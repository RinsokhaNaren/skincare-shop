@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Sale Report</h3>
@include('admin.reports._transaction-table', ['records' => $sales, 'type' => 'sale'])
@endsection
