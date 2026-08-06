@extends('admin.layout')

@section('content')
@include('admin.stock._show', [
  'title' => 'Sale '.$sale->invoice_no,
  'backRoute' => route('admin.sales.index'),
  'date' => $sale->sale_date?->format('Y-m-d'),
  'partyLabel' => 'Customer',
  'party' => $sale->customer?->name,
  'staff' => $sale->staff?->name,
  'note' => $sale->note,
  'details' => $sale->details,
  'withPrice' => true,
])
@endsection
