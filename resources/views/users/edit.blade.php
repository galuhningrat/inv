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

                    <div class="form-group" id="identityFieldGroup" style="display: none;">
                        <label for="identity_number" id="identityFieldLabel">NIP / NIDN <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="identity_number" name="identity_number" class="form-control @error('identity_number') error @enderror" value="{{ old('identity_number', $user->identity_number) }}" placeholder="Contoh: 0415088901 / 198908152019031002">
                        <small class="form-text" id="identityFieldHint">Otomatis terisi pada formulir peminjaman.</small>
                        @error('identity_number')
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
                        <label for="phone">No. HP / WhatsApp <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="phone" name="phone" class="form-control @error('phone') error @enderror" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" required>
                        <small class="form-text">Wajib diisi — otomatis terisi sebagai kontak aktif pada formulir peminjaman.</small>
                        @error('phone')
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
                        <label for="phone">No. HP / WhatsApp <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="phone" name="phone" class="form-control @error('phone') error @enderror" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" required>
                        <small class="form-text">Wajib diisi — otomatis terisi sebagai kontak aktif pada formulir peminjaman.</small>
                        @error('phone')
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
        align-items: start;
        margin-bottom: 0.85rem;
    }
    .usr-form-body .form-row.usr-row-2,
    .usr-form-body .form-row.usr-row-mhs-2x2 {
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
                    id: Number(o.value),
                    value: String(o.value),
                    text: o.textContent.trim(),
                    category: String(o.dataset.category || '').toLowerCase(),
                    name: String(o.dataset.name || '').toLowerCase()
                }));
        }

        const role = String(levelSel.value || '').trim();
        const isMahasiswa = role === 'Mahasiswa';
        const isProdiOnly = ['Mahasiswa', 'Kaprodi'].includes(role);
        const isDosen = role === 'Dosen';
        const prevUnitVal = String(unitSel.value || '');

        const existingWrap = unitSel.nextElementSibling;
        if (existingWrap && existingWrap.classList.contains('ss-wrapper')) {
            existingWrap.remove();
            unitSel.style.display = '';
        }

        const identityGroup = document.getElementById('identityFieldGroup');
        const identityLabel = document.getElementById('identityFieldLabel');
        const identityInput = document.getElementById('identity_number');
        const identityHint = document.getElementById('identityFieldHint');
        const isAslabRole = role === 'Aslab';
        const showIdentityField = role !== '';

        if (identityGroup) identityGroup.style.display = showIdentityField ? '' : 'none';
        if (identityLabel && identityInput && identityHint) {
            if (isMahasiswa) {
                identityLabel.innerHTML = 'NIM ' + '<span style="color: #dc2626;">*</span>';
                identityInput.placeholder = 'Contoh: 230101001';
                identityInput.setAttribute('required', 'required');
                identityHint.textContent = 'Nomor Induk Mahasiswa (otomatis terisi pada formulir peminjaman).';
            } else if (role === 'Karyawan') {
                identityLabel.innerHTML = 'NIP / NIDN / NISN / NIK ' + '<span style="color: #dc2626;">*</span>';
                identityInput.placeholder = 'Contoh: NIP / NIDN / NISN / 16 digit NIK KTP';
                identityInput.setAttribute('required', 'required');
                identityHint.textContent = 'Diisi NIP/NIDN/NISN, atau NIK jika belum memiliki nomor induk kepegawaian. Data NIK dijaga kerahasiaannya (tidak disalahgunakan) dan wajib diisi sebagai identitas hukum yang sah untuk pertanggungjawaban serah terima serta penggunaan aset kampus.';
            } else if (isAslabRole) {
                identityLabel.innerHTML = 'NIM / NIP / NIDN';
                identityInput.placeholder = 'Opsional — Contoh: 230101001 atau NIP/NIDN';
                identityInput.removeAttribute('required');
                identityHint.textContent = 'Opsional untuk Asisten Laboratorium (boleh diisi NIM mahasiswa asisten atau NIP/NIDN).';
            } else {
                identityLabel.innerHTML = 'NIP / NIDN ' + '<span style="color: #dc2626;">*</span>';
                identityInput.placeholder = 'Contoh: 0415088901 / 198908152019031002';
                identityInput.setAttribute('required', 'required');
                identityHint.textContent = 'Nomor Induk Pegawai / NIDN (otomatis terisi pada formulir peminjaman).';
            }
        }

        // Atur kolom Rombel khusus Mahasiswa
        if (rombelGroup) {
            rombelGroup.style.display = isMahasiswa ? '' : 'none';
            const parentRow = rombelGroup.closest('.form-row');
            if (parentRow) parentRow.classList.toggle('usr-row-mhs-2x2', isMahasiswa);
        }
        if (rombelInput) {
            if (isMahasiswa) rombelInput.setAttribute('required', 'required');
            else rombelInput.removeAttribute('required');
        }

        // Pemetaan ID unit persis sesuai struktur organisasi STTI Cirebon
        const ROLE_UNIT_IDS = {
            Mahasiswa: [3,1,11,2,10],
            Kaprodi: [3,1,11,2,10],
            Dosen: [3,1,11,2,10,16],
            Kalab: [3,9,2,10,1,11],
            Aslab: [3,9,2,10,1,11],
            Rektor: [4,12],
            Keuangan: [8,13],
            Administrasi: [8,13],
            Sarpras: [6,19],
            'PJ Pengadaan': [6,19],
            'Tim Pemeliharaan': [6,19],
            Karyawan: [8,13],
        };

        let filteredUnits = unitSel._allUnitOptions;
        if (ROLE_UNIT_IDS[role]) {
            const allowedIds = new Set(ROLE_UNIT_IDS[role]);
            filteredUnits = unitSel._allUnitOptions.filter(u => allowedIds.has(u.id));
        }

        let placeholderText = '-- Tidak ditentukan (Global) --';
        let labelHtml = 'Unit Kerja / Homebase';
        let hintText = 'Unit tempat pengguna bernaung.';
        let requireUnit = false;

        if (isProdiOnly) {
            placeholderText = '-- Pilih Program Studi --';
            labelHtml = 'Program Studi <span style="color: #dc2626;">*</span>';
            hintText = isMahasiswa
                ? 'Pilih Program Studi asal mahasiswa.'
                : 'Pilih Program Studi yang dipimpin Kaprodi.';
            requireUnit = true;
        } else if (isDosen) {
            placeholderText = '-- Pilih Program Studi / Unit Akademik --';
            labelHtml = 'Program Studi / Homebase Dosen <span style="color: #dc2626;">*</span>';
            hintText = 'Pilih Program Studi atau Unit Mata Kuliah Umum (MKU/MKDU).';
            requireUnit = true;
        } else if (['Kalab', 'Aslab'].includes(role)) {
            placeholderText = '-- Pilih Unit Laboratorium --';
            labelHtml = 'Unit Laboratorium <span style="color: #dc2626;">*</span>';
            hintText = 'Pilih laboratorium yang dikelola ' + role + '.';
            requireUnit = true;
        } else if (['Sarpras', 'PJ Pengadaan', 'Tim Pemeliharaan'].includes(role)) {
            placeholderText = '-- Pilih Unit Sarana & Prasarana --';
            labelHtml = 'Unit Sarana & Prasarana';
            hintText = 'Unit pengelolaan fasilitas dan sarana prasarana kampus.';
        } else if (['Keuangan', 'Administrasi'].includes(role)) {
            placeholderText = '-- Pilih Unit Administrasi / Keuangan --';
            labelHtml = 'Unit Administrasi / Keuangan';
            hintText = 'Unit kerja administrasi umum dan keuangan kampus.';
        } else if (role === 'Rektor') {
            placeholderText = '-- Pilih Unsur Pimpinan --';
            labelHtml = 'Unit Pimpinan';
            hintText = 'Unsur pimpinan Sekolah Tinggi Teknologi Indonesia Cirebon.';
        }

        if (unitLabel) unitLabel.innerHTML = labelHtml;
        if (unitHint) unitHint.textContent = hintText;
        if (requireUnit) unitSel.setAttribute('required', 'required');
        else unitSel.removeAttribute('required');

        unitSel.innerHTML = `<option value="">${placeholderText}</option>`;
        let matchedPrev = false;
        filteredUnits.forEach(u => {
            const opt = document.createElement('option');
            opt.value = u.value;
            opt.textContent = isProdiOnly
                ? u.text.replace(/^Unit Akademik \(Program Studi\):\s*/i, '')
                : u.text;
            opt.dataset.category = u.category;
            opt.dataset.name = u.name;
            if (u.value === prevUnitVal) {
                opt.selected = true;
                matchedPrev = true;
            }
            unitSel.appendChild(opt);
        });

        if (!matchedPrev) {
            if (filteredUnits.length === 1 && role !== '' && role !== 'Admin') {
                unitSel.value = filteredUnits[0].value;
            } else {
                unitSel.value = '';
            }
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