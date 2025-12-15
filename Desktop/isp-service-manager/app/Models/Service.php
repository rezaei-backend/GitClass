<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'payment_type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        // price چون VARCHAR شده، cast عددی نذار
    ];

    public const PAYMENT_PREPAID  = 'prepaid';
    public const PAYMENT_POSTPAID = 'postpaid';
    public const PAYMENT_RECEIPT  = 'receipt';

    public static function paymentTypes(): array
    {
        return [
            self::PAYMENT_PREPAID  => 'پیش پرداخت',
            self::PAYMENT_POSTPAID => 'پس پرداخت',
            self::PAYMENT_RECEIPT  => 'فیشی / واریزی',
        ];
    }

    public function requests()
    {
        return $this->hasMany(CustomerRequest::class, 'service_id');
    }
}
