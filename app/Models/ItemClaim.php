<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemClaim extends Model
{
    protected $fillable = [
        'report_id',
        'security_id',
        'claimant_name',
        'student_number',
        'verification_notes',
        'handed_over_at',
        'claim_status',
    ];

    protected function casts(): array
    {
        return [
            'handed_over_at' => 'datetime',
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
