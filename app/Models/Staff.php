<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Staff extends Model
{
    protected $fillable = ['user_id','name','role','phone','email','shift_start','shift_end','salary','status'];
    protected function casts(): array { return ['salary'=>'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function tasks(): HasMany { return $this->hasMany(StaffTask::class); }
}
