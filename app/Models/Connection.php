<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Connection extends Model
{
    protected $table = 'connections';

    protected $fillable = [
        'kol_id',
        'talent_id',
        'status',
    ];

    public function kol()
    {
        return $this->belongsTo(User::class, 'kol_id');
    }

    public function talent()
    {
        return $this->belongsTo(User::class, 'talent_id');
    }
}
