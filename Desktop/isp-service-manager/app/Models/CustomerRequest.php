<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRequest extends Model
{
    protected $table = 'requests';

    protected $fillable = [
        'phone',
        'mobile',
        'national_id',
        'first_name',
        'last_name',
        'father_name',

        // تاریخ‌ها فعلاً شمسی و به صورت string ذخیره میشن
        'birth_date',
        'visit_date',

        // تصاویر
        'national_card_image',
        'bank_receipt_image',
        'current_panel_image',

        // آدرس جدا
        'address_id',

        // سایر فیلدها
        'plaque',
        'postal_code',
        'service_id',
        'current_provider',
        'current_provider_name',
        'current_days_left',
        'current_traffic_left_mb',
        'visit_period',

        // سیستم/ادمین
        'submit_ip',
        'submit_user_agent',
        'status',
        'is_seen',
    ];

    protected $casts = [
        'is_seen' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function logs()
    {
        return $this->hasMany(AdminLog::class, 'request_id');
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }
}
