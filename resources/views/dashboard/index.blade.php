@extends('layouts.app')
@section('title','Dashboard - BakeSphere ERP')
@section('page_title','Executive Dashboard')
@section('content')
<div class="grid grid-4">
    <div class="card stat"><div class="label">Today Sales</div><div class="value">{{ money_lkr($todaySales) }}</div></div>
    <div class="card stat"><div class="label">Month Sales</div><div class="value">{{ money_lkr($monthSales) }}</div></div>
    <div class="card stat"><div class="label">Orders Today</div><div class="value">{{ $ordersToday }}</div></div>
    <div class="card stat"><div class="label">Low Stock Alerts</div><div class="value">{{ $lowStock }}</div></div>
</div><br>
<div class="grid grid-2">
    <div class="card"><h3>Finance Trend - Last 7 Days</h3><canvas id="salesChart" class="chart"></canvas></div>
    <div class="card"><h3>Top Product Sales</h3><canvas id="topChart" class="chart"></canvas></div>
</div><br>
<div class="grid grid-2">
    <div class="card"><h3>Inventory Health</h3><div class="table-wrap"><table><tr><th>Ingredient</th><th>Stock</th><th>Reorder</th><th>Status</th></tr>@foreach($inventory as $item)<tr><td>{{ $item->name }}</td><td>{{ $item->stock_qty }} {{ $item->unit }}</td><td>{{ $item->reorder_level }}</td><td><span class="badge {{ $item->is_low ? 'badge-bad' : 'badge-ok' }}">{{ $item->is_low ? 'LOW' : 'OK' }}</span></td></tr>@endforeach</table></div></div>
    <div class="card"><h3>Production Gantt Snapshot</h3><div class="gantt">@foreach($tasks as $task)<div class="gantt-row"><div><b>{{ $task->staff->name ?? 'Staff' }}</b><div class="mini">{{ $task->title }}</div></div><div class="gantt-line"><div class="gantt-bar" style="left:{{ ($loop->index*11)%52 }}%;width:{{ 28 + ($loop->index*7)%35 }}%"></div></div></div>@endforeach</div></div>
</div><br>
<div class="card"><h3>Recent Orders</h3><div class="table-wrap"><table><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Time</th><th></th></tr>@foreach($recentOrders as $order)<tr><td>{{ $order->order_no }}</td><td>{{ $order->customer_name }}</td><td>{{ money_lkr($order->total) }}</td><td><span class="badge badge-ok">{{ strtoupper($order->status) }}</span></td><td>{{ $order->ordered_at?->format('M d, h:i A') }}</td><td><a class="btn btn-soft" href="{{ route('orders.receipt',$order) }}">Receipt</a></td></tr>@endforeach</table></div></div>
@endsection
@push('scripts')
<script>
drawLineChart('salesChart', @json($salesLabels), @json($salesValues));
drawBarChart('topChart', @json($topProducts->pluck('name')), @json($topProducts->pluck('sold')));
</script>
@endpush
