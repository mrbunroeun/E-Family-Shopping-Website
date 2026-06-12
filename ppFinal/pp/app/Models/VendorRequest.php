<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'id','user_id','store_name', 'owner_name', 'email', 'phone', 'address', 'location',
        'photos', 'delivery', 'payment', 'help', 'store_type', 'status'
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

}
