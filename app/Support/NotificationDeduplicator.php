<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class NotificationDeduplicator
{
    /** @return 'sent'|'duplicate' */
    public function send(Model $recipient, Notification $notification, string $dedupeKey): string
    {
        $lock = Cache::store('database')->lock('notification-dedupe:'.hash('sha256', $dedupeKey), 120);

        return $lock->block(10, function () use ($recipient, $notification, $dedupeKey): string {
            if ($this->alreadySent($recipient, $dedupeKey)) {
                return 'duplicate';
            }

            $notification->dedupeKey = $dedupeKey;
            $recipient->notify($notification);

            return 'sent';
        });
    }

    private function alreadySent(Model $recipient, string $dedupeKey): bool
    {
        $query = DB::table('notifications')
            ->where('notifiable_type', $recipient->getMorphClass())
            ->where('notifiable_id', $recipient->getKey());

        $driver = DB::connection()->getDriverName();

        if ($driver === 'pgsql') {
            return $query->whereRaw("data::jsonb ->> 'dedupe_key' = ?", [$dedupeKey])->exists();
        }

        if ($driver === 'mysql') {
            return $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.dedupe_key')) = ?", [$dedupeKey])->exists();
        }

        if ($driver === 'sqlite') {
            return $query->whereRaw("json_extract(data, '$.dedupe_key') = ?", [$dedupeKey])->exists();
        }

        return $query->pluck('data')->contains(function ($data) use ($dedupeKey): bool {
            return (json_decode($data, true)['dedupe_key'] ?? null) === $dedupeKey;
        });
    }
}
