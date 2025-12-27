<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateApproval extends Model
{
    protected $table = 'affiliate_approvals';

    protected $fillable = [
        'talent_id',
        'kol_id',
        'product_id',
        'status',
    ];

    public function talent()
    {
        return $this->belongsTo(User::class, 'talent_id');
    }

    public function kol()
    {
        return $this->belongsTo(User::class, 'kol_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
