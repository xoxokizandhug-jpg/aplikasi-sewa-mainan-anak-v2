<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalPackage extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'duration_days',
    ];

    public function toys()
    {
        return $this->belongsToMany(Toy::class, 'package_toy')->withPivot('quantity')->withTimestamps();
    }
}
