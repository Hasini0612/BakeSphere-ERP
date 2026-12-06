<?php
namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        $items = InventoryItem::with('supplier')->orderBy('stock_qty')->paginate(12);
        return view('inventory.index', compact('items'));
    }
    public function create(): View
    {
        return view('inventory.form', ['item' => new InventoryItem(), 'suppliers' => Supplier::orderBy('name')->get()]);
    }
    public function store(Request $request): RedirectResponse
    {
        $item = InventoryItem::create($this->validated($request));
        InventoryMovement::create(['inventory_item_id'=>$item->id,'type'=>'in','quantity'=>$item->stock_qty,'reference'=>'Initial Stock','note'=>'Opening balance','moved_at'=>now()]);
        return redirect()->route('inventory.index')->with('success', 'Inventory item created.');
    }
    public function edit(InventoryItem $inventory): View
    {
        return view('inventory.form', ['item' => $inventory, 'suppliers' => Supplier::orderBy('name')->get()]);
    }
    public function update(Request $request, InventoryItem $inventory): RedirectResponse
    {
        $before = (float) $inventory->stock_qty;
        $inventory->update($this->validated($request));
        $after = (float) $inventory->stock_qty;
        if ($before !== $after) {
            InventoryMovement::create(['inventory_item_id'=>$inventory->id,'type'=>$after>$before?'in':'adjust','quantity'=>abs($after-$before),'reference'=>'Manual Update','note'=>'Stock adjusted from inventory screen','moved_at'=>now()]);
        }
        return redirect()->route('inventory.index')->with('success', 'Inventory item updated.');
    }
    public function destroy(InventoryItem $inventory): RedirectResponse
    {
        $inventory->delete();
        return back()->with('success', 'Inventory item removed.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'supplier_id' => ['nullable','exists:suppliers,id'],
            'name' => ['required','string','max:120'],
            'sku' => ['required','string','max:60'],
            'unit' => ['required','string','max:20'],
            'stock_qty' => ['required','numeric','min:0'],
            'reorder_level' => ['required','numeric','min:0'],
            'unit_cost' => ['required','numeric','min:0'],
            'expiry_date' => ['nullable','date'],
            'status' => ['required','in:active,hold,expired'],
        ]);
    }
}
