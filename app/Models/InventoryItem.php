<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class InventoryItem extends Model
{
    protected $fillable = ['supplier_id','name','sku','unit','stock_qty','reorder_level','unit_cost','expiry_date','status'];
    protected function casts(): array { return ['stock_qty'=>'decimal:3','reorder_level'=>'decimal:3','unit_cost'=>'decimal:2','expiry_date'=>'date']; }
    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
    public function recipes(): HasMany { return $this->hasMany(Recipe::class); }
    public function movements(): HasMany { return $this->hasMany(InventoryMovement::class); }
    public function getIsLowAttribute(): bool { return (float)$this->stock_qty <= (float)$this->reorder_level; }
}
