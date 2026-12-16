<?php

namespace App\Support;

use App\Models\QrCode;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QrScanToken
{
    public static function issue(): string
    {
        return rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
    }

    public static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    public static function assign(QrCode $qrCode, ?string $token = null): string
    {
        $token ??= self::issue();
        $qrCode->scan_token_hash = self::hash($token);
        $qrCode->scan_token_ciphertext = Crypt::encryptString($token);
        $qrCode->token_rotated_at = now();

        return $token;
    }

    public static function rotate(QrCode $qrCode): string
    {
        return DB::transaction(function () use ($qrCode): string {
            $locked = QrCode::withTrashed()->lockForUpdate()->findOrFail($qrCode->getKey());
            if ($locked->status !== 'Aktif' || $locked->trashed()) {
                throw ValidationException::withMessages(['qrCode' => 'Token hanya dapat dibuat untuk QR aktif.']);
            }

            $token = self::assign($locked);
            $locked->save();
            $qrCode->setRawAttributes($locked->getAttributes(), true);

            return $token;
        });
    }

    public static function url(QrCode $qrCode): string
    {
        abort_unless(
            $qrCode->status === 'Aktif'
                && ! $qrCode->trashed()
                && $qrCode->scan_token_ciphertext
                && $qrCode->asset()->exists(),
            404
        );

        try {
            $plainToken = Crypt::decryptString($qrCode->scan_token_ciphertext);
        } catch (DecryptException) {
            $plainToken = self::rotate($qrCode);
        }

        return route('qrcodes.scan', ['token' => $plainToken]);
    }

    public static function revoke(QrCode $qrCode): void
    {
        $qrCode->forceFill([
            'scan_token_hash' => null,
            'scan_token_ciphertext' => null,
            'token_rotated_at' => now(),
        ])->save();
    }
}
