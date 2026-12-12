<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    use HasFactory;

    protected $table = 'couriers';

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'vehicle',
        'pool_address',
    ];

    /**
     * Relasi ke User (Akun login)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke Pengantaran (Deliveries)
     */
    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'courier_id', 'id');
    }
}