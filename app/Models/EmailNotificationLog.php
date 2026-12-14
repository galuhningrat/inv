<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailNotificationLog extends Model
{
    protected $fillable = [
        'user_id', 'recipient_email', 'event_type', 'category', 'subject',
        'reference_type', 'reference_id', 'dedupe_key', 'status', 'attempts',
        'error_code', 'error_message', 'metadata', 'action_url', 'action_label',
        'queued_at', 'sent_at', 'failed_at',
        'queue_connection', 'queue_job_id', 'enqueue_attempts',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'queued_at' => 'datetime',
            'sent_at' => 'datetime',
            'failed_at' => 'datetime',
            'enqueue_attempts' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
