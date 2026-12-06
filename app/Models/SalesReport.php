<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SalesReport extends Model
{
    protected $fillable = ['report_date','total_orders','total_sales','total_cost','net_profit','notes'];
    protected function casts(): array { return ['report_date'=>'date','total_sales'=>'decimal:2','total_cost'=>'decimal:2','net_profit'=>'decimal:2']; }
}
