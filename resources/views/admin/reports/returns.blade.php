@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Return Report</h3>

@include('admin.reports._report-toolbar', ['csvRoute' => 'admin.reports.returns.export-csv', 'pdfRoute' => 'admin.reports.returns.export-pdf'])
@include('admin.reports._report-chart', ['chart' => $chart, 'chartId' => 'returnsChart', 'label' => 'Units returned', 'color' => '#dc2626', 'withAmount' => false])
@include('admin.reports._transaction-table', ['records' => $returns, 'type' => 'return'])
@endsection
