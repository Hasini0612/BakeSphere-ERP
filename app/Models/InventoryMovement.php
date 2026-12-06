<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class InventoryMovement extends Model
{
    protected $fillable = ['inventory_item_id','type','quantity','reference','note','moved_at'];
    protected function casts(): array { return ['quantity'=>'decimal:3','moved_at'=>'datetime']; }
    public function inventoryItem(): BelongsTo { return $this->belongsTo(InventoryItem::class); }
}
