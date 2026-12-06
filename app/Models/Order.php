<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Order extends Model
{
    protected $fillable = ['order_no','user_id','staff_id','customer_name','customer_phone','status','payment_method','subtotal','discount','tax','total','paid_amount','change_due','notes','ordered_at'];
    protected function casts(): array { return ['subtotal'=>'decimal:2','discount'=>'decimal:2','tax'=>'decimal:2','total'=>'decimal:2','paid_amount'=>'decimal:2','change_due'=>'decimal:2','ordered_at'=>'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function staff(): BelongsTo { return $this->belongsTo(Staff::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
}
