@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Purchase Report</h3>

@include('admin.reports._report-toolbar', ['csvRoute' => 'admin.reports.purchases.export-csv', 'pdfRoute' => 'admin.reports.purchases.export-pdf'])
@include('admin.reports._report-chart', ['chart' => $chart, 'chartId' => 'purchasesChart', 'label' => 'Purchase cost ($)', 'color' => '#8452C4'])
@include('admin.reports._transaction-table', ['records' => $purchases, 'type' => 'purchase'])
@endsection
