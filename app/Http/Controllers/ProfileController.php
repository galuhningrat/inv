<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $this->authorize('viewOwnProfile', $user);

        return view('profile.show', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->authorize('updateOwnProfile', $user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'identity_number' => ['nullable', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        $newAvatarPath = null;
        $oldAvatarPath = $user->avatar;
        if ($request->hasFile('avatar')) {
            $newAvatarPath = $request->file('avatar')->store('avatars', 'public');
            if (! $newAvatarPath) {
                throw ValidationException::withMessages(['avatar' => 'Foto profil gagal disimpan. Silakan coba kembali.']);
            }
        }

        $emailChanged = strcasecmp((string) $user->email, (string) $validated['email']) !== 0;

        try {
            $user->forceFill([
                'name' => $validated['name'],
                'identity_number' => $validated['identity_number'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'],
                ...($emailChanged ? ['email_verified_at' => null] : []),
                ...($newAvatarPath ? ['avatar' => $newAvatarPath] : []),
            ])->save();
        } catch (Throwable $exception) {
            if ($newAvatarPath) {
                Storage::disk('public')->delete($newAvatarPath);
            }

            throw $exception;
        }

        if ($newAvatarPath && $oldAvatarPath && $oldAvatarPath !== $newAvatarPath) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return redirect()->route('profile.show', ['section' => 'identity'])
            ->with('success', 'Informasi profil berhasil diperbarui dan otomatis menjadi data bawaan pada formulir peminjaman.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->authorize('updateOwnProfile', $user);

        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', 'min:6', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $user->forceFill(['password' => $validated['password']])->save();

        return redirect()->route('profile.show', ['section' => 'security'])
            ->with('success', 'Kata sandi berhasil diperbarui. Sesi ini tetap aktif; sesi perangkat lain tidak dicabut oleh aplikasi.');
    }

    public function updateSignature(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $this->authorize('updateOwnProfile', $user);

        $validated = $request->validate([
            'signature_data' => ['required', 'string', 'starts_with:data:image/png;base64,'],
        ], [
            'signature_data.required' => 'Silakan goreskan tanda tangan Anda terlebih dahulu sebelum menyimpan.',
            'signature_data.starts_with' => 'Format gambar tanda tangan tidak valid.',
        ]);

        $rawBase64 = substr($validated['signature_data'], strlen('data:image/png;base64,'));
        $binary = base64_decode($rawBase64, true);
        if ($binary === false || strlen($binary) < 120) {
            throw ValidationException::withMessages([
                'signature_data' => 'Goresan tanda tangan terlalu singkat atau kosong. Silakan ulangi goresan.',
            ]);
        }

        $newPath = 'signatures/sig_' . $user->id . '_' . uniqid() . '.png';
        if (! Storage::disk('public')->put($newPath, $binary)) {
            throw ValidationException::withMessages([
                'signature_data' => 'Tanda tangan gagal disimpan ke penyimpanan. Silakan coba lagi.',
            ]);
        }

        $oldPath = $user->signature_path;
        try {
            $user->forceFill(['signature_path' => $newPath])->save();
        } catch (Throwable $e) {
            Storage::disk('public')->delete($newPath);
            throw $e;
        }

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('profile.show', ['section' => 'signature'])
            ->with('success', 'Tanda tangan digital berhasil disimpan dan siap digunakan pada dokumen pengajuan.');
    }
}