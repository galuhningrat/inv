<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'username',
        'identity_number',
        'phone',
        'email',
        'password',
        'level',
        'avatar',
        'signature_path',
        'status',
        'unit_id',
        'rombel',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_notifications_enabled' => 'boolean',
            'email_notification_preferences' => 'array',
            'password' => 'hashed',
        ];
    }

    public function wantsEmailNotification(string $category): bool
    {
        if (! in_array($category, config('email_notifications.categories', []), true)
            || $this->status !== 'Aktif'
            || ! filter_var($this->email, FILTER_VALIDATE_EMAIL)
            || $this->email_verified_at === null
            || $this->email_notifications_enabled !== true) {
            return false;
        }

        $preferences = $this->email_notification_preferences ?? [];
        $enabled = $preferences[$category]
            ?? config('email_notifications.preferences_defaults.'.$category, false);

        return $enabled === true;
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
                    return Storage::url($this->avatar);
                }

                return asset('assets/admin.png');
            },
        );
    }

    protected function signatureUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->signature_path && Storage::disk('public')->exists($this->signature_path)) {
                    return Storage::url($this->signature_path);
                }

                return null;
            },
        );
    }
    public function assetRequests()
    {
        return $this->hasMany(AssetRequest::class, 'requester_id');
    }

    public function approvedRequests()
    {
        return $this->hasMany(AssetRequest::class, 'approved_by');
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class, 'recorded_by');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function roleDisplayLabel(): string
    {
        if ($this->level === 'Sarpras' && $this->unit) {
            return 'Sarpras (' . $this->unit->name . ')';
        }

        return (string) ($this->level ?? '-');
    }

    public function isSarprasProcurement(): bool
    {
        if ($this->level !== 'Sarpras') {
            return false;
        }
        $unit = $this->unit;
        if (! $unit) {
            return true;
        }
        $haystack = strtolower(($unit->name ?? '') . ' ' . ($unit->asset_id_code ?? ''));
        return str_contains($haystack, 'pengadaan') || str_contains($haystack, 'perencanaan') || str_contains($haystack, 'procurement') || str_contains($haystack, 'prg');
    }

    public function isSarprasInventory(): bool
    {
        if ($this->level !== 'Sarpras') {
            return false;
        }
        $unit = $this->unit;
        if (! $unit) {
            return true;
        }
        $haystack = strtolower(($unit->name ?? '') . ' ' . ($unit->asset_id_code ?? ''));
        return str_contains($haystack, 'inventarisasi') || str_contains($haystack, 'pergudangan') || str_contains($haystack, 'aset') || str_contains($haystack, 'inv');
    }

    public function isSarprasMaintenance(): bool
    {
        if ($this->level !== 'Sarpras') {
            return false;
        }
        $unit = $this->unit;
        if (! $unit) {
            return true;
        }
        $haystack = strtolower(($unit->name ?? '') . ' ' . ($unit->asset_id_code ?? ''));
        return str_contains($haystack, 'pemeliharaan') || str_contains($haystack, 'perbaikan') || str_contains($haystack, 'maintenance') || str_contains($haystack, 'mnt');
    }
}
