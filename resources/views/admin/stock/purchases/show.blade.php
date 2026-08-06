@extends('admin.layout')

@section('content')
@include('admin.stock._show', [
  'title' => 'Purchase #'.$purchase->id,
  'backRoute' => route('admin.purchases.index'),
  'date' => $purchase->purchase_date?->format('Y-m-d'),
  'partyLabel' => 'Supplier',
  'party' => $purchase->supplier?->name,
  'staff' => $purchase->staff?->name,
  'note' => $purchase->note,
  'details' => $purchase->details,
  'withPrice' => true,
])
@endsection
