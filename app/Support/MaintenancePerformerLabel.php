<?php

namespace App\Support;

class MaintenancePerformerLabel
{
    public static function normalize(?string $technicianType): string
    {
        $value = trim((string) $technicianType);
        $normalized = mb_strtolower($value);

        if ($value === '' || in_array($normalized, ['internal', 'internal/legacy'], true)) {
            return 'Internal';
        }

        if (in_array($normalized, ['eksternal', 'vendor eksternal'], true)) {
            return 'Vendor Eksternal';
        }

        return $value;
    }
}
