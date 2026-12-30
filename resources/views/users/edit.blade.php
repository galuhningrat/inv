@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
    <div class="data-table-container">
        <div class="table-header">
            <div class="sinadas-title-with-back">
                <x-back-button :href="route('users.index')" title="Kembali" />
                <h3 class="table-title" style="margin: 0;">Edit Pengguna: {{ $user->name }}</h3>
            </div>
        </div>
        <div class="usr-form-body">
            <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nama Lengkap <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="name" name="name"
                            class="form-control @error('name') error @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="username">Username <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="username" name="username"
                            class="form-control @error('username') error @enderror" value="{{ old('username', $user->username) }}" required>
                        @error('username')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email <span style="color: #dc2626;">*</span></label>
                        <input type="email" id="email" name="email"
                            class="form-control @error('email') error @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="level">Jabatan / Level <span style="color: #dc2626;">*</span></label>
                        <select id="level" name="level" class="form-control @error('level') error @enderror" required>
                            <option value="">Pilih Level</option>
                            @foreach ($levels as $lvl)
                                <option value="{{ $lvl }}" {{ old('level', $user->level) === $lvl ? 'selected' : '' }}>
                                    {{ $lvl }}
                                </option>
                            @endforeach
                        </select>
                        @error('level')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="unit_id" id="unitFieldLabel">Unit Kerja / Homebase</label>
                        <select id="unit_id" name="unit_id" class="form-control @error('unit_id') error @enderror">
                            <option value="">-- Tidak ditentukan (Global) --</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" data-category="{{ $unit->category }}" data-name="{{ $unit->name }}"
                                    {{ old('unit_id', $user->unit_id) == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->category }}: {{ $unit->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="form-text" id="unitFieldHint">Unit tempat pengguna bernaung.</small>
                        @error('unit_id')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group" id="rombelFieldGroup" style="display: none;">
                        <label for="rombel">Rombel / Kelas <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="rombel" name="rombel"
                            class="form-control @error('rombel') error @enderror" value="{{ old('rombel', $user->rombel) }}"
                            placeholder="Contoh: TI-2023A / TE-2024B">
                        <small class="form-text">Otomatis tampil ke Kalab &amp; Aslab saat peminjaman lab.</small>
                        @error('rombel')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="status">Status Akun <span style="color: #dc2626;">*</span></label>
                        <select id="status" name="status" class="form-control @error('status') error @enderror" required>
                            <option value="Aktif" {{ old('status', $user->status) === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ old('status', $user->status) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Password Baru (opsional)</label>
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') error @enderror">
                        @error('password')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="usr-avatar-row">
                    <div id="avatarPreview">
                        @if ($user->avatar)
                            <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}"
                                style="width: 52px; height: 52px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary-color);">
                        @endif
                    </div>
                    <div style="flex: 1; min-width: 220px;">
                        <label for="avatar">Foto Profil (Upload baru untuk mengganti, maks. 2MB)</label>
                        <input type="file" id="avatar" name="avatar" class="form-control" accept="image/*" onchange="previewAvatar(this)">
                        @error('avatar')
                            <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="btn-group" style="margin-top: 1.25rem; display: flex; gap: 0.75rem; justify-content: flex-end;">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Pengguna</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('styles')
<style>
    .usr-form-body {
        padding: 1.25rem 1.5rem;
    }
    .usr-form-body .form-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
        align-items: end;
        margin-bottom: 0.8rem;
    }
    .usr-form-body .form-row.usr-row-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .usr-form-body .form-group {
        margin-bottom: 0;
        min-width: 0;
    }
    .usr-form-body label {
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 0.3rem;
        display: block;
    }
    .usr-form-body .form-text {
        display: block;
        margin-top: 0.28rem;
        color: var(--text-secondary);
        font-size: 0.76rem;
        line-height: 1.35;
    }
    .usr-avatar-row {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        flex-wrap: wrap;
        margin-top: 0.75rem;
        padding: 0.75rem 0.9rem;
        border: 1px dashed var(--border-color);
        border-radius: 10px;
        background: var(--light-bg);
    }
    @media screen and (max-width: 960px) {
        .usr-form-body {
            padding: 1rem 1.1rem;
        }
        .usr-form-body .form-row,
        .usr-form-body .form-row.usr-row-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.7rem;
        }
    }
    @media screen and (max-width: 600px) {
        .usr-form-body {
            padding: 0.85rem 0.9rem;
        }
        .usr-form-body .form-row,
        .usr-form-body .form-row.usr-row-2 {
            grid-template-columns: 1fr;
            gap: 0.65rem;
        }
        .usr-form-body .btn-group {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 0.55rem !important;
            width: 100% !important;
        }
        .usr-form-body .btn-group .btn {
            width: 100% !important;
            justify-content: center !important;
            margin: 0 !important;
        }
    }
</style>
@endpush
@push('scripts')
<script>
    function previewAvatar(input) {
        const preview = document.getElementById('avatarPreview');
        if (!preview) return;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width: 52px; height: 52px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary-color);">`;
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
        }
    }

    function syncRoleProdiRombel() {
        const levelSel = document.getElementById('level');
        const unitSel = document.getElementById('unit_id');
        const unitLabel = document.getElementById('unitFieldLabel');
        const unitHint = document.getElementById('unitFieldHint');
        const rombelGroup = document.getElementById('rombelFieldGroup');
        const rombelInput = document.getElementById('rombel');
        if (!levelSel || !unitSel) return;

        if (!unitSel._allUnitOptions) {
            unitSel._allUnitOptions = Array.from(unitSel.options)
                .slice(1)
                .map(o => ({
                    value: o.value,
                    text: o.textContent.trim(),
                    category: String(o.dataset.category || '').toLowerCase(),
                    name: String(o.dataset.name || '').toLowerCase()
                }));
        }

        const isMahasiswa = levelSel.value === 'Mahasiswa';
        const prevUnitVal = unitSel.value;

        const existingWrap = unitSel.nextElementSibling;
        if (existingWrap && existingWrap.classList.contains('ss-wrapper')) {
            existingWrap.remove();
            unitSel.style.display = '';
        }

        if (isMahasiswa) {
            if (unitLabel) unitLabel.innerHTML = 'Program Studi <span style="color: #dc2626;">*</span>';
            if (unitHint) unitHint.textContent = 'Pilih Program Studi asal mahasiswa.';
            if (rombelGroup) rombelGroup.style.display = '';
            if (rombelInput) rombelInput.setAttribute('required', 'required');
            unitSel.setAttribute('required', 'required');

            const prodiList = unitSel._allUnitOptions.filter(u =>
                !u.category.includes('non-akademik') && (
                    u.category.includes('program studi') ||
                    u.category.includes('prodi') ||
                    u.name.includes('teknik informatika') ||
                    u.name.includes('teknik elektro') ||
                    u.name.includes('teknik mesin')
                )
            );

            const sourceList = prodiList.length > 0 ? prodiList : unitSel._allUnitOptions;
            unitSel.innerHTML = '<option value="">-- Pilih Program Studi --</option>';
            sourceList.forEach(u => {
                const opt = document.createElement('option');
                opt.value = u.value;
                opt.textContent = u.text.replace(/^Unit Akademik \(Program Studi\):\s*/i, '').replace(/^(Akademik|Program Studi|Prodi):\s*/i, '');
                opt.dataset.category = u.category;
                opt.dataset.name = u.name;
                if (u.value === prevUnitVal) opt.selected = true;
                unitSel.appendChild(opt);
            });
        } else {
            if (unitLabel) unitLabel.textContent = 'Unit Kerja / Homebase';
            if (unitHint) unitHint.textContent = 'Unit tempat pengguna bernaung (opsional untuk role global).';
            if (rombelGroup) rombelGroup.style.display = 'none';
            if (rombelInput) rombelInput.removeAttribute('required');
            unitSel.removeAttribute('required');

            unitSel.innerHTML = '<option value="">-- Tidak ditentukan (Global) --</option>';
            unitSel._allUnitOptions.forEach(u => {
                const opt = document.createElement('option');
                opt.value = u.value;
                opt.textContent = u.text;
                opt.dataset.category = u.category;
                opt.dataset.name = u.name;
                if (u.value === prevUnitVal) opt.selected = true;
                unitSel.appendChild(opt);
            });
        }

        if (typeof window.initSearchableSelects === 'function') {
            window.initSearchableSelects(unitSel.parentElement);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const levelSel = document.getElementById('level');
        if (levelSel) {
            levelSel.addEventListener('change', syncRoleProdiRombel);
            syncRoleProdiRombel();
        }
    });
</script>
@endpush