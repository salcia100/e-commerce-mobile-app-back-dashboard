<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $table = 'cart';
    protected $fillable = ['user_id', 'product_id', 'quantity','price'];

    protected $casts=['price'=> 'double'];

    //Defines a relationship between the Cart and User models, this means: Each cart entry belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //Defines a relationship between the Cart and product models, this means: Each cart entry (row) represents one product in the user’s cart.

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
