@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Sale Report</h3>

@include('admin.reports._report-toolbar', ['csvRoute' => 'admin.reports.sales.export-csv', 'pdfRoute' => 'admin.reports.sales.export-pdf'])
@include('admin.reports._report-chart', ['chart' => $chart, 'chartId' => 'salesChart', 'label' => 'Revenue ($)', 'color' => '#0f766e'])
@include('admin.reports._transaction-table', ['records' => $sales, 'type' => 'sale'])
@endsection
