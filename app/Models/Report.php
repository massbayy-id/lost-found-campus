<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'report_type',
        'item_name',
        'description',
        'location',
        'event_date',
        'photo_path',
        'contact_name',
        'contact_info',
        'status',
        'matched_report_id',
        'matched_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'matched_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function matchedReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'matched_report_id');
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(ItemReceipt::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(ItemClaim::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(StatusLog::class);
    }
}