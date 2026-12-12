<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'code', 'name', 'category', 'price', 'image', 'description', 'min_order', 'is_active'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'menu_id');
    }
}