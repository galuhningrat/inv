<?php

namespace App\Http\Controllers;

use App\Mail\SinadasActionMail;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class ProfileEmailNotificationController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        return view('profile.notifications', [
            'user' => $user,
            'preferences' => $user->email_notification_preferences ?? [],
            'categories' => ['requests' => 'Pengajuan', 'borrowings' => 'Peminjaman', 'maintenances' => 'Pemeliharaan', 'intangible' => 'Aset Non-Fisik'],
            'verificationSent' => (bool) session('verification_sent', false),
        ]);
    }

    public function update(Request $request)
    {
        $allowedCategories = ['requests', 'borrowings', 'maintenances', 'intangible'];
        $submittedPreferences = $request->input('preferences', []);
        if (is_array($submittedPreferences) && array_diff(array_keys($submittedPreferences), $allowedCategories)) {
            throw ValidationException::withMessages(['preferences' => 'Kategori preferensi tidak dikenal.']);
        }
        $validated = $request->validate([
            'email_notifications_enabled' => ['sometimes', 'boolean'],
            'preferences' => ['sometimes', 'array'],
            'preferences.requests' => ['sometimes', 'boolean'],
            'preferences.borrowings' => ['sometimes', 'boolean'],
            'preferences.maintenances' => ['sometimes', 'boolean'],
            'preferences.intangible' => ['sometimes', 'boolean'],
        ]);
        $user = $request->user();
        $prefs = [];
        foreach (['requests', 'borrowings', 'maintenances', 'intangible'] as $category) {
            $prefs[$category] = (bool) ($validated['preferences'][$category] ?? false);
        }
        $user->forceFill([
            'email_notifications_enabled' => (bool) ($validated['email_notifications_enabled'] ?? false),
            'email_notification_preferences' => $prefs,
        ])->save();
        ActivityLog::record('EMAIL_PREFERENCES_UPDATED', 'Memperbarui preferensi notifikasi email.');
        return redirect()->route('profile.notifications.edit')->with('success', 'Preferensi email berhasil disimpan.');
    }

    public function sendVerification(Request $request)
    {
        /** @var User $user */
        $user = $request->user();
        if ($user->email_verified_at) {
            return back()->with('success', 'Alamat email sudah terverifikasi.');
        }
        if (! filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages(['email' => 'Alamat email akun tidak valid. Hubungi administrator.']);
        }
        if (config('mail.default') === 'log') {
            return back()->with('error', 'Pengiriman email belum dikonfigurasi. Hubungi administrator.');
        }
        $url = URL::temporarySignedRoute('email-notifications.verify', now()->addMinutes((int) config('email_notifications.verification_expiration_minutes', 60)), [
            'user' => $user->getKey(), 'hash' => sha1($user->email),
        ]);
        Mail::to($user->email)->send(new SinadasActionMail(
            recipientName: $user->name,
            title: 'Verifikasi email notifikasi',
            categoryLabel: 'Verifikasi',
            summary: 'Gunakan tautan aman untuk memverifikasi alamat email notifikasi akun SINADAS Anda.',
            actionUrl: $url,
            actionLabel: 'Verifikasi email',
            mailSubject: '[SINADAS] Verifikasi email notifikasi',
            viewName: 'emails.verify-notification-email',
            textViewName: 'emails.verify-notification-email-text',
        ));
        return back()->with('success', 'Email verifikasi telah dikirim.')->with('verification_sent', true);
    }

    public function verify(Request $request, User $user, string $hash)
    {
        abort_unless(hash_equals(sha1($user->email), $hash), 403);
        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }
        return response()->view('email-notifications.verified');
    }
}
