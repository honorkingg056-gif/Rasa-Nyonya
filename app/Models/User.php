<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    public function admin()
    {
        return $this->hasOne(Admin::class, 'user_id', 'id_user');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'user_id', 'id_user');
    }

    public function courier()
    {
        return $this->hasOne(Courier::class, 'user_id', 'id_user');
    }
}