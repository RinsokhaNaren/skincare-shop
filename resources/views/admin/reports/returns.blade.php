@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Return Report</h3>
@include('admin.reports._transaction-table', ['records' => $returns, 'type' => 'return'])
@endsection
