<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitDay extends Model
{
    protected $fillable = [
        'csv_file_id',
        'label',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'csv_file_id' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function csvFile(): BelongsTo
    {
        return $this->belongsTo(CsvFile::class, 'csv_file_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForCsv(Builder $query, int $csvFileId): Builder
    {
        return $query->where('csv_file_id', $csvFileId);
    }
}
