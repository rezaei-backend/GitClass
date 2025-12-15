<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = [
        'username',
        'password',
        'full_name',
        'email',
        'is_active',
        'last_login_at',
        'last_logout_at',
    ];

    protected $hidden = [
        'password',
    ];

    public function logs()
    {
        return $this->hasMany(AdminLog::class);
    }
}
