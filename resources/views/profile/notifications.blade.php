@extends('layouts.app')
@section('title', 'Pengaturan Email')
@section('page-title', 'Pengaturan Email')
@section('content')
<div class="content-card" style="max-width:760px;margin:auto;padding:1.5rem">
    <h2>Notifikasi Email</h2>
    <p>Email akun: <strong>{{ $user->email }}</strong></p>
    <p>Status: <strong>{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum terverifikasi' }}</strong></p>
    @if(!$user->email_verified_at)
        <form method="POST" action="{{ route('profile.notifications.verification') }}" style="margin-bottom:1.5rem">@csrf<button class="btn btn-secondary" type="submit">{{ $verificationSent ? 'Kirim ulang email verifikasi' : 'Kirim email verifikasi' }}</button></form>
    @endif
    <form method="POST" action="{{ route('profile.notifications.update') }}">@csrf @method('PUT')
        <label style="display:block;margin:1rem 0"><input type="checkbox" name="email_notifications_enabled" value="1" @checked(old('email_notifications_enabled', $user->email_notifications_enabled))> Aktifkan notifikasi email</label>
        <fieldset style="border:1px solid #cbd5e1;padding:1rem"><legend>Preferensi kategori</legend>
            @foreach($categories as $category => $label)
                <label style="display:block;margin:.6rem 0"><input type="checkbox" name="preferences[{{ $category }}]" value="1" @checked(old('preferences.'.$category, $preferences[$category] ?? config('email_notifications.preferences_defaults.'.$category, false)))> {{ $label }}</label>
            @endforeach
        </fieldset>
        <button class="btn btn-primary" type="submit" style="margin-top:1rem">Simpan preferensi</button>
    </form>
</div>
@endsection
