<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $table = 'invitations';

    protected $fillable = [
        'kol_id',
        'talent_user_id',
        'invited_email',
        'invited_token',
        'status',
    ];

    public function kol()
    {
        return $this->belongsTo(User::class, 'kol_id');
    }

    public function talent_users()
    {
        return $this->belongsTo(User::class, 'talent_user_id');
    }
}
