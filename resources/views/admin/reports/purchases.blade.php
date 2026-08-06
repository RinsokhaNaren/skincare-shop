@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Purchase Report</h3>
@include('admin.reports._transaction-table', ['records' => $purchases, 'type' => 'purchase'])
@endsection
