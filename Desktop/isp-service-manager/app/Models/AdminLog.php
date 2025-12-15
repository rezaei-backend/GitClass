<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminLog extends Model
{
    public $timestamps = false; // فقط created_at داریم

    protected $fillable = [
        'admin_id',
        'request_id',
        'action_type',
        'description',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function request()
    {
        return $this->belongsTo(CustomerRequest::class, 'request_id');
    }
}
