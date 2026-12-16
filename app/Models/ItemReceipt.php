<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemReceipt extends Model
{
    protected $fillable = [
        'report_id',
        'security_id',
        'received_at',
        'storage_location',
        'receipt_notes',
    ];

    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function security(): BelongsTo
    {
        return $this->belongsTo(User::class, 'security_id');
    }
}
