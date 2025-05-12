<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_id',
        'description',
        'budget',
        'status',
        'accepted_by_vendor_id',
        'order_id'
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function acceptedVendor()
    {
        return $this->belongsTo(User::class, 'accepted_by_vendor_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
     public function order()
    {
        return $this->belongsTo(Order::class);
    }


}
