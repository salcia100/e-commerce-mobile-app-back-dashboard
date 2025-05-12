<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'total_price','name','phone', 'status', 'payment_id', 'shipping_address','total_quantity','payment_method'];

    public function orderItem()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function customOrder()
    {
        return $this->hasOne(CustomOrder::class);
    }


}
