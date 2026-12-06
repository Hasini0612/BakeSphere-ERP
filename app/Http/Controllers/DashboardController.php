<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\StaffTask;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $todaySales = (float) Order::whereDate('ordered_at', today())->sum('total');
        $monthSales = (float) Order::whereBetween('ordered_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('total');
        $ordersToday = Order::whereDate('ordered_at', today())->count();
        $lowStock = InventoryItem::whereColumn('stock_qty', '<=', 'reorder_level')->count();

        $period = CarbonPeriod::create(now()->subDays(6)->startOfDay(), now()->startOfDay());
        $salesMap = Order::select(DB::raw('DATE(ordered_at) as d'), DB::raw('SUM(total) as total'))
            ->where('ordered_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('d')->pluck('total', 'd');
        $salesLabels = [];
        $salesValues = [];
        foreach ($period as $day) {
            $key = $day->toDateString();
            $salesLabels[] = $day->format('M d');
            $salesValues[] = (float) ($salesMap[$key] ?? 0);
        }

        $topProducts = Product::query()
            ->select('products.name', DB::raw('COALESCE(SUM(order_items.quantity),0) as sold'))
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('sold')
            ->limit(5)->get();

        $inventory = InventoryItem::orderBy('stock_qty')->limit(6)->get(['name','stock_qty','reorder_level','unit']);
        $tasks = StaffTask::with('staff')->whereDate('end_date', '>=', now()->subDays(3))->orderBy('start_date')->limit(8)->get();
        $recentOrders = Order::with('user')->latest('ordered_at')->limit(6)->get();

        return view('dashboard.index', compact(
            'todaySales','monthSales','ordersToday','lowStock','salesLabels','salesValues','topProducts','inventory','tasks','recentOrders'
        ));
    }
}
