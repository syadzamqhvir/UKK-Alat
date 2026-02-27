<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';

    protected $fillable = [
        'role_id',
        'nama',
        'username',
        'password'
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
