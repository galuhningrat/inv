<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class ActivityLog extends Model
{
    use HasFactory;

    public const MODULES = [
        'requests'    => ['label' => 'Pengajuan & Pengadaan', 'icon' => '&#128221;'],
        'assets'      => ['label' => 'Manajemen Aset Fisik', 'icon' => '&#128230;'],
        'intangible'  => ['label' => 'Aset Non-Fisik', 'icon' => '&#128190;'],
        'borrowings'  => ['label' => 'Peminjaman Aset', 'icon' => '&#129309;'],
        'maintenance' => ['label' => 'Pemeliharaan & Perbaikan', 'icon' => '&#128295;'],
        'system'      => ['label' => 'Sistem & Laporan', 'icon' => '&#9881;&#65039;'],
    ];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Activity logs are immutable.'));
        static::deleting(fn () => throw new LogicException('Activity logs are immutable.'));
    }

    protected $fillable = [
        'user_id',
        'module',
        'action',
        'description',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function resolveModule(string $action, ?string $module = null): string
    {
        if ($module && array_key_exists($module, self::MODULES)) {
            return $module;
        }

        $upper = strtoupper($action);

        if (
            str_starts_with($upper, 'REQUEST_')
            || str_starts_with($upper, 'ITEM_')
            || str_starts_with($upper, 'SERVICE_')
            || str_starts_with($upper, 'PROCUREMENT_')
        ) {
            return 'requests';
        }
        if (str_starts_with($upper, 'INTANGIBLE_')) {
            return 'intangible';
        }
        if (str_starts_with($upper, 'BORROWING_')) {
            return 'borrowings';
        }
        if (str_starts_with($upper, 'MAINTENANCE_')) {
            return 'maintenance';
        }
        if (
            in_array($upper, ['CREATE', 'IMPORT', 'UPDATE', 'DELETE', 'BULK_DELETE'], true)
            || str_starts_with($upper, 'QR_')
        ) {
            return 'assets';
        }

        return 'system';
    }

    public static function record($action, $description, ?string $module = null)
    {
        if (auth()->check()) {
            $normalizedAction = strtoupper((string) $action);

            self::create([
                'user_id'     => auth()->id(),
                'module'      => self::resolveModule($normalizedAction, $module),
                'action'      => $normalizedAction,
                'description' => $description,
                'ip_address'  => request()->ip(),
            ]);
        }
    }
}