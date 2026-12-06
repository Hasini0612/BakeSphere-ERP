<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class StaffTask extends Model
{
    protected $fillable = ['staff_id','title','department','start_date','end_date','status','priority','notes'];
    protected function casts(): array { return ['start_date'=>'date','end_date'=>'date']; }
    public function staff(): BelongsTo { return $this->belongsTo(Staff::class); }
}
