<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerRequest extends Model
{
    protected $table = 'requests';

    protected $fillable = [
        'csv_file_id',

        'phone',
        'mobile',
        'national_id',
        'first_name',
        'last_name',
        'father_name',

        // Dates are stored as strings for now
        'birth_date',
        'visit_date',

        // Images
        'national_card_image',
        'bank_receipt_image',
        'current_panel_image',

        // Address
        'address_id',

        // Other fields
        'plaque',
        'postal_code',
        'service_id',
        'current_provider',
        'current_provider_name',
        'current_days_left',
        'current_traffic_left_mb',
        'visit_period',

        // System/admin
        'submit_ip',
        'submit_user_agent',
        'status',
        'is_seen',
    ];

    protected $casts = [
        'csv_file_id' => 'integer',
        'is_seen' => 'boolean',
    ];

    public function csvFile(): BelongsTo
    {
        return $this->belongsTo(CsvFile::class, 'csv_file_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(AdminLog::class, 'request_id');
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'address_id');
    }
}
