<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toy extends Model
{
    protected $fillable = [
        'nama',
        'category_id',
        'deskripsi',
        'harga_sewa',
        'stok',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function packages()
    {
        return $this->belongsToMany(RentalPackage::class, 'package_toy')->withPivot('quantity')->withTimestamps();
    }
}
