<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $table = 'recommendations';

    protected $fillable = [
        'kol_id',
        'talent_id',
        'product_id',
    ];

    public function kol()
    {
        return $this->belongsTo(User::class, 'kol_id');
    }

    public function talent()
    {
        return $this->belongsTo(User::class, 'talent_id');
    }

    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id');
    }
}
