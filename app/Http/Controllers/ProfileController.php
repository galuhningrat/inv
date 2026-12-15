<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

        try {
            $user->forceFill([
                'name' => $validated['name'],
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
            ->with('success', 'Informasi profil berhasil diperbarui.');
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
}
