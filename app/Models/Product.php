<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Product extends Model
{
    protected $fillable = ['supplier_id','name','sku','category','description','price','cost','stock','reorder_level','is_active'];
    protected function casts(): array { return ['price'=>'decimal:2','cost'=>'decimal:2','is_active'=>'boolean']; }
    public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class); }
    public function recipes(): HasMany { return $this->hasMany(Recipe::class); }
    public function orderItems(): HasMany { return $this->hasMany(OrderItem::class); }
}
