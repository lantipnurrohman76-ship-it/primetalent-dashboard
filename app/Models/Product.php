<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'kol_id',
        'product_name',
        'price',
        'category',
        'status'
    ];

    public function kol()
    {
        return $this->belongsTo(User::class, 'kol_id');
    }
}
