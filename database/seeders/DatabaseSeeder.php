<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\StaffTask;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demoPassword = config('app.demo_account_password');
        if (!is_string($demoPassword) || strlen($demoPassword) < 12) {
            throw new RuntimeException('Set DEMO_ACCOUNT_PASSWORD to at least 12 characters before running the demo seeder.');
        }

        $admin = User::updateOrCreate(['email'=>'admin@bakesphere.test'], ['name'=>'ERP Admin', 'password'=>Hash::make($demoPassword), 'role'=>'admin', 'phone'=>'0000000000', 'status'=>'active']);
        User::updateOrCreate(['email'=>'cashier@bakesphere.test'], ['name'=>'Front Counter Cashier', 'password'=>Hash::make($demoPassword), 'role'=>'cashier', 'phone'=>'0000000000', 'status'=>'active']);
        User::updateOrCreate(['email'=>'staff@bakesphere.test'], ['name'=>'Bakery Production Staff', 'password'=>Hash::make($demoPassword), 'role'=>'staff', 'phone'=>'0000000000', 'status'=>'active']);

        $suppliers = collect([
            ['name'=>'Golden Flour Distributors','contact_person'=>'Flour Supplier Contact','phone'=>'0000000000','email'=>'flour@golden.test','address'=>'Colombo, Sri Lanka','status'=>'active'],
            ['name'=>'Sweet World Ingredients','contact_person'=>'Ingredients Supplier Contact','phone'=>'0000000000','email'=>'sales@sweetworld.test','address'=>'Kandy, Sri Lanka','status'=>'active'],
            ['name'=>'Fresh Dairy Lanka','contact_person'=>'Dairy Supplier Contact','phone'=>'0000000000','email'=>'orders@freshdairy.test','address'=>'Nuwara Eliya, Sri Lanka','status'=>'active'],
        ])->map(fn($s) => Supplier::create($s));

        $flour = InventoryItem::create(['supplier_id'=>$suppliers[0]->id,'name'=>'Premium Wheat Flour','sku'=>'ING-FLOUR','unit'=>'kg','stock_qty'=>80,'reorder_level'=>25,'unit_cost'=>320,'expiry_date'=>now()->addMonths(6),'status'=>'active']);
        $sugar = InventoryItem::create(['supplier_id'=>$suppliers[1]->id,'name'=>'Fine White Sugar','sku'=>'ING-SUGAR','unit'=>'kg','stock_qty'=>55,'reorder_level'=>20,'unit_cost'=>280,'expiry_date'=>now()->addMonths(12),'status'=>'active']);
        $butter = InventoryItem::create(['supplier_id'=>$suppliers[2]->id,'name'=>'Unsalted Butter','sku'=>'ING-BUTTER','unit'=>'kg','stock_qty'=>18,'reorder_level'=>10,'unit_cost'=>1850,'expiry_date'=>now()->addMonths(2),'status'=>'active']);
        $choco = InventoryItem::create(['supplier_id'=>$suppliers[1]->id,'name'=>'Dark Chocolate Chips','sku'=>'ING-CHOCO','unit'=>'kg','stock_qty'=>12,'reorder_level'=>8,'unit_cost'=>2300,'expiry_date'=>now()->addMonths(8),'status'=>'active']);
        $eggs = InventoryItem::create(['supplier_id'=>$suppliers[2]->id,'name'=>'Eggs','sku'=>'ING-EGGS','unit'=>'pcs','stock_qty'=>150,'reorder_level'=>60,'unit_cost'=>55,'expiry_date'=>now()->addWeeks(3),'status'=>'active']);

        $products = collect([
            ['name'=>'Chocolate Truffle Cake','sku'=>'PRD-CAKE-001','category'=>'Cakes','description'=>'Rich chocolate cake for celebrations.','price'=>3200,'cost'=>1850,'stock'=>18,'reorder_level'=>5,'supplier_id'=>$suppliers[1]->id],
            ['name'=>'Butter Croissant','sku'=>'PRD-PASTRY-002','category'=>'Pastries','description'=>'Golden flaky croissant baked fresh.','price'=>380,'cost'=>190,'stock'=>45,'reorder_level'=>15,'supplier_id'=>$suppliers[2]->id],
            ['name'=>'Milk Bread Loaf','sku'=>'PRD-BREAD-003','category'=>'Bread','description'=>'Soft daily bread loaf.','price'=>520,'cost'=>260,'stock'=>35,'reorder_level'=>12,'supplier_id'=>$suppliers[0]->id],
            ['name'=>'Cupcake Box 6','sku'=>'PRD-CUP-004','category'=>'Cupcakes','description'=>'Assorted cupcakes pack.','price'=>1450,'cost'=>780,'stock'=>22,'reorder_level'=>8,'supplier_id'=>$suppliers[1]->id],
            ['name'=>'Cheese Bun','sku'=>'PRD-BUN-005','category'=>'Buns','description'=>'Soft bun with cheese filling.','price'=>250,'cost'=>120,'stock'=>60,'reorder_level'=>20,'supplier_id'=>$suppliers[0]->id],
        ])->map(fn($p) => Product::create($p + ['is_active'=>true]));

        Recipe::create(['product_id'=>$products[0]->id,'inventory_item_id'=>$flour->id,'qty_required'=>0.35,'unit'=>'kg']);
        Recipe::create(['product_id'=>$products[0]->id,'inventory_item_id'=>$sugar->id,'qty_required'=>0.20,'unit'=>'kg']);
        Recipe::create(['product_id'=>$products[0]->id,'inventory_item_id'=>$choco->id,'qty_required'=>0.22,'unit'=>'kg']);
        Recipe::create(['product_id'=>$products[1]->id,'inventory_item_id'=>$flour->id,'qty_required'=>0.08,'unit'=>'kg']);
        Recipe::create(['product_id'=>$products[1]->id,'inventory_item_id'=>$butter->id,'qty_required'=>0.04,'unit'=>'kg']);
        Recipe::create(['product_id'=>$products[2]->id,'inventory_item_id'=>$flour->id,'qty_required'=>0.45,'unit'=>'kg']);
        Recipe::create(['product_id'=>$products[3]->id,'inventory_item_id'=>$eggs->id,'qty_required'=>2,'unit'=>'pcs']);

        $staff = collect([
            ['name'=>'Demo Production Supervisor','role'=>'Production Supervisor','phone'=>'0000000000','email'=>'supervisor@bakesphere.test','shift_start'=>'07:00','shift_end'=>'15:00','salary'=>85000,'status'=>'active'],
            ['name'=>'Demo Cashier','role'=>'Cashier','phone'=>'0000000000','email'=>'cashier2@bakesphere.test','shift_start'=>'09:00','shift_end'=>'18:00','salary'=>65000,'status'=>'active'],
            ['name'=>'Demo Cake Decorator','role'=>'Decorator','phone'=>'0000000000','email'=>'decor@bakesphere.test','shift_start'=>'08:00','shift_end'=>'16:00','salary'=>72000,'status'=>'active'],
        ])->map(fn($s) => Staff::create($s));

        StaffTask::create(['staff_id'=>$staff[0]->id,'title'=>'Morning bread production','department'=>'Production','start_date'=>now()->subDay(),'end_date'=>now()->addDays(2),'status'=>'in_progress','priority'=>'high','notes'=>'Prepare bread and buns batch.']);
        StaffTask::create(['staff_id'=>$staff[2]->id,'title'=>'Birthday cake decoration','department'=>'Cake Studio','start_date'=>now(),'end_date'=>now()->addDays(3),'status'=>'planned','priority'=>'medium','notes'=>'Custom orders.']);
        StaffTask::create(['staff_id'=>$staff[1]->id,'title'=>'Counter billing duty','department'=>'Sales','start_date'=>now()->addDay(),'end_date'=>now()->addDays(5),'status'=>'planned','priority'=>'medium','notes'=>'POS counter.']);

        for ($i = 9; $i >= 0; $i--) {
            $order = Order::create([
                'order_no'=>'BS-DEMO-'.now()->subDays($i)->format('Ymd').'-'.random_int(100,999),
                'user_id'=>$admin->id,'staff_id'=>$staff[1]->id,'customer_name'=>'Walk-in Customer','status'=>'completed','payment_method'=>'cash',
                'subtotal'=>0,'discount'=>0,'tax'=>0,'total'=>0,'paid_amount'=>0,'change_due'=>0,'ordered_at'=>now()->subDays($i)->setTime(random_int(9,18), random_int(0,59)),
            ]);
            $product = $products[$i % $products->count()]; $qty = random_int(1,4); $line = $qty * $product->price;
            $order->items()->create(['product_id'=>$product->id,'product_name'=>$product->name,'quantity'=>$qty,'unit_price'=>$product->price,'line_total'=>$line]);
            $order->update(['subtotal'=>$line,'total'=>$line,'paid_amount'=>$line,'change_due'=>0]);
        }

        foreach ([
            ['key'=>'shop_name','value'=>'BakeSphere Pastry House','group'=>'business'],
            ['key'=>'theme','value'=>'dark','group'=>'appearance'],
            ['key'=>'brand_color','value'=>'#e85d04','group'=>'appearance'],
            ['key'=>'accent_color','value'=>'#ffba08','group'=>'appearance'],
            ['key'=>'text_style','value'=>'Inter','group'=>'appearance'],
            ['key'=>'brightness','value'=>'100','group'=>'appearance'],
            ['key'=>'receipt_width','value'=>'80mm','group'=>'business'],
            ['key'=>'currency','value'=>'LKR','group'=>'business'],
        ] as $setting) { Setting::updateOrCreate(['key'=>$setting['key']], $setting); }
    }
}
