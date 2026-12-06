@extends('layouts.app')
@section('page_title','Thermal Receipt')
@section('content')
<div class="receipt-actions"><a class="btn btn-soft" href="{{ route('orders.index') }}">Back</a><button class="btn btn-primary" onclick="window.print()">Print Receipt</button></div>
<div class="receipt-paper receipt-print" style="width: {{ $erpSettings['receipt_width'] ?? '80mm' }}">
    <h2>{{ $erpSettings['shop_name'] ?? 'BakeSphere Pastry House' }}</h2>
    <div class="center">Pastry & Bakery ERP Receipt<br>Order: {{ $order->order_no }}<br>{{ $order->ordered_at?->format('Y-m-d h:i A') }}</div><hr>
    <div>Customer: {{ $order->customer_name }}<br>Cashier: {{ $order->user->name ?? '-' }}</div>
    <table><tr><th>Item</th><th>Qty</th><th>Total</th></tr>@foreach($order->items as $item)<tr><td>{{ $item->product_name }}<br><small>{{ money_lkr($item->unit_price) }}</small></td><td>{{ $item->quantity }}</td><td>{{ money_lkr($item->line_total) }}</td></tr>@endforeach</table><hr>
    <table><tr><td>Sub Total</td><td>{{ money_lkr($order->subtotal) }}</td></tr><tr><td>Discount</td><td>{{ money_lkr($order->discount) }}</td></tr><tr><td>Tax</td><td>{{ money_lkr($order->tax) }}</td></tr><tr><th>Total</th><th>{{ money_lkr($order->total) }}</th></tr><tr><td>Paid</td><td>{{ money_lkr($order->paid_amount) }}</td></tr><tr><td>Change</td><td>{{ money_lkr($order->change_due) }}</td></tr></table>
    <p class="center">Thank you! Freshly baked with love.<br>Powered by BakeSphere ERP</p>
</div>
@endsection

@push('scripts')
<style>
@media print {
    @page { size: {{ ($erpSettings['receipt_width'] ?? '80mm') === 'A5' ? 'A5' : ($erpSettings['receipt_width'] ?? '80mm').' auto' }}; margin: 0; }
}
</style>
@endpush
