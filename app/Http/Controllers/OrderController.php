<?php
namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('orders.index', ['orders' => Order::with(['items','user'])->latest('ordered_at')->paginate(12)]);
    }

    public function pos(): View
    {
        $products = Product::where('is_active', true)->orderBy('category')->orderBy('name')->get();
        $staff = Staff::where('status','active')->orderBy('name')->get();
        return view('orders.pos', compact('products', 'staff'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name'=>['nullable','string','max:120'], 'customer_phone'=>['nullable','string','max:40'], 'staff_id'=>['nullable','exists:staff,id'], 'payment_method'=>['required','in:cash,card,online'], 'paid_amount'=>['required','numeric','min:0'], 'discount'=>['nullable','numeric','min:0'], 'tax'=>['nullable','numeric','min:0'], 'notes'=>['nullable','string','max:255'], 'items'=>['required','array','min:1'], 'items.*.product_id'=>['required','exists:products,id'], 'items.*.quantity'=>['required','integer','min:1']
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $subtotal = 0;
            $lines = [];
            foreach ($data['items'] as $line) {
                $product = Product::with('recipes.inventoryItem')->lockForUpdate()->findOrFail($line['product_id']);
                $qty = (int) $line['quantity'];
                if ($product->stock < $qty) {
                    abort(422, "{$product->name} stock is not enough.");
                }
                $lineTotal = $qty * (float) $product->price;
                $subtotal += $lineTotal;
                $lines[] = [$product, $qty, $lineTotal];
            }
            $discount = (float) ($data['discount'] ?? 0);
            $tax = (float) ($data['tax'] ?? 0);
            $total = max(0, $subtotal - $discount + $tax);
            $paid = (float) $data['paid_amount'];

            $order = Order::create([
                'order_no' => 'BS-'.now()->format('Ymd-His').'-'.random_int(100,999),
                'user_id' => $request->user()->id,
                'staff_id' => $data['staff_id'] ?? null,
                'customer_name' => $data['customer_name'] ?? 'Walk-in Customer',
                'customer_phone' => $data['customer_phone'] ?? null,
                'status' => $paid >= $total ? 'completed' : 'pending',
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'paid_amount' => $paid,
                'change_due' => max(0, $paid - $total),
                'notes' => $data['notes'] ?? null,
                'ordered_at' => now(),
            ]);

            foreach ($lines as [$product, $qty, $lineTotal]) {
                $order->items()->create(['product_id'=>$product->id,'product_name'=>$product->name,'quantity'=>$qty,'unit_price'=>$product->price,'line_total'=>$lineTotal]);
                $product->decrement('stock', $qty);
                foreach ($product->recipes as $recipe) {
                    if ($recipe->inventoryItem) {
                        $usedQty = (float) $recipe->qty_required * $qty;
                        $recipe->inventoryItem->decrement('stock_qty', $usedQty);
                        InventoryMovement::create(['inventory_item_id'=>$recipe->inventory_item_id,'type'=>'out','quantity'=>$usedQty,'reference'=>$order->order_no,'note'=>'Auto consumed by POS order','moved_at'=>now()]);
                    }
                }
            }

            return $order;
        });

        return redirect()->route('orders.receipt', $order)->with('success', 'Order completed and receipt is ready.');
    }

    public function show(Order $order): View
    {
        return view('orders.show', ['order' => $order->load(['items','user','staff'])]);
    }

    public function receipt(Order $order): View
    {
        return view('orders.receipt', ['order' => $order->load(['items','user','staff'])]);
    }
}
