<?php
namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\StaffTask;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $from = request('from', now()->subDays(13)->toDateString());
        $to = request('to', now()->toDateString());
        $orders = Order::whereBetween('ordered_at', [$from.' 00:00:00', $to.' 23:59:59']);
        $totalSales = (clone $orders)->sum('total');
        $totalOrders = (clone $orders)->count();
        $averageBill = $totalOrders ? $totalSales / $totalOrders : 0;
        $profit = (float) DB::table('order_items')
            ->join('products','order_items.product_id','=','products.id')
            ->join('orders','order_items.order_id','=','orders.id')
            ->whereBetween('orders.ordered_at', [$from.' 00:00:00', $to.' 23:59:59'])
            ->selectRaw('SUM(order_items.line_total - (products.cost * order_items.quantity)) as profit')->value('profit');

        $period = CarbonPeriod::create($from, $to);
        $dailyMap = Order::select(DB::raw('DATE(ordered_at) as d'), DB::raw('SUM(total) as total'))
            ->whereBetween('ordered_at', [$from.' 00:00:00', $to.' 23:59:59'])
            ->groupBy('d')->pluck('total','d');
        $dailyLabels=[]; $dailyValues=[];
        foreach ($period as $day) { $dailyLabels[]=$day->format('M d'); $dailyValues[]=(float)($dailyMap[$day->toDateString()] ?? 0); }

        $productSales = Product::select('products.name', DB::raw('COALESCE(SUM(order_items.quantity),0) as qty'), DB::raw('COALESCE(SUM(order_items.line_total),0) as revenue'))
            ->leftJoin('order_items','products.id','=','order_items.product_id')
            ->groupBy('products.id','products.name')->orderByDesc('revenue')->limit(8)->get();
        $inventory = InventoryItem::orderBy('stock_qty')->limit(10)->get();
        $tasks = StaffTask::with('staff')->orderBy('start_date')->limit(20)->get();
        return view('reports.index', compact('from','to','totalSales','totalOrders','averageBill','profit','dailyLabels','dailyValues','productSales','inventory','tasks'));
    }
}
