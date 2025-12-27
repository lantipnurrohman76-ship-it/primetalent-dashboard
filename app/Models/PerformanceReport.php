<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceReport extends Model
{
    protected $table = 'performance_reports';

    protected $fillable = [
        'kol_id',
        'talent_id',
        'product_id',
        'clicks',
        'commission',
        'report_date',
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
        return $this->belongsTo(Product::class, 'product_id');
    }
}
