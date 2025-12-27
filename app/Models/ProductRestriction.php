<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRestriction extends Model
{
    protected $table = 'product_restrictions';

    protected $fillable = [
        'kol_id',
        'product_id',
        'is_allowed',
    ];

    public function kol()
    {
        return $this->belongsTo(User::class, 'kol_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
