@extends('layouts.app')
@section('page_title','Order Details')
@section('content')
<div class="card"><h3>{{ $order->order_no }}</h3><p>{{ $order->customer_name }} | {{ money_lkr($order->total) }}</p><a class="btn btn-primary" href="{{ route('orders.receipt',$order) }}">Print Receipt</a></div>
@endsection
