<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Recipe extends Model
{
    protected $fillable = ['product_id','inventory_item_id','qty_required','unit'];
    protected function casts(): array { return ['qty_required'=>'decimal:3']; }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function inventoryItem(): BelongsTo { return $this->belongsTo(InventoryItem::class); }
}
