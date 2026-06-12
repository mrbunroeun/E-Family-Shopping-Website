<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Helper to check role
    public function isAdmin() { return $this->role === 'admin'; }
    public function isSeller() { return $this->role === 'seller'; }
    public function isUser() { return $this->role === 'user'; }

    public function vendor()
{
    return $this->hasOne(Vendor::class);
}
public function vendors()
{
    return $this->hasMany(VendorRequest::class);
}


}

