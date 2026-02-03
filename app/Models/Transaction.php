<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'toy_id',
        'order_id',
        'tanggal_sewa',
        'tanggal_kembali',
        'due_date',
        'condition',
        'penalty_amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toy()
    {
        return $this->belongsTo(Toy::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
