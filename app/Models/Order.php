<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'order';
    protected $fillable = [
        'order_number',
        'user_id',
        'total_amount',
        'status',
        'transaction_id',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

        public function user()
    {
        return $this->belongsTo(User::class);
    }


}