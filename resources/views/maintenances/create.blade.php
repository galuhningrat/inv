@extends('layouts.app')

@section('title', 'Catat Pemeliharaan')
@section('page-title', 'Catat Pemeliharaan')

@section('content')
<div class="data-table-container">
    <div class="table-header">
        <h3 class="table-title">Catat Pemeliharaan</h3>
        <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>
    <div style="padding: 2rem;">

        {{-- Pemberitahuan alur verifikasi --}}
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 1rem 1.5rem; margin-bottom: 1.5rem;">
            <p style="margin: 0; font-size: 0.9rem; color: #1e40af;">
                ℹ️ <strong>Alur Verifikasi:</strong> Setelah disimpan, tiket akan berstatus
                <strong>"Menunggu Verifikasi"</strong>. Kalab / PJ Sarpras / Admin akan memverifikasi
                laporan sebelum diteruskan ke Tim Pemeliharaan.
            </p>
        </div>

        <form action="{{ route('maintenances.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="asset_id">Pilih Aset <span style="color: red;">*</span></label>
                    <select id="asset_id" name="asset_id" class="form-control @error('asset_id') error @enderror"
                        required>
                        <option value="">Pilih Aset</option>
                        @foreach($assets as $typeName => $assetList)
                        <optgroup label="{{ $typeName }}">
                            @foreach($assetList as $asset)
                            <option value="{{ $asset->id }}" {{ (old('asset_id') ?? $preselectedAssetId) == $asset->id ? 'selected' : '' }}>
                                {{ $asset->batch->name ?? '-' }} (ID: {{ $asset->asset_id }})
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                    @error('asset_id')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="type">Jenis Pemeliharaan <span style="color: red;">*</span></label>
                    <select id="type" name="type" class="form-control @error('type') error @enderror" required>
                        <option value="">Pilih Jenis</option>
                        @foreach($maintenanceTypes as $mType)
                        <option value="{{ $mType }}" {{ old('type') === $mType ? 'selected' : '' }}>{{ $mType }}</option>
                        @endforeach
                    </select>
                    @error('type')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="maintenance_date">Tanggal Laporan <span style="color: red;">*</span></label>
                    <input type="date" id="maintenance_date" name="maintenance_date"
                        class="form-control @error('maintenance_date') error @enderror"
                        value="{{ old('maintenance_date', date('Y-m-d')) }}" required>
                    @error('maintenance_date')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="technician">Nama Pelapor</label>
                    <input type="text" id="technician" name="technician"
                        class="form-control @error('technician') error @enderror" value="{{ old('technician', Auth::user()->name) }}">
                    @error('technician')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Kerusakan / Keluhan <span style="color: red;">*</span></label>
                <textarea id="description" name="description" class="form-control @error('description') error @enderror"
                    rows="4" placeholder="Jelaskan gejala kerusakan, kapan mulai terjadi, dan kondisi terkini..." required>{{ old('description') }}</textarea>
                @error('description')
                <div class="error-message" style="display: block;">{{ $message }}</div>
                @enderror
            </div>

            <fieldset id="emergency-fields" style="display:none; border:1px solid #f59e0b; padding:1rem; margin:1rem 0;">
                <legend>Data Insiden Emergency</legend>
                <div class="form-row">
                    <div class="form-group"><label>Waktu Deteksi *</label><input type="datetime-local" name="incident[detected_at]" class="form-control" value="{{ old('incident.detected_at', now()->format('Y-m-d\\TH:i')) }}"></div>
                    <div class="form-group"><label>Lokasi Kejadian</label><input name="incident[location]" class="form-control" value="{{ old('incident.location') }}"></div>
                    <div class="form-group"><label>Urgensi *</label><select name="incident[urgency]" class="form-control"><option>Sedang</option><option>Rendah</option><option>Tinggi</option><option>Kritis</option></select></div>
                </div>
                <div class="form-group"><label>Kronologi Insiden *</label><textarea name="incident[chronology]" class="form-control" rows="3">{{ old('incident.chronology') }}</textarea></div>
                <div class="form-group"><label>Kondisi dan Dampak Operasional</label><input name="incident[condition]" class="form-control" placeholder="Kondisi aset"><textarea name="incident[operational_impact]" class="form-control" rows="2" placeholder="Dampak operasional">{{ old('incident.operational_impact') }}</textarea></div>
            </fieldset>

            <div class="btn-group">
                <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const maintenanceType = document.getElementById('type');
    const emergencyFields = document.getElementById('emergency-fields');
    const updateEmergencyFields = () => {
        const isEmergency = maintenanceType.value === 'Emergensi';
        emergencyFields.style.display = isEmergency ? 'block' : 'none';
        emergencyFields.querySelectorAll('input,textarea,select').forEach(field => field.required = isEmergency && ['incident[detected_at]','incident[chronology]','incident[urgency]'].includes(field.name));
    };
    maintenanceType.addEventListener('change', updateEmergencyFields);
    updateEmergencyFields();
</script>
@endpush
