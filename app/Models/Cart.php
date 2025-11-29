<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $primaryKey = 'cart_id';
    public $timestamps = false;
    
    protected $fillable = ['user_id', 'product_id', 'quantity', 'added_at'];

    protected $casts = [
        'added_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->product->price;
    }
}
