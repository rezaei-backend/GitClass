<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CsvFile extends Model
{
    protected $table = 'csv_files';

    protected $fillable = [
        'title',
        'path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function visitDays(): HasMany
    {
        return $this->hasMany(VisitDay::class, 'csv_file_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(CustomerRequest::class, 'csv_file_id');
    }
}
