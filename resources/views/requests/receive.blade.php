@extends('layouts.app')

@section('title', 'Penerimaan Barang')
@section('page-title', 'Penerimaan Barang')

@section('content')
<div class="data-table-container">
    <div class="table-header">
        <div class="sinadas-title-with-back">
            <x-back-button :href="route('requests.index')" title="Kembali" />
            <h3 class="table-title">Terima Barang: {{ $assetRequest->request_id }}</h3>
        </div>
        
    </div>

    <div style="padding: 2rem;">
        <p><strong>Diajukan oleh:</strong> {{ $assetRequest->requester->name }}</p>
        <p><strong>Total Item:</strong> {{ $assetRequest->items->count() }} jenis barang,
            {{ $assetRequest->items->sum('quantity') }} unit
        </p>

        <hr style="margin: 1.5rem 0;">

        <form action="{{ route('requests.receive', $assetRequest) }}" method="POST" enctype="multipart/form-data" id="receiveForm">
            @csrf

            @if ($errors->any())
                <div role="alert" aria-live="assertive" style="margin:0 0 1.5rem;padding:1rem 1.25rem;border:1px solid #dc2626;border-left:5px solid #b91c1c;border-radius:8px;background:#fef2f2;color:#7f1d1d;box-shadow:0 4px 12px rgba(127,29,29,.12);">
                    <h4 style="margin:0 0 .5rem;color:#991b1b;font-size:1rem;">Penerimaan belum tersimpan. Periksa kesalahan berikut:</h4>
                    <ul style="margin:0;padding-left:1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li style="margin:.2rem 0;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h4 style="margin-bottom: 1rem;">Data Umum</h4>
            @if ($assetRequest->alasan_pengajuan === 'Penggantian' && $assetRequest->relatedAsset)
            <div
                style="background: #fef3c7; border: 1px solid #f59e0b; border-radius: 8px; padding: 1rem 1.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                    <span style="font-size: 1.5rem;">⚠️</span>
                    <div>
                        <p style="margin: 0; font-weight: 600; color: #92400e;">Pengajuan Penggantian Aset</p>
                        <p style="margin: 0.25rem 0 0; font-size: 0.9rem; color: #78350f;">
                            Aset yang akan diganti:
                            <strong>{{ $assetRequest->relatedAsset->asset_id }} —
                                {{ $assetRequest->relatedAsset->name }}</strong>
                            <br>
                            <small style="color: #92400e;">
                                🔄 Setelah registrasi selesai, aset lama akan otomatis berstatus
                                <strong>"Diganti"</strong>
                                dan tidak bisa dipinjam lagi.
                            </small>
                        </p>
                    </div>
                </div>
            </div>
            @endif
            <div class="form-row">
                <div class="form-group">
                    <label for="purchase_date">Tanggal Terima <span style="color:red;">*</span></label>
                    <input type="date" id="purchase_date" name="purchase_date"
                        class="form-control @error('purchase_date') error @enderror"
                        value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                    @error('purchase_date')
                    <div class="error-message" style="display:block;">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="penanggung_jawab_id">Penanggung Jawab</label>
                    <select id="penanggung_jawab_id" name="penanggung_jawab_id" class="form-control">
                        <option value="">-- Tidak ditentukan --</option>
                        @foreach ($usersByLevel as $level => $usersInLevel)
                        <optgroup label="{{ $level }}">
                            @foreach ($usersInLevel as $u)
                            <option value="{{ $u->id }}"
                                {{ old('penanggung_jawab_id', $assetRequest->requester_id) == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                </div>
            </div>

            @if ($hasPhysical)
            <div id="physicalLocationBlock">
                <h4 style="margin: 1.5rem 0 1rem;">Lokasi Default / Penempatan Awal</h4>
                <p>Lokasi ini menjadi nilai awal. Sarpras/Admin dapat menentukan unit dan lokasi berbeda untuk setiap unit yang diterima.</p>
                <div class="form-row">
                    <div class="form-group">
                        <label for="kategori">Kategori <span style="color: red;">*</span></label>
                        <select id="kategori" data-autosave-key="placement_category" class="form-control" required onchange="updateUnitOptions()">
                            <option value="">Pilih Kategori</option>
                            @foreach ($units->pluck('category')->unique() as $cat)
                            <option value="{{ $cat }}" {{ $units->firstWhere('id', old('unit_id'))?->category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="unit_id">Unit <span style="color: red;">*</span></label>
                        <select id="unit_id" name="unit_id" class="form-control @error('unit_id') error @enderror"
                            required disabled onchange="updateLocationOptions()">
                            <option value="">-- Pilih Kategori dulu --</option>
                        </select>
                        @error('unit_id')
                        <div class="error-message" style="display: block;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="location_id">Lokasi Spesifik</label>
                    <select id="location_id" name="location_id"
                        class="form-control @error('location_id') error @enderror" disabled>
                        <option value="">-- Pilih Unit dulu --</option>
                    </select>
                    @error('location_id')
                    <div class="error-message" style="display: block;">{{ $message }}</div>
                    @enderror
                </div>
                <button type="button" class="btn btn-secondary" onclick="applyDefaultPlacement()">Terapkan Lokasi Default ke Semua Unit</button>
                <div class="form-group">
                    <label id="location_detail_label" for="location_detail">Detail Penempatan <small
                            style="font-weight: normal;">(opsional)</small></label>
                    <input type="text" id="location_detail" name="location_detail" class="form-control"
                        value="{{ old('location_detail') }}">
                </div>
            </div>

            @endif

            <script id="unitsData" type="application/json">@json($unitsForJs)</script>

            <hr style="margin: 1.5rem 0;">

            @foreach ($assetRequest->items as $item)
            <div
                style="border: 1px solid var(--border-color); border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem;">
                <h4 style="margin-bottom: 0.25rem;">
                    {{ $item->item_type === 'Fisik' ? '📦' : '💾' }} {{ $item->item_name }}
                    ({{ $item->quantity }} {{ $item->unit }})
                </h4>

                {{-- ========================================================= --}}
                {{-- PENJELASAN JENIS ASET (FISIK vs NON-FISIK)              --}}
                {{-- ========================================================= --}}
                @if ($item->isLightReceipt())
                <p style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 1rem;">
                    {{ $item->item_type === 'Fisik' ? '📝' : '⚙️' }}
                    Item ini bersifat <strong>{{ $item->sifat_barang }}</strong> — registrasi ringan,
                    {{ $item->item_type === 'Fisik' ? 'tidak perlu nomor seri/foto unit dan' : 'tidak menjadi lisensi berjangka dan' }}
                    tidak masuk ke tabel Manajemen Aset. Cukup catat jumlah yang benar-benar diterima.
                </p>
                @elseif ($item->item_type === 'Fisik')
                <p style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 1rem;">
                    📦 Item ini akan otomatis terdaftar sebagai <strong>Aset Fisik</strong> di Manajemen Aset,
                    sesuai kategori yang dipilih saat pengajuan.
                </p>
                @else
                <p style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 1rem;">
                    💾 Item ini akan otomatis terdaftar sebagai <strong>Aset Non-Fisik</strong>.
                    Kategori di bawah sudah diisi otomatis dari kategori yang dipilih pemohon saat
                    mengajukan (jika ada) — silakan periksa dan sesuaikan bila perlu.
                </p>
                @endif

                @if ($item->specification)
                <p style="color: var(--text-secondary); margin-bottom: 1rem;">Spesifikasi:
                    {{ $item->specification }}
                </p>
                @endif

                @if ($item->isLightReceipt())
                {{-- Registrasi ringan (Opsi A / graceful degradation): tidak ada nomor
                                 seri/foto unit untuk Habis Pakai, tidak ada vendor/lisensi untuk Jasa.
                                 Cukup jumlah yang diterima + catatan & bukti yang opsional. Tidak masuk
                                 tabel assets/intangible_assets — cuma disimpan di item pengajuan ini. --}}
                @if ($canDistributeAcrossUnits)
                @php
                    $oldLightPlacementUnit = $units->firstWhere('id', old('light_placements.' . $item->id . '.unit_id', $assetRequest->unit_id)) ?? $assetRequest->unit;
                @endphp
                <div class="form-row">
                    <div class="form-group"><label>Unit Penerima</label><select name="light_placements[{{ $item->id }}][unit_id]" class="form-control placement-unit" data-location-target="light-location-{{ $item->id }}">@foreach ($units as $placeUnit)<option value="{{ $placeUnit->id }}" {{ old('light_placements.' . $item->id . '.unit_id', $assetRequest->unit_id) == $placeUnit->id ? 'selected' : '' }}>{{ $placeUnit->category }} — {{ $placeUnit->name }}</option>@endforeach</select></div>
                    <div class="form-group"><label>Lokasi</label><select id="light-location-{{ $item->id }}" name="light_placements[{{ $item->id }}][location_id]" class="form-control placement-location">@foreach (($oldLightPlacementUnit?->locations ?? collect()) as $location)<option value="{{ $location->id }}" {{ old('light_placements.' . $item->id . '.location_id') == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>@endforeach</select></div>
                    <div class="form-group"><label>Detail Penempatan</label><input type="text" name="light_placements[{{ $item->id }}][location_detail]" class="form-control" value="{{ old('light_placements.' . $item->id . '.location_detail') }}"></div>
                </div>
                @endif
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Diterima <span style="color:red;">*</span></label>
                        <input type="number" name="received_quantities[{{ $item->id }}]"
                            class="form-control @error('received_quantities.' . $item->id) error @enderror"
                            value="{{ old('received_quantities.' . $item->id, $item->receipt_remaining) }}" min="0" max="{{ $item->receipt_remaining }}"
                            required>
                        <small style="color: var(--text-secondary);">Default sesuai jumlah yang
                            diajukan ({{ $item->quantity }} {{ $item->unit }}) — ubah kalau yang
                            diterima berbeda.</small>
                        @error('received_quantities.' . $item->id)
                        <div class="error-message" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Catatan <small style="font-weight: normal;">(opsional)</small></label>
                        <textarea name="receipt_notes[{{ $item->id }}]" class="form-control" rows="2"
                            placeholder="{{ $item->item_type === 'Fisik' ? 'Contoh: diterima dalam kondisi baik, disimpan di gudang ATK' : 'Contoh: vendor PT ABC, dikerjakan tanggal ..., BAST terlampir' }}">{{ old('receipt_notes.' . $item->id) }}</textarea>
                        @error('receipt_notes.' . $item->id)
                        <div class="error-message" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Bukti Penerimaan / Nota / BAST <small
                                style="font-weight: normal;">(opsional)</small></label>
                        <input type="file" name="receipt_proof_files[{{ $item->id }}]" class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png">
                        @error('receipt_proof_files.' . $item->id)
                        <div class="error-message" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                @elseif ($item->item_type === 'Fisik')
                <div class="form-row">
                    <div class="form-group">
                        <label>Merek <span style="color:red;">*</span></label>
                        <input type="text" name="brand[{{ $item->id }}]"
                            class="form-control @error('brand.' . $item->id) error @enderror"
                            value="{{ old('brand.' . $item->id) }}" required>
                        @error('brand.' . $item->id)
                        <div class="error-message" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Harga per Unit (Rp) <span style="color:red;">*</span></label>
                        <input type="number" name="prices[{{ $item->id }}]"
                            class="form-control @error('prices.' . $item->id) error @enderror"
                            value="{{ old('prices.' . $item->id, $item->estimated_price_per_unit) }}"
                            min="0" required>
                        @error('prices.' . $item->id)
                        <div class="error-message" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @foreach (($physicalSchemas[$item->id] ?? []) as $key => $field)
                    @if (is_array($field) && !empty($field['in_batch']) && ($field['type'] ?? '') !== 'hidden')
                    <div class="form-group"><label>{{ $field['label'] ?? $key }}</label>
                        @if (($field['type'] ?? '') === 'select')
                        <select name="category_data[{{ $item->id }}][{{ $key }}]" class="form-control"><option value="">Pilih</option>@foreach (($field['options'] ?? []) as $option => $label)<option value="{{ $option }}" {{ old('category_data.' . $item->id . '.' . $key) == $option ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select>
                        @elseif (($field['type'] ?? '') === 'textarea')
                        <textarea name="category_data[{{ $item->id }}][{{ $key }}]" class="form-control">{{ old('category_data.' . $item->id . '.' . $key) }}</textarea>
                        @else
                        <input type="{{ in_array($field['type'] ?? '', ['text','number','date','email','url','file'], true) ? $field['type'] : 'text' }}" name="category_data[{{ $item->id }}][{{ $key }}]" class="form-control" @if(($field['type'] ?? '') !== 'file') value="{{ old('category_data.' . $item->id . '.' . $key) }}" @endif @if(($field['type'] ?? '') === 'file') accept=".pdf,.jpg,.jpeg,.png" @endif @if(!empty($field['required'])) required @endif>
                        @endif
                    </div>
                    @endif
                @endforeach

                <div class="form-group"><label>Jumlah Diterima Tahap Ini <span style="color:red;">*</span></label><input type="number" name="received_quantities[{{ $item->id }}]" class="form-control receipt-quantity" data-item="{{ $item->id }}" value="{{ old('received_quantities.' . $item->id, $item->receipt_remaining) }}" min="0" max="{{ $item->receipt_remaining }}" required><small>Sisa penerimaan: {{ $item->receipt_remaining }} {{ $item->unit }}.</small></div>
                <p style="font-weight: 600; margin: 1rem 0 0.5rem;">Detail Per Unit:</p>
                @for ($i = 0; $i < $item->receipt_remaining; $i++)
                    @php
                        $oldPlacementUnit = $units->firstWhere('id', old('placements.' . $item->id . '.' . $i . '.unit_id', $assetRequest->unit_id)) ?? $assetRequest->unit;
                    @endphp
                    <div
                        class="receipt-unit-row" data-item="{{ $item->id }}" data-index="{{ $i }}" style="border: 1px dashed var(--border-color); border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                        <p style="font-weight: 600; margin-bottom: 0.75rem;">Unit #{{ $i + 1 }}</p>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Unit <small style="font-weight: normal;">(opsional)</small></label>
                                <input type="text" name="unit_names[{{ $item->id }}][]"
                                    class="form-control" value="{{ old('unit_names.' . $item->id . '.' . $i) }}" placeholder="{{ $item->item_name }}">
                            </div>
                            <div class="form-group">
                                <label>Foto Unit <span style="color:red;">*</span></label>
                                <input type="file" name="images[{{ $item->id }}][]"
                                    class="form-control @error('images.' . $item->id . '.' . $i) error @enderror"
                                    accept="image/*" required>
                                @error('images.' . $item->id . '.' . $i)
                                <div class="error-message" style="display:block;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @foreach (($physicalSchemas[$item->id] ?? []) as $key => $field)
                            @if (is_array($field) && !empty($field['in_unit']) && ($field['type'] ?? '') !== 'hidden')
                            <div class="form-group"><label>{{ $field['label'] ?? $key }}</label>
                                @if (($field['type'] ?? '') === 'select')
                                <select name="unit_data[{{ $item->id }}][{{ $i }}][{{ $key }}]" class="form-control"><option value="">Pilih</option>@foreach (($field['options'] ?? []) as $option => $label)<option value="{{ $option }}" {{ old('unit_data.' . $item->id . '.' . $i . '.' . $key) == $option ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select>
                                @else
                                <input type="{{ in_array($field['type'] ?? '', ['text','number','date','email','url','file'], true) ? $field['type'] : 'text' }}" name="unit_data[{{ $item->id }}][{{ $i }}][{{ $key }}]" class="form-control" @if(($field['type'] ?? '') !== 'file') value="{{ old('unit_data.' . $item->id . '.' . $i . '.' . $key) }}" @endif @if(($field['type'] ?? '') === 'file') accept=".pdf,.jpg,.jpeg,.png" @endif @if(!empty($field['required'])) required @endif>
                                @endif
                            </div>
                            @endif
                        @endforeach
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nomor Seri Pabrik (S/N) <small style="font-weight: normal; color: var(--text-secondary);">(opsional)</small></label>
                                <input type="text" name="serial_numbers[{{ $item->id }}][]"
                                    class="form-control @error('serial_numbers.' . $item->id . '.' . $i) error @enderror"
                                    placeholder="Kosongkan jika perangkat tidak memiliki S/N pabrik" value="{{ old('serial_numbers.' . $item->id . '.' . $i) }}">
                                @error('serial_numbers.' . $item->id . '.' . $i)
                                <div class="error-message" style="display:block;">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Kondisi <span style="color:red;">*</span></label>
                                <select name="conditions[{{ $item->id }}][]" class="form-control"
                                    required>
                                    <option value="Baik" {{ old('conditions.' . $item->id . '.' . $i, 'Baik') === 'Baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="Rusak Ringan" {{ old('conditions.' . $item->id . '.' . $i) === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="Rusak Berat" {{ old('conditions.' . $item->id . '.' . $i) === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Batas Akhir Masa/Expired <small
                                        style="font-weight: normal;">(opsional)</small></label>
                                <input type="date" name="expired_dates[{{ $item->id }}][]"
                                    class="form-control" value="{{ old('expired_dates.' . $item->id . '.' . $i) }}">
                            </div>
                        </div>
                        <div class="form-row">
                            @if ($canDistributeAcrossUnits)
                            <div class="form-group"><label>Unit Penempatan</label><select name="placements[{{ $item->id }}][{{ $i }}][unit_id]" class="form-control placement-unit" data-location-target="location-{{ $item->id }}-{{ $i }}">@foreach ($units as $placeUnit)<option value="{{ $placeUnit->id }}" {{ old('placements.' . $item->id . '.' . $i . '.unit_id', $assetRequest->unit_id) == $placeUnit->id ? 'selected' : '' }}>{{ $placeUnit->category }} — {{ $placeUnit->name }}</option>@endforeach</select></div>
                            @else
                            <input type="hidden" name="placements[{{ $item->id }}][{{ $i }}][unit_id]" value="{{ $assetRequest->unit_id }}">
                            @endif
                            <div class="form-group"><label>Lokasi</label><select id="location-{{ $item->id }}-{{ $i }}" name="placements[{{ $item->id }}][{{ $i }}][location_id]" class="form-control placement-location">@foreach (($oldPlacementUnit?->locations ?? collect()) as $location)<option value="{{ $location->id }}" {{ old('placements.' . $item->id . '.' . $i . '.location_id') == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>@endforeach</select></div>
                            <div class="form-group"><label>Detail Penempatan</label><input type="text" name="placements[{{ $item->id }}][{{ $i }}][location_detail]" class="form-control" value="{{ old('placements.' . $item->id . '.' . $i . '.location_detail') }}"></div>
                        </div>
                    </div>
                    @endfor
                <div class="form-group"><label>Bukti Nota / BAST <small>(opsional, tersimpan privat)</small></label><input type="file" name="receipt_proof_files[{{ $item->id }}]" class="form-control" accept=".pdf,.jpg,.jpeg,.png"></div>
                    @else
                    {{-- Non-Fisik --}}
                    <div class="form-row">
                        <div class="form-group">
                            <label>Kategori <span style="color:red;">*</span></label>
                            {{-- Nilai default diambil dari kategori yang sudah dipilih pemohon saat
                                         mengajukan ($item->category) — Sarpras tinggal mengonfirmasi/mengoreksi,
                                         bukan menebak dari nol seperti sebelumnya. Daftar kategori bersumber dari
                                         IntangibleAsset::CATEGORIES yang sama dipakai di form Ajukan Aset. --}}
                            <select id="intangible-category-{{ $item->id }}" data-item="{{ $item->id }}" name="categories[{{ $item->id }}]"
                                class="form-control @error('categories.' . $item->id) error @enderror" required>
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $val => $label)
                                <option value="{{ $val }}"
                                    {{ old('categories.' . $item->id, $item->category ?? 'Software') === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                            @error('categories.' . $item->id)
                            <div class="error-message" style="display:block;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Vendor / Penyedia <span style="color:red;">*</span></label>
                            <input type="text" name="vendors[{{ $item->id }}]"
                                class="form-control @error('vendors.' . $item->id) error @enderror"
                                value="{{ old('vendors.' . $item->id) }}" required>
                            @error('vendors.' . $item->id)
                            <div class="error-message" style="display:block;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>Unit Pemilik / Pengelola</label>
                            @if ($canDistributeAcrossUnits)
                            <select name="intangible_units[{{ $item->id }}]" class="form-control">@foreach ($units as $placeUnit)<option value="{{ $placeUnit->id }}" {{ old('intangible_units.' . $item->id, $assetRequest->unit_id) == $placeUnit->id ? 'selected' : '' }}>{{ $placeUnit->category }} — {{ $placeUnit->name }}</option>@endforeach</select>
                            @else
                            <input type="hidden" name="intangible_units[{{ $item->id }}]" value="{{ $assetRequest->unit_id }}"><input class="form-control" value="{{ $assetRequest->unit->name ?? 'Unit Pengajuan' }}" disabled>
                            @endif
                        </div>
                        <div class="form-group"><label>Bukti Nota / BAST (opsional, privat)</label><input type="file" name="receipt_proof_files[{{ $item->id }}]" class="form-control" accept=".pdf,.jpg,.jpeg,.png"></div>
                    </div>
                    @php
                        $oldIntangibleCategoryData = old('category_data.' . $item->id, []);
                        $safeOldIntangibleCategoryData = [];
                        foreach (($intangibleSchemas[$item->id] ?? []) as $oldKey => $oldField) {
                            if (!is_array($oldField) || empty($oldField['in_batch']) || in_array($oldKey, ['product_key', 'assigned_user_email'], true) || ($oldField['type'] ?? '') === 'file' || ($oldField['type'] ?? '') === 'hidden') {
                                continue;
                            }
                            $oldValue = is_array($oldIntangibleCategoryData) ? ($oldIntangibleCategoryData[$oldKey] ?? null) : null;
                            if (is_scalar($oldValue)) {
                                $safeOldIntangibleCategoryData[$oldKey] = $oldValue;
                            }
                        }
                    @endphp
                    <div id="intangibleSchemaFields-{{ $item->id }}"
                        data-old-category="{{ old('categories.' . $item->id) }}"
                        data-old-values="{{ json_encode($safeOldIntangibleCategoryData, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}">
                    @foreach (($intangibleSchemas[$item->id] ?? []) as $key => $field)
                        @if (is_array($field) && !empty($field['in_batch']) && ($field['type'] ?? '') !== 'hidden' && !in_array($key, ['product_key', 'assigned_user_email'], true))
                        <div class="form-group"><label>{{ $field['label'] ?? $key }}</label>
                            @if (($field['type'] ?? '') === 'select')
                            <select name="category_data[{{ $item->id }}][{{ $key }}]" class="form-control"><option value="">Pilih</option>@foreach (($field['options'] ?? []) as $option => $label)<option value="{{ $option }}">{{ $label }}</option>@endforeach</select>
                            @elseif (($field['type'] ?? '') === 'textarea')
                            <textarea name="category_data[{{ $item->id }}][{{ $key }}]" class="form-control"></textarea>
                            @else
                            <input type="{{ in_array($field['type'] ?? '', ['text','number','date','email','url','file'], true) ? $field['type'] : 'text' }}" name="category_data[{{ $item->id }}][{{ $key }}]" class="form-control" @if(($field['type'] ?? '') === 'file') accept=".pdf,.jpg,.jpeg,.png" @endif @if(!empty($field['required'])) required @endif>
                            @endif
                        </div>
                        @endif
                    @endforeach
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Harga per Unit (Rp) <span style="color:red;">*</span></label>
                            <input type="number" name="prices[{{ $item->id }}]"
                                class="form-control @error('prices.' . $item->id) error @enderror"
                                value="{{ old('prices.' . $item->id, $item->estimated_price_per_unit) }}"
                                min="0" required>
                            @error('prices.' . $item->id)
                            <div class="error-message" style="display:block;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Sumber Pendanaan</label>
                            <select name="funding_sources[{{ $item->id }}]" class="form-control"><option value="">Pilih Sumber</option>@foreach (\App\Models\IntangibleAsset::FUNDING_SOURCES as $source)<option value="{{ $source }}">{{ $source }}</option>@endforeach</select>
                        </div>
                        <div class="form-group">
                            <label>Nomor Kontrak / Sertifikat / SK</label>
                            <input type="text" name="contract_numbers[{{ $item->id }}]"
                                class="form-control" value="{{ old('contract_numbers.' . $item->id) }}">
                        </div>
                    </div>

                    <!-- 🔥 TAMBAHAN 4 FIELD MASTER DATA 🔥 -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Deskripsi / Keterangan Aset <small style="font-weight: normal;">(opsional)</small></label>
                            <textarea name="descriptions[{{ $item->id }}]" class="form-control" rows="2" placeholder="Fungsi atau penjelasan singkat aset...">{{ old('descriptions.' . $item->id) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Metode Perolehan <small style="font-weight: normal;">(opsional)</small></label>
                            <input type="text" name="acquisition_methods[{{ $item->id }}]" class="form-control" value="{{ old('acquisition_methods.' . $item->id) }}" placeholder="Contoh: Pembelian Langsung / Hibah">
                        </div>
                    </div>
                    <div class="form-group"><label>Jumlah Diterima Tahap Ini</label><input type="number" name="received_quantities[{{ $item->id }}]" class="form-control receipt-quantity" data-item="{{ $item->id }}" value="{{ old('received_quantities.' . $item->id, $item->receipt_remaining) }}" min="0" max="{{ $item->receipt_remaining }}" required></div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Model Pembayaran <small style="font-weight: normal;">(opsional)</small></label>
                            <select id="billingModel-{{ $item->id }}" name="billing_models[{{ $item->id }}]" class="form-control"><option value="">Pilih Model Pembayaran</option>@foreach (($intangibleSchemas[$item->id]['billing_models'] ?? []) as $model => $label)<option value="{{ $model }}" {{ old('billing_models.' . $item->id) === $model ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select>
                        </div>
                        <div class="form-group">
                            <label>Kuota / Kapasitas Pengguna <small style="font-weight: normal;">(opsional)</small></label>
                            <input type="text" name="quotas[{{ $item->id }}]" class="form-control" value="{{ old('quotas.' . $item->id) }}" placeholder="Contoh: 50 Users / 1TB">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Jenis Lisensi <span style="color:red;">*</span></label>
                            <div id="licenseOptions-{{ $item->id }}" data-old-value="{{ old('license_types.' . $item->id) }}" style="display: flex; gap: 1.5rem; margin-top: 0.5rem;">
                                @foreach (($intangibleSchemas[$item->id]['license_types'] ?? []) as $license => $label)
                                <label style="font-weight: normal;"><input type="radio" name="license_types[{{ $item->id }}]" value="{{ $license }}" onchange="toggleExpiry({{ $item->id }})" required {{ old('license_types.' . $item->id) === $license ? 'checked' : '' }}>{{ $label }}</label>
                                @endforeach
                            </div>
                            @error('license_types.' . $item->id)
                            <div class="error-message" style="display:block;">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group" id="expiryGroup_{{ $item->id }}" style="display: none;">
                            <label>Tanggal Kedaluwarsa</label>
                            <input type="date" name="expiry_dates[{{ $item->id }}]"
                                class="form-control @error('expiry_dates.' . $item->id) error @enderror" value="{{ old('expiry_dates.' . $item->id) }}">
                            @error('expiry_dates.' . $item->id)
                            <div class="error-message" style="display:block;">{{ $message }}</div>
                            @enderror
                        </div>
                        {{-- Sebelumnya tidak ada di form ini sama sekali — akun/lisensi terdaftar lewat
                                     alur pengajuan tidak pernah dapat pengingat kedaluwarsa, padahal form input
                                     langsung (intangible-assets.create) sudah punya field ini. --}}
                        <div class="form-group" id="reminderGroup_{{ $item->id }}" style="display: none;">
                            <label>Pengingat Kedaluwarsa</label>
                            <select name="reminder_days[{{ $item->id }}]"
                                class="form-control @error('reminder_days.' . $item->id) error @enderror">
                                @foreach ($reminderOptions as $val => $label)
                                {{-- Perbandingan pakai == (bukan ===): PHP mengubah key array '30'/'14'/'7'
                                                 jadi integer secara otomatis, sedangkan old() selalu mengembalikan
                                                 string, jadi === tidak akan pernah cocok untuk pilihan selain "". --}}
                                <option value="{{ $val }}"
                                    {{ old('reminder_days.' . $item->id) == $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                            @error('reminder_days.' . $item->id)
                            <div class="error-message" style="display:block;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>URL Akses / Dasbor Admin</label>
                            <input type="url" name="access_urls[{{ $item->id }}]" class="form-control"
                                value="{{ old('access_urls.' . $item->id) }}" placeholder="https://...">
                        </div>
                        <div class="form-group">
                            <label>File Sertifikat / Bukti Kepemilikan</label>
                            <input type="file" name="certificate_files[{{ $item->id }}]"
                                class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>

                    <p style="font-weight: 600; margin: 1rem 0 0.5rem;">Detail Per Unit (Product Key / Akun):</p>
                    @for ($i = 0; $i < $item->receipt_remaining; $i++)
                        <div
                            style="border: 1px dashed var(--border-color); border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                            <p style="font-weight: 600; margin-bottom: 0.75rem;">Unit #{{ $i + 1 }}</p>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Product / Activation Key <small
                                            style="font-weight: normal;">(opsional)</small></label>
                                    <input type="text" name="product_keys[{{ $item->id }}][]"
                                        class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Email Pengguna <small style="font-weight: normal;">(opsional, untuk
                                            lisensi named-user)</small></label>
                                    <input type="email" name="assigned_emails[{{ $item->id }}][]"
                                        class="form-control" value="{{ old('assigned_emails.' . $item->id . '.' . $i) }}">
                                </div>
                            </div>
                        </div>
                        @endfor
                        @endif
            </div>
            @endforeach

            <div class="btn-group">
                <a href="{{ route('requests.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Terima &amp; Daftarkan Semua ke Inventaris</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    @if($hasPhysical || $canDistributeAcrossUnits)
    const allUnits = JSON.parse(document.getElementById('unitsData').textContent);
    const receiveServerOldUnitId = @json(old('unit_id'));
    const receiveServerOldLocationId = @json(old('location_id'));

    function updateUnitOptions() {
        const kategori = document.getElementById('kategori').value;
        const unitSelect = document.getElementById('unit_id');
        const locationSelect = document.getElementById('location_id');
        unitSelect.innerHTML = '<option value="">Pilih Unit</option>';
        locationSelect.innerHTML = '<option value="">-- Pilih Unit dulu --</option>';
        locationSelect.value = '';
        locationSelect.disabled = true;
        if (!kategori) {
            unitSelect.disabled = true;
            unitSelect.innerHTML = '<option value="">-- Pilih Kategori dulu --</option>';
            return;
        }
        allUnits.filter(u => u.category === kategori).forEach(u => {
            const opt = document.createElement('option');
            opt.value = u.id;
            opt.textContent = u.name;
            unitSelect.appendChild(opt);
        });
        unitSelect.disabled = false;
    }

    function updateLocationOptions() {
        const unitId = parseInt(document.getElementById('unit_id').value);
        const locationSelect = document.getElementById('location_id');
        const locationDetail = document.getElementById('location_detail');
        const detailLabel = document.getElementById('location_detail_label');
        locationSelect.innerHTML = '<option value="">Pilih Lokasi</option>';
        locationSelect.value = '';
        if (!unitId) {
            locationSelect.disabled = true;
            locationSelect.required = false;
            return;
        }
        const unit = allUnits.find(u => u.id === unitId);
        if (!unit || unit.locations.length === 0) {
            locationSelect.innerHTML = '<option value="">-- Tidak ada lokasi spesifik --</option>';
            locationSelect.disabled = true;
            locationSelect.required = false;
            locationDetail.required = true;
            detailLabel.innerHTML =
                'Detail Penempatan <span style="color:red;">*</span> <small style="font-weight: normal;">(wajib, unit ini belum punya lokasi spesifik)</small>';
        } else {
            unit.locations.forEach(loc => {
                const opt = document.createElement('option');
                opt.value = loc.id;
                opt.textContent = loc.name;
                locationSelect.appendChild(opt);
            });
            locationSelect.disabled = false;
            locationSelect.required = true;
            locationDetail.required = false;
            detailLabel.innerHTML = 'Detail Penempatan <small style="font-weight: normal;">(opsional)</small>';
        }
    }

    function refreshPlacementLocation(unitSelect, preserveLocationId = null) {
        const target = document.getElementById(unitSelect.dataset.locationTarget);
        if (!target) return;
        target.value = '';
        const unit = allUnits.find(entry => String(entry.id) === String(unitSelect.value));
        target.innerHTML = '<option value="">Pilih lokasi</option>';
        (unit?.locations || []).forEach(location => {
            const option = document.createElement('option');
            option.value = location.id;
            option.textContent = location.name;
            target.appendChild(option);
        });
        if (preserveLocationId !== null && (unit?.locations || []).some(location => String(location.id) === String(preserveLocationId))) {
            target.value = preserveLocationId;
        }
    }

    function applyDefaultPlacement() {
        const defaultUnit = document.getElementById('unit_id')?.value;
        const defaultLocation = document.getElementById('location_id')?.value;
        const defaultDetail = document.getElementById('location_detail')?.value || '';
        document.querySelectorAll('.placement-unit').forEach(select => {
            select.value = defaultUnit;
            refreshPlacementLocation(select);
        });
        document.querySelectorAll('.placement-location').forEach(select => {
            const sameUnit = !select.closest('.receipt-unit-row')?.querySelector('.placement-unit') || select.closest('.receipt-unit-row').querySelector('.placement-unit').value === defaultUnit;
            if (sameUnit) select.value = defaultLocation;
        });
        document.querySelectorAll('[name$="[location_detail]"]').forEach(input => input.value = defaultDetail);
    }

    document.querySelectorAll('.placement-unit').forEach(select => {
        select.addEventListener('change', () => refreshPlacementLocation(select));
    });
    @endif

    document.querySelectorAll('.receipt-quantity').forEach(input => {
        const updateRows = () => {
            const count = Math.max(0, Number(input.value || 0));
            document.querySelectorAll(`.receipt-unit-row[data-item="${input.dataset.item}"]`).forEach(row => {
                const enabled = Number(row.dataset.index) < count;
                row.hidden = !enabled;
                row.querySelectorAll('input,select,textarea').forEach(field => field.disabled = !enabled);
            });
        };
        input.addEventListener('input', updateRows);
        updateRows();
    });

    window.intangibleReceiptSchemas = @json($allIntangibleSchemas);

    function renderIntangibleSchema(itemId) {
        const categorySelect = document.getElementById(`intangible-category-${itemId}`);
        const schema = window.intangibleReceiptSchemas[categorySelect?.value || 'Software'] || {};
        const fields = document.getElementById(`intangibleSchemaFields-${itemId}`);
        const licenses = document.getElementById(`licenseOptions-${itemId}`);
        const billing = document.getElementById(`billingModel-${itemId}`);
        const vendor = document.querySelector(`[name="vendors[${itemId}]"]`);

        if (fields) {
            fields.innerHTML = '';
            Object.entries(schema).forEach(([key, field]) => {
                if (!field || typeof field !== 'object' || !field.in_batch || field.type === 'hidden' || ['product_key', 'assigned_user_email'].includes(key)) return;
                const group = document.createElement('div'); group.className = 'form-group';
                const label = document.createElement('label'); label.textContent = field.label || key; group.appendChild(label);
                let input;
                if (field.type === 'select') {
                    input = document.createElement('select');
                    const empty = document.createElement('option'); empty.value = ''; empty.textContent = 'Pilih'; input.appendChild(empty);
                    Object.entries(field.options || {}).forEach(([value, text]) => { const option = document.createElement('option'); option.value = value; option.textContent = text; input.appendChild(option); });
                } else if (field.type === 'textarea') {
                    input = document.createElement('textarea');
                } else {
                    input = document.createElement('input');
                    input.type = ['text', 'number', 'date', 'email', 'url', 'file'].includes(field.type) ? field.type : 'text';
                    if (input.type === 'file') input.accept = '.pdf,.jpg,.jpeg,.png';
                }
                input.name = `category_data[${itemId}][${key}]`;
                input.className = 'form-control';
                input.required = Boolean(field.required);
                const oldValues = (() => {
                    try { return JSON.parse(fields.dataset.oldValues || '{}'); } catch (_) { return {}; }
                })();
                const useServerOld = document.body.dataset.sinadasDraftFailure === '1'
                    && fields.dataset.oldCategory === categorySelect?.value;
                if (useServerOld && input.type !== 'file' && Object.prototype.hasOwnProperty.call(oldValues, key)) {
                    input.value = oldValues[key];
                }
                group.appendChild(input); fields.appendChild(group);
            });
        }

        if (licenses) {
            licenses.innerHTML = '';
            Object.entries(schema.license_types || {}).forEach(([value, text], index) => {
                const label = document.createElement('label'); label.style.fontWeight = 'normal';
                const radio = document.createElement('input'); radio.type = 'radio'; radio.name = `license_types[${itemId}]`; radio.value = value; radio.required = index === 0;
                radio.checked = document.body.dataset.sinadasDraftFailure === '1'
                    && fields?.dataset.oldCategory === categorySelect?.value
                    && licenses.dataset.oldValue === value;
                radio.addEventListener('change', () => toggleExpiry(itemId));
                label.append(radio, document.createTextNode(` ${text}`)); licenses.appendChild(label);
            });
        }
        if (billing) {
            const selected = billing.value;
            billing.innerHTML = '<option value="">Pilih Model Pembayaran</option>';
            Object.entries(schema.billing_models || {}).forEach(([value, text]) => { const option = document.createElement('option'); option.value = value; option.textContent = text; option.selected = value === selected; billing.appendChild(option); });
        }
        if (vendor) {
            vendor.required = !schema.hide_vendor;
            vendor.closest('.form-group').style.display = schema.hide_vendor ? 'none' : '';
        }
        if (licenses) toggleExpiry(itemId);
    }

    document.querySelectorAll('[id^="intangible-category-"]').forEach(select => {
        select.addEventListener('change', () => renderIntangibleSchema(select.dataset.item));
        renderIntangibleSchema(select.dataset.item);
    });

    function toggleExpiry(itemId) {
        const checked = document.querySelector(`input[name="license_types[${itemId}]"]:checked`);
        const isSubscription = checked && ['Subscription', 'Registered Right'].includes(checked.value);
        const group = document.getElementById(`expiryGroup_${itemId}`);
        group.style.display = isSubscription ? 'block' : 'none';
        group.querySelector('input').required = isSubscription;

        // Pengingat hanya masuk akal kalau ada tanggal kedaluwarsa untuk dihitung mundur.
        const reminderGroup = document.getElementById(`reminderGroup_${itemId}`);
        if (reminderGroup) {
            reminderGroup.style.display = isSubscription ? 'block' : 'none';
            if (!isSubscription) {
                reminderGroup.querySelector('select').value = '';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('receiveForm');
        if (!form) return;
        window.SinadasAutoSaveDraft?.init(form, {
            formType: 'request-receive',
            documentId: @json((string) $assetRequest->id),
            schemaVersion: 2,
            successPath: @json(route('requests.index')),
            allowRestoreOnValidation: true,
            restoreEmptyOnly: true,
            captureStructure: () => ({
                itemIds: Array.from(document.querySelectorAll('.receipt-quantity')).map(input => input.dataset.item),
                unitRows: Array.from(document.querySelectorAll('.receipt-unit-row')).map(row => ({ itemId: row.dataset.item, index: row.dataset.index })),
            }),
            prepareRestore: (snapshot, form, { restoreOnlyEmpty = false } = {}) => {
                const fields = snapshot?.fields || [];
                const valueFor = (name) => fields.find(field => field.name === name)?.value;
                const setIfAllowed = (element, value) => {
                    if (!element || value === undefined) return;
                    if (!restoreOnlyEmpty || String(element.value || '').trim() === '') element.value = value;
                };
                const category = document.getElementById('kategori');
                const unit = document.getElementById('unit_id');
                const location = document.getElementById('location_id');
                const currentDefaultUnitId = unit?.value || '';
                const currentDefaultLocationId = location?.value || '';
                if (category) {
                    setIfAllowed(category, valueFor('placement_category'));
                    updateUnitOptions();
                }
                if (unit) {
                    const unitValue = restoreOnlyEmpty && currentDefaultUnitId
                        ? currentDefaultUnitId
                        : valueFor('unit_id');
                    setIfAllowed(unit, unitValue);
                    updateLocationOptions();
                }
                if (location) {
                    const locationValue = restoreOnlyEmpty && currentDefaultLocationId
                        ? currentDefaultLocationId
                        : valueFor('location_id');
                    setIfAllowed(location, locationValue);
                }

                document.querySelectorAll('.receipt-quantity').forEach(input => {
                    const value = valueFor(input.name);
                    if (value !== undefined && (!restoreOnlyEmpty || String(input.value || '').trim() === '')) {
                        input.value = value;
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                });
                document.querySelectorAll('.placement-unit').forEach(select => {
                    const value = valueFor(select.name);
                    setIfAllowed(select, value);
                    const target = document.getElementById(select.dataset.locationTarget);
                    const oldLocationId = restoreOnlyEmpty ? target?.value : null;
                    refreshPlacementLocation(select, oldLocationId);
                });
                document.querySelectorAll('[id^="intangible-category-"]').forEach(select => {
                    const value = valueFor(select.name);
                    setIfAllowed(select, value);
                    renderIntangibleSchema(select.dataset.item);
                });
            },
        });

        @if($hasPhysical || $canDistributeAcrossUnits)
        const kategori = document.getElementById('kategori');
        if (kategori?.value) {
            updateUnitOptions();
            const unit = document.getElementById('unit_id');
            const location = document.getElementById('location_id');
            if (unit && receiveServerOldUnitId && Array.from(unit.options).some(option => option.value == receiveServerOldUnitId)) {
                unit.value = receiveServerOldUnitId;
                updateLocationOptions();
                if (location && receiveServerOldLocationId) location.value = receiveServerOldLocationId;
            }
        }
        @endif
    });
</script>
@endpush
