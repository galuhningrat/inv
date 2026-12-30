@extends('layouts.app')

@section('title', 'Pengajuan Jasa')
@section('page-title', 'Pengajuan Jasa')

@section('content')
    <style>
        .service-badge {
            display: inline-block;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .item-row {
            border: 1px solid var(--border-color);
            padding: 1.25rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            background: var(--card-background);
        }

        .section-title {
            font-weight: 600;
            margin: 1rem 0 0.75rem;
            font-size: 0.85rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .section-divider {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px dashed var(--border-color);
        }

        .service-fields-wrapper {
            background: color-mix(in srgb, var(--primary-color, #2563eb) 4%, var(--card-background));
            padding: 1rem;
            border-radius: 8px;
            margin: 0.75rem 0;
            border-left: 3px solid var(--primary-color, #2563eb);
        }

        .service-form-intro, .service-subtotal {
            color: var(--text-secondary);
            font-size: .85rem;
        }

        .service-subtotal strong { color: var(--text-primary); }
        .service-help { display: block; margin-top: .3rem; color: var(--text-secondary); font-size: .78rem; }
        .service-period-banner { background: var(--light-bg); border: 1px solid var(--border-color); border-radius: 12px; padding: 1rem 1.5rem; margin: 1rem 2rem; }

        @media (max-width: 640px) {
            .service-form-content { padding: 1rem !important; }
            .service-error-summary { margin: 0 1rem 1rem !important; }
        }
            @media (max-width: 768px) {
            .svc-create-header {
                flex-direction: column;
                align-items: stretch !important;
                gap: 0.65rem;
                padding: 0.9rem 1rem !important;
            }
            .svc-create-header .btn {
                width: 100%;
                justify-content: center;
                min-height: 38px;
                font-size: 0.82rem;
            }
            .svc-meta-banner {
                margin: 0.75rem 1rem 0.25rem !important;
                padding: 0.75rem 0.9rem !important;
                font-size: 0.8rem !important;
            }
            .svc-form-wrap {
                padding: 0.75rem 1rem 4rem !important;
            }
            .item-row {
                padding: 0.9rem !important;
            }
            .service-fields-wrapper {
                padding: 0.85rem !important;
            }
        }
    </style>

    <div class="data-table-container">
        <div class="table-header svc-create-header">
            <div class="sinadas-title-with-back">
            <x-back-button :href="route('requests.index')" title="Kembali" />
            <div>
                <span class="service-badge">Jasa</span>
                <h3 class="table-title" style="margin: 0;">{{ $categoryLabel }}</h3>
        </div>
            </div>
            
        </div>

        <div class="service-period-banner">
            <p class="service-form-intro" style="margin: 0;">
                Periode anggaran: <strong>{{ now()->locale('id')->translatedFormat('F Y') }}</strong>
                &nbsp;·&nbsp;
                Kategori: <strong>{{ $categoryLabel }}</strong>
            </p>
        </div>

        @php
            $oldItems = old('items', [[]]);
            $namePlaceholders = [
                'pemeliharaan' => 'Contoh: Servis dan Kalibrasi Komputer Laboratorium',
                'instalasi' => 'Contoh: Instalasi Jaringan LAN dan Access Point Gedung A',
                'pelatihan' => 'Contoh: Pelatihan dan Sertifikasi Mikrotik MTCNA',
                'sewa' => 'Contoh: Sewa Perangkat Proyektor untuk Kegiatan Kampus',
                'konsultasi' => 'Contoh: Jasa Konsultasi Audit Keamanan Sistem Informasi',
            ];
            $quantityHelp = [
                'pemeliharaan' => 'Isi 1 untuk satu paket pekerjaan pada aset yang dipilih. Jika aset berbeda, buat item terpisah. Jumlah lebih dari 1 mengikuti satuan pekerjaan, bukan jumlah aset.',
                'instalasi' => 'Isi jumlah titik, perangkat, atau paket pekerjaan sesuai satuan harga.',
                'pelatihan' => 'Jika biaya per peserta, isi jumlah peserta dan gunakan satuan Peserta. Jika borongan, isi jumlah 1 dengan satuan Paket. Jumlah Peserta tetap menunjukkan total orang.',
                'sewa' => 'Isi banyaknya barang atau perangkat yang disewa. Jumlah berbeda dari lamanya masa sewa.',
                'konsultasi' => 'Gunakan 1 Paket untuk harga borongan atau jumlah Hari bila harga harian; lama konsultasi tercatat terpisah.',
            ];
        @endphp

        <div class="service-form-content" class="svc-form-wrap" style="padding: 1rem 2rem 2rem;">
            {{-- ============ TEMPLATE: field spesifik kategori ============ --}}
            <template id="serviceFieldsTemplate">
                @include('requests.partials.service-' . $category, ['index' => '__INDEX__', 'oldItem' => []])
            </template>

            {{-- ============ TEMPLATE: opsi dropdown shared ============ --}}
            <template id="unitOptionsTemplate">
                <option value="">Pilih Unit</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}">{{ $unit->name }} ({{ $unit->category ?? '-' }})</option>
                @endforeach
            </template>
            <template id="priorityOptionsTemplate">
                @foreach ($priorities as $p)
                    <option value="{{ $p }}" {{ $p === 'Normal' ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </template>

            <script>
                window.CAN_CHOOSE_UNIT = {{ $canChooseUnit ? 'true' : 'false' }};
                window.CURRENT_UNIT = {
                    id: {{ Auth::user()->unit_id ?? 'null' }},
                    name: @json($currentUnitName ?? '-')
                };
            </script>

            <form action="{{ route('requests.store-service', $category) }}" method="POST" id="serviceForm">
                @csrf

                @if ($errors->any())
                    <div
                        role="alert" aria-live="assertive" class="service-error-summary"
                        style="background: #fee2e2; border: 1px solid #f87171; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                        <strong style="color: #991b1b;">Mohon periksa kembali form Anda:</strong>
                        <ul style="margin: 0.5rem 0 0; padding-left: 1.25rem; color: #991b1b;">
                            @foreach ($errors->messages() as $fieldKey => $fieldMessages)
                                @foreach ($fieldMessages as $error)
                                    <li data-validation-key="{{ $fieldKey }}">{{ $error }}</li>
                                @endforeach
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h4 style="margin-bottom: 1rem;">Rincian Jasa yang Diajukan</h4>

                <div id="itemsContainer">
                    @foreach ($oldItems as $index => $oldItem)
            <div class="item-row">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                                <strong style="font-size: 0.9rem;">Item #{{ $index + 1 }}</strong>
                                <button type="button" class="btn btn-danger"
                                    style="padding: 0.25rem 0.75rem; font-size: 0.8rem;"
                                    data-remove-service-item>Hapus</button>
                            </div>

                            {{-- Field umum --}}
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="service-name-{{ $index }}">Nama Jasa <span style="color: red;">*</span></label>
                                    <input id="service-name-{{ $index }}" type="text" name="items[{{ $index }}][item_name]" class="form-control"
                                        value="{{ $oldItem['item_name'] ?? '' }}"
                                        placeholder="{{ $namePlaceholders[$category] }}" data-service-name required>
                                </div>
                                <div class="form-group">
                                    <label for="service-spec-{{ $index }}">Spesifikasi</label>
                                    <input id="service-spec-{{ $index }}" type="text" name="items[{{ $index }}][specification]"
                                        class="form-control" value="{{ $oldItem['specification'] ?? '' }}"
                                        placeholder="Detail tambahan (opsional)">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="service-quantity-{{ $index }}">Jumlah <span style="color: red;">*</span></label>
                                    <input id="service-quantity-{{ $index }}" type="number" name="items[{{ $index }}][quantity]" class="form-control"
                                        value="{{ $oldItem['quantity'] ?? 1 }}" min="1" data-service-quantity required>
                                    <small class="service-help">{{ $quantityHelp[$category] ?? 'Masukkan kuantitas pekerjaan yang menjadi dasar harga.' }}</small>
                                </div>
                                <div class="form-group">
                                    <label for="service-unit-{{ $index }}">Satuan <span style="color: red;">*</span></label>
                                    <input id="service-unit-{{ $index }}" type="text" name="items[{{ $index }}][unit]" class="form-control"
                                        value="{{ $oldItem['unit'] ?? 'Paket' }}" placeholder="Paket / Unit / Kegiatan"
                                        required>
                                    <small class="service-help">Satuan ukur, misalnya paket, unit, peserta, titik, atau hari.</small>
                                </div>
                                <div class="form-group">
                                    <label for="service-price-{{ $index }}">Estimasi Harga Satuan (Rp)</label>
                                    <input id="service-price-{{ $index }}" type="number" name="items[{{ $index }}][estimated_price_per_unit]"
                                        class="form-control" value="{{ $oldItem['estimated_price_per_unit'] ?? '' }}"
                                        min="0" step="0.01" data-service-price>
                                    <small class="service-help">Harga untuk satu satuan.</small>
                                </div>
                            </div>

                            {{-- Field spesifik kategori --}}
                            <div class="service-fields-wrapper">
                                <h4 class="section-title" style="margin-top: 0;">Detail Teknis Jasa: {{ $categoryLabel }}</h4>
                                @include('requests.partials.service-' . $category, ['index' => $index, 'oldItem' => $oldItem])
                            </div>

                            <p class="service-subtotal" aria-live="polite" data-service-subtotal>
                                Estimasi Subtotal: <strong>Belum dihitung</strong>
                            </p>

                            {{-- Field per-item --}}
                            <div class="section-divider">
                                <h4 class="section-title">Detail Pengajuan dan Anggaran</h4>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="service-unit-target-{{ $index }}">Unit Tujuan Layanan <span style="color: red;">*</span></label>
                                        @if ($canChooseUnit)
                                            <select id="service-unit-target-{{ $index }}" name="items[{{ $index }}][unit_id]" class="form-control" data-service-unit
                                                required>
                                                <option value="">Pilih Unit</option>
                                                @foreach ($units as $unit)
                                                    <option value="{{ $unit->id }}"
                                                        {{ ($oldItem['unit_id'] ?? '') == $unit->id ? 'selected' : '' }}>
                                                        {{ $unit->name }} ({{ $unit->category ?? '-' }})</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input id="service-unit-target-{{ $index }}" type="text" class="form-control"
                                                value="{{ $currentUnitName ?? '-' }}" disabled>
                                            <input type="hidden" name="items[{{ $index }}][unit_id]"
                                                value="{{ Auth::user()->unit_id }}">
                                        @endif
                                        <small class="service-help">Pilih unit yang akan menerima manfaat atau menjadi lokasi pelaksanaan layanan jasa ini.</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="service-priority-{{ $index }}">Prioritas <span style="color: red;">*</span></label>
                                        <select id="service-priority-{{ $index }}" name="items[{{ $index }}][priority]" class="form-control" required>
                                            @foreach ($priorities as $p)
                                                <option value="{{ $p }}"
                                                    {{ ($oldItem['priority'] ?? 'Normal') === $p ? 'selected' : '' }}>
                                                    {{ $p }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="service-reason-{{ $index }}">Alasan atau Latar Belakang Pengajuan <span style="color: red;">*</span></label>
                                    <textarea id="service-reason-{{ $index }}" name="items[{{ $index }}][reason]" class="form-control" rows="2"
                                        placeholder="Jelaskan kebutuhan layanan dan hasil yang diharapkan..." required>{{ $oldItem['reason'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-secondary" data-add-service-item style="margin-bottom: 1.5rem;">Tambah Item Jasa</button>

                <div class="btn-group">
                    <a href="{{ route('requests.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">Ajukan Jasa</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let itemIndex = {{ count($oldItems) }};
        const ACTIVE_SERVICE_CATEGORY = @json($category);
        const SERVICE_UI_CONFIG = @json($namePlaceholders);

        // Template field spesifik kategori dari <template>
        const SERVICE_FIELDS_TEMPLATE = document.getElementById('serviceFieldsTemplate').innerHTML;
        const UNIT_OPTIONS_HTML = document.getElementById('unitOptionsTemplate').innerHTML;
        const PRIORITY_OPTIONS_HTML = document.getElementById('priorityOptionsTemplate').innerHTML;

        function buildServiceFieldsHtml(index) {
            // Replace semua __INDEX__ di template dengan indeks sebenarnya
            return SERVICE_FIELDS_TEMPLATE.replace(/__INDEX__/g, index);
        }

        function addItemRow() {
            const container = document.getElementById('itemsContainer');
            const idx = itemIndex;
            const safeUnitName = String(window.CURRENT_UNIT.name).replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[char]);

            const unitField = window.CAN_CHOOSE_UNIT ?
                `<select id="service-unit-target-${idx}" name="items[${idx}][unit_id]" class="form-control" data-service-unit required>${UNIT_OPTIONS_HTML}</select>` :
                `<input id="service-unit-target-${idx}" type="text" class="form-control" value="${safeUnitName}" disabled>
                   <input type="hidden" name="items[${idx}][unit_id]" value="${window.CURRENT_UNIT.id}">`;

            const row = document.createElement('div');
            row.className = 'item-row';

            row.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <strong style="font-size: 0.9rem;">Item #${idx + 1}</strong>
                    <button type="button" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.8rem;" data-remove-service-item>Hapus</button>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="service-name-${idx}">Nama Jasa <span style="color:red;">*</span></label>
                        <input id="service-name-${idx}" type="text" name="items[${idx}][item_name]" class="form-control" placeholder="${SERVICE_UI_CONFIG[ACTIVE_SERVICE_CATEGORY]}" data-service-name required>
                    </div>
                    <div class="form-group">
                        <label for="service-spec-${idx}">Spesifikasi</label>
                        <input id="service-spec-${idx}" type="text" name="items[${idx}][specification]" class="form-control" placeholder="Detail tambahan (opsional)">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="service-quantity-${idx}">Jumlah <span style="color:red;">*</span></label>
                        <input id="service-quantity-${idx}" type="number" name="items[${idx}][quantity]" class="form-control" value="1" min="1" data-service-quantity required>
                        <small class="service-help">{{ $quantityHelp[$category] }}</small>
                    </div>
                    <div class="form-group">
                        <label for="service-unit-${idx}">Satuan <span style="color:red;">*</span></label>
                        <input id="service-unit-${idx}" type="text" name="items[${idx}][unit]" class="form-control" value="Paket" placeholder="Paket / Unit / Kegiatan" required>
                        <small class="service-help">Satuan ukur, misalnya paket, unit, peserta, titik, atau hari.</small>
                    </div>
                    <div class="form-group">
                        <label>Estimasi Harga Satuan (Rp)</label>
                        <input type="number" name="items[${idx}][estimated_price_per_unit]" class="form-control" min="0" step="0.01" data-service-price>
                        <small class="service-help">Harga untuk satu satuan.</small>
                    </div>
                </div>

                <div class="service-fields-wrapper">
                    <p class="section-title" style="margin-top: 0;">Detail Teknis Jasa: ${@json($categoryLabel)}</p>
                    ${buildServiceFieldsHtml(idx)}
                </div>

                <p class="service-subtotal" aria-live="polite" data-service-subtotal>Estimasi Subtotal: <strong>Belum dihitung</strong></p>

                <div class="section-divider">
                    <p class="section-title">Detail Pengajuan dan Anggaran</p>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="service-unit-target-${idx}">Unit Tujuan Layanan <span style="color:red;">*</span></label>
                            ${unitField}
                            <small class="service-help">Pilih unit yang akan menerima manfaat atau menjadi lokasi pelaksanaan layanan jasa ini.</small>
                        </div>
                        <div class="form-group">
                        <label for="service-priority-${idx}">Prioritas <span style="color:red;">*</span></label>
                        <select id="service-priority-${idx}" name="items[${idx}][priority]" class="form-control" required>
                                ${PRIORITY_OPTIONS_HTML}
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="service-reason-${idx}">Alasan atau Latar Belakang Pengajuan <span style="color:red;">*</span></label>
                        <textarea id="service-reason-${idx}" name="items[${idx}][reason]" class="form-control" rows="2" placeholder="Jelaskan kebutuhan layanan dan hasil yang diharapkan..." required></textarea>
                    </div>
                </div>
            `;

            container.appendChild(row);
            itemIndex++;
            updateSubtotal(row);
        }

        const formatRupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 2 });
        function updateSubtotal(row) {
            const quantityInput = row.querySelector('[data-service-quantity]');
            const priceInput = row.querySelector('[data-service-price]');
            const result = row.querySelector('[data-service-subtotal] strong');
            if (!quantityInput || !priceInput || !result) return;
            const quantity = Number(quantityInput.value);
            const price = priceInput.value === '' ? null : Number(priceInput.value);
            if (price === null || !Number.isFinite(price) || price < 0 || !Number.isInteger(quantity) || quantity < 1) {
                result.textContent = price === null ? 'Belum dihitung' : 'Periksa jumlah dan harga';
                return;
            }
            result.textContent = formatRupiah.format(quantity * price);
        }

        function validateDateRange(row) {
            const pairs = {
                pemeliharaan: ['start_date', 'end_date'],
                pelatihan: ['schedule_start', 'schedule_end'],
                sewa: ['start_date', 'end_date'],
            };
            const pair = pairs[ACTIVE_SERVICE_CATEGORY];
            if (!pair) return;
            const start = row.querySelector(`[name$="[${pair[0]}]"]`);
            const end = row.querySelector(`[name$="[${pair[1]}]"]`);
            if (!start || !end) return;
            end.min = start.value || '2020-01-01';
            end.max = '2099-12-31';
            end.setCustomValidity(end.value && start.value && end.value < start.value ? 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.' : '');
        }

        function updateRentalDuration(row) {
            if (ACTIVE_SERVICE_CATEGORY !== 'sewa') return;
            const start = row.querySelector('[data-rental-start]');
            const end = row.querySelector('[data-rental-end]');
            const duration = row.querySelector('[data-rental-duration]');
            const unit = row.querySelector('[name$="[duration_unit]"]');
            if (!start || !end || !duration || !unit) return;
            const isDays = unit.value === 'Hari';
            duration.readOnly = isDays;
            if (!isDays) {
                if (duration.dataset.autoCalculated === 'true') duration.value = '';
                delete duration.dataset.autoCalculated;
                return;
            }
            if (!start.value || !end.value || end.value < start.value) {
                if (duration.dataset.autoCalculated === 'true') duration.value = '';
                delete duration.dataset.autoCalculated;
                return;
            }
            const startDate = new Date(`${start.value}T00:00:00Z`);
            const endDate = new Date(`${end.value}T00:00:00Z`);
            duration.value = Math.floor((endDate - startDate) / 86400000) + 1;
            duration.dataset.autoCalculated = 'true';
        }

        function associateValidationErrors() {
            document.querySelectorAll('[data-validation-key]').forEach((error, errorIndex) => {
                const parts = error.dataset.validationKey.split('.');
                if (parts[0] !== 'items' || parts.length < 3) return;
                const itemIndex = parts[1];
                const inputName = `items[${itemIndex}]` + parts.slice(2).map(part => `[${part}]`).join('');
                const input = [...document.querySelectorAll('#serviceForm [name]')].find(field => field.name === inputName);
                if (!input) return;
                const errorId = `service-validation-error-${itemIndex}-${errorIndex}`;
                error.id = errorId;
                input.setAttribute('aria-invalid', 'true');
                const describedBy = new Set((input.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean));
                describedBy.add(errorId);
                input.setAttribute('aria-describedby', [...describedBy].join(' '));
            });
        }

        document.addEventListener('input', event => {
            const row = event.target.closest('.item-row');
            if (row && (event.target.matches('[data-service-quantity]') || event.target.matches('[data-service-price]'))) updateSubtotal(row);
            if (row && event.target.type === 'date') {
                row.querySelectorAll('input[type="date"]').forEach(d => d.setCustomValidity(''));
                validateDateRange(row);
            }
            if (row && (event.target.matches('[data-rental-start]') || event.target.matches('[data-rental-end]'))) updateRentalDuration(row);
        });
        document.addEventListener('change', event => {
            const row = event.target.closest('.item-row');
            if (row && event.target.type === 'date') {
                row.querySelectorAll('input[type="date"]').forEach(d => d.setCustomValidity(''));
                validateDateRange(row);
            }
            if (row && (event.target.matches('[data-rental-start]') || event.target.matches('[data-rental-end]') || event.target.matches('[name$="[duration_unit]"]'))) updateRentalDuration(row);
        });
        document.addEventListener('click', event => {
            if (event.target.closest('[data-add-service-item]')) addItemRow();
            const removeButton = event.target.closest('[data-remove-service-item]');
            if (removeButton && document.querySelectorAll('#itemsContainer .item-row').length > 1) removeButton.closest('.item-row')?.remove();
        });
        document.querySelectorAll('#itemsContainer .item-row').forEach(row => {
            updateSubtotal(row);
            validateDateRange(row);
            updateRentalDuration(row);
        });
        associateValidationErrors();

        // ==================== AUTO-SAVE DRAFT UNTUK SEMUA FORM JASA ====================
        (function () {
            const SVC_DRAFT_KEY = 'sinadas_service_draft_' + ACTIVE_SERVICE_CATEGORY;
            const formEl = document.getElementById('serviceForm');
            const statusEl = document.getElementById('svcDraftStatus');
            const clearBtn = document.getElementById('svcClearDraftBtn');
            const hasServerOld = {{ $errors->any() ? 'true' : 'false' }};
            let draftTimer = null;

            function collectServiceDraft() {
                const rows = Array.from(document.querySelectorAll('#itemsContainer .item-row'));
                return rows.map((row) => {
                    const fields = {};
                    row.querySelectorAll('input[name], select[name], textarea[name]').forEach((el) => {
                        if (!el.name || el.type === 'file') return;
                        // Simpan nama field relatif tanpa indeks (misal: [item_name] atau [service_data][location])
                        const relKey = el.name.replace(/^items\[\d+\]/, '');
                        fields[relKey] = el.value;
                    });
                    return fields;
                });
            }

            function saveServiceDraft() {
                if (!formEl) return;
                const payload = collectServiceDraft();
                const hasAnyValue = payload.some(row =>
                    Object.entries(row).some(([k, v]) => k !== '[quantity]' && k !== '[unit]' && k !== '[priority]' && String(v || '').trim() !== '')
                );
                if (!hasAnyValue) return;

                try {
                    localStorage.setItem(SVC_DRAFT_KEY, JSON.stringify(payload));
                    const now = new Date();
                    const hh = String(now.getHours()).padStart(2, '0');
                    const mm = String(now.getMinutes()).padStart(2, '0');
                    if (statusEl) statusEl.textContent = `Draft tersimpan otomatis (${hh}:${mm})`;
                    if (clearBtn) clearBtn.style.display = 'inline-flex';
                } catch (e) {}
            }

            function restoreServiceDraft() {
                if (hasServerOld || !formEl) return;
                try {
                    const raw = localStorage.getItem(SVC_DRAFT_KEY);
                    if (!raw) return;
                    const savedRows = JSON.parse(raw);
                    if (!Array.isArray(savedRows) || savedRows.length === 0) return;

                    // Tambahkan baris item jika draft memiliki lebih dari 1 item
                    while (document.querySelectorAll('#itemsContainer .item-row').length < savedRows.length) {
                        addItemRow();
                    }

                    const domRows = document.querySelectorAll('#itemsContainer .item-row');
                    savedRows.forEach((fields, idx) => {
                        const row = domRows[idx];
                        if (!row) return;
                        Object.entries(fields).forEach(([relKey, val]) => {
                            const target = Array.from(row.querySelectorAll('input[name], select[name], textarea[name]'))
                                .find(el => el.name.replace(/^items\[\d+\]/, '') === relKey);
                            if (target && val !== null && val !== undefined) {
                                target.value = val;
                            }
                        });

                        // Sinkronkan tampilan Searchable Asset Combobox bila ada asset_id tersimpan
                        const combo = row.querySelector('[data-asset-combo]');
                        const assetSelect = combo?.querySelector('[data-asset-select]');
                        const searchInp = combo?.querySelector('[data-asset-search]');
                        const clrBtn = combo?.querySelector('[data-asset-clear]');
                        if (assetSelect && assetSelect.value && searchInp) {
                            const opt = assetSelect.options[assetSelect.selectedIndex];
                            if (opt) {
                                searchInp.value = `${opt.dataset.code || ''} - ${opt.dataset.name || opt.textContent.trim()}`;
                                clrBtn?.classList.add('is-visible');
                            }
                            if (typeof window.fillAssetInfo === 'function') {
                                window.fillAssetInfo('', assetSelect);
                            }
                        }

                        updateSubtotal(row);
                        validateDateRange(row);
                        updateRentalDuration(row);
                    });

                    if (statusEl) statusEl.textContent = 'Draft sebelumnya dipulihkan';
                    if (clearBtn) clearBtn.style.display = 'inline-flex';
                } catch (e) {}
            }

            window.clearServiceFormDraft = function () {
                if (!confirm('Hapus draft pengajuan jasa yang tersimpan dan kosongkan form?')) return;
                localStorage.removeItem(SVC_DRAFT_KEY);
                window.location.reload();
            };

            function triggerDebouncedSave() {
                clearTimeout(draftTimer);
                draftTimer = setTimeout(saveServiceDraft, 450);
            }

            document.addEventListener('input', (e) => {
                if (e.target.closest('#serviceForm')) triggerDebouncedSave();
            });
            document.addEventListener('change', (e) => {
                if (e.target.closest('#serviceForm')) triggerDebouncedSave();
            });
            document.addEventListener('click', (e) => {
                if (e.target.closest('.asset-combo-option') || e.target.closest('.asset-combo-clear') || e.target.closest('[data-remove-service-item]')) {
                    triggerDebouncedSave();
                }
            });

            formEl?.addEventListener('submit', () => {
                document.querySelectorAll('#itemsContainer .item-row').forEach(validateDateRange);
                localStorage.removeItem(SVC_DRAFT_KEY);
            });

            restoreServiceDraft();
        })();
    </script>
@endpush
