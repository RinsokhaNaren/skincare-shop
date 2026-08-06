@extends('admin.layout')

@section('content')
@include('admin.stock._show', [
  'title' => 'Return #'.$return->id,
  'backRoute' => route('admin.returns.index'),
  'date' => $return->return_date?->format('Y-m-d'),
  'partyLabel' => 'Customer',
  'party' => $return->customer?->name,
  'staff' => $return->staff?->name,
  'note' => $return->note,
  'details' => $return->details,
  'withPrice' => false,
])
@endsection
