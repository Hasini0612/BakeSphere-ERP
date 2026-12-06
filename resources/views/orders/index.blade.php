@extends('layouts.app')
@section('page_title','Order History')
@section('content')
<div class="card"><div style="display:flex;justify-content:space-between"><h3>All Orders</h3>@if(auth()->user()->isAdmin() || auth()->user()->isCashier())<a class="btn btn-primary" href="{{ route('orders.pos') }}">New POS Order</a>@endif</div><div class="table-wrap"><table><tr><th>Order No</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr>@foreach($orders as $o)<tr><td>{{ $o->order_no }}</td><td>{{ $o->customer_name }}<div class="mini">{{ $o->ordered_at?->format('Y-m-d h:i A') }}</div></td><td>{{ $o->items->sum('quantity') }}</td><td>{{ money_lkr($o->total) }}</td><td>{{ strtoupper($o->payment_method) }}</td><td><span class="badge badge-ok">{{ strtoupper($o->status) }}</span></td><td><a class="btn btn-soft" href="{{ route('orders.receipt',$o) }}">Receipt</a></td></tr>@endforeach</table></div><br>{{ $orders->links() }}</div>
@endsection
