<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['order_number','customer_name','email','phone','city','address','payment_method','payment_status','subtotal','shipping','total','notes'];
    protected $casts = ['subtotal'=>'decimal:2','shipping'=>'decimal:2','total'=>'decimal:2'];
    public function items() { return $this->hasMany(OrderItem::class); }
}
