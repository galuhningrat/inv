<style>
    .asset-combo {
        position: relative;
        width: 100%;
    }
    .asset-combo-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .asset-combo-search {
        padding-right: 2.3rem !important;
    }
    .asset-combo-clear {
        position: absolute;
        right: 0.55rem;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        border: none;
        border-radius: 50%;
        background: var(--light-bg, #e2e8f0);
        color: var(--text-secondary, #475569);
        font-size: 0.9rem;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
    }
    .asset-combo-clear.is-visible {
        display: inline-flex;
    }
    .asset-combo-dropdown {
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        max-height: 290px;
        overflow-y: auto;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        z-index: 9995;
        display: none;
    }
    .asset-combo-dropdown.is-open {
        display: block;
    }
    .asset-combo-meta {
        padding: 0.42rem 0.75rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-secondary, #64748b);
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        position: sticky;
        top: 0;
    }
    .asset-combo-option {
        padding: 0.58rem 0.8rem;
        cursor: pointer;
        border-bottom: 1px solid var(--border-color, #f1f5f9);
        transition: background 0.12s ease;
    }
    .asset-combo-option:last-child {
        border-bottom: none;
    }
    .asset-combo-option:hover,
    .asset-combo-option.is-highlighted {
        background: rgba(37, 99, 235, 0.09);
    }
    .asset-combo-option.is-selected {
        background: rgba(37, 99, 235, 0.14);
    }
    .asset-combo-opt-main {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--text-primary, #0f172a);
        line-height: 1.35;
    }
    .asset-combo-opt-code {
        color: var(--primary-color, #2563eb);
        font-variant-numeric: tabular-nums;
    }
    .asset-combo-opt-sub {
        font-size: 0.74rem;
        color: var(--text-secondary, #64748b);
        margin-top: 0.15rem;
    }
    .asset-combo-empty {
        padding: 1rem 0.85rem;
        text-align: center;
        font-size: 0.82rem;
        color: var(--text-secondary, #64748b);
    }
    body.dark-mode .asset-combo-dropdown {
        background: #1e293b;
        border-color: #334155;
    }
    body.dark-mode .asset-combo-meta {
        background: #0f172a;
        border-bottom-color: #334155;
    }
    body.dark-mode .asset-combo-option {
        border-bottom-color: #334155;
    }
</style>

<div class="form-row">
    <div class="form-group">
        <label for="maintenance-asset-search-{{ $index }}">Aset yang Ingin Diperbaiki / Dipelihara <span style="color: #dc2626;">*</span></label>

        <div class="asset-combo" data-asset-combo>
            <div class="asset-combo-input-wrap">
                <input
                    id="maintenance-asset-search-{{ $index }}"
                    type="text"
                    class="form-control asset-combo-search"
                    data-asset-search
                    placeholder="Ketik kode aset, nama barang, atau lokasi (misal: TI 0849 atau nRF)..."
                    autocomplete="off"
                    role="combobox"
                    aria-expanded="false"
                    aria-autocomplete="list"
                >
                <button type="button" class="asset-combo-clear" data-asset-clear title="Hapus pilihan aset" aria-label="Hapus pilihan aset">&times;</button>
            </div>

            <div class="asset-combo-dropdown" data-asset-dropdown role="listbox"></div>

            {{-- Select tersembunyi sebagai sumber data & pengirim nilai valid ke backend --}}
            <select
                id="maintenance-asset-{{ $index }}"
                name="items[{{ $index }}][service_data][asset_id]"
                data-asset-select
                required
                tabindex="-1"
                aria-hidden="true"
                style="position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none;"
            >
                <option value="">-- Pilih Aset --</option>
                @foreach ($assets as $asset)
                    <option value="{{ $asset->id }}"
                        data-code="{{ $asset->asset_id }}"
                        data-name="{{ $asset->name }}"
                        data-location="{{ $asset->location ?? '-' }}"
                        data-brand="{{ $asset->brand ?? '-' }}"
                        {{ (string) data_get($oldItem, 'service_data.asset_id', '') === (string) $asset->id ? 'selected' : '' }}>
                        {{ $asset->asset_id }} - {{ $asset->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <small class="service-help">Ketik beberapa kata kunci sekaligus (urutan bebas), lalu klik aset pada daftar.</small>
    </div>

    <div class="form-group">
        <label for="maintenance-type-{{ $index }}">Jenis Pemeliharaan <span style="color: #dc2626;">*</span></label>
        <select id="maintenance-type-{{ $index }}" name="items[{{ $index }}][service_data][maintenance_type]" class="form-control" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="Preventif" {{ data_get($oldItem, 'service_data.maintenance_type') === 'Preventif' ? 'selected' : '' }}>Preventif (Pencegahan / Rutin)</option>
            <option value="Kuratif (Ringan)" {{ data_get($oldItem, 'service_data.maintenance_type') === 'Kuratif (Ringan)' ? 'selected' : '' }}>Kuratif (Ringan) - Perbaikan</option>
            <option value="Emergency" {{ data_get($oldItem, 'service_data.maintenance_type') === 'Emergency' ? 'selected' : '' }}>Emergency - Darurat</option>
        </select>
    </div>
</div>

{{-- Info Aset (auto-fill, read-only) --}}
<div
    style="background: var(--light-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 0.75rem 1rem; margin-bottom: 0.75rem; font-size: 0.85rem;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
        <div>
            <span style="color: var(--text-secondary);">Kode Aset:</span>
            <strong data-asset-code>-</strong>
        </div>
        <div>
            <span style="color: var(--text-secondary);">Lokasi Aset:</span>
            <strong data-asset-location>-</strong>
        </div>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="maintenance-location-{{ $index }}">Lokasi Spesifik / Detail Penempatan <span style="color: #dc2626;">*</span></label>
        <input id="maintenance-location-{{ $index }}" type="text" name="items[{{ $index }}][service_data][location]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.location', '') }}"
            placeholder="Contoh: Lab Komputer 2, Rak B3" required>
        <small class="service-help">Lokasi dapat mengikuti data aset; ubah bila pekerjaan dilakukan di lokasi berbeda.</small>
    </div>
</div>

<div class="form-group">
    <label for="maintenance-description-{{ $index }}">Deskripsi Kerusakan atau Rencana Pemeliharaan</label>
    <textarea id="maintenance-description-{{ $index }}" name="items[{{ $index }}][service_data][damage_description]" class="form-control" rows="2"
        placeholder="Contoh: Layar berkedip, perlu cek kabel display dan grounding">{{ data_get($oldItem, 'service_data.damage_description', '') }}</textarea>
    <small class="service-help">Jelaskan kondisi aset, gejala, tindakan perbaikan, atau pekerjaan yang dibutuhkan.</small>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="maintenance-start-{{ $index }}">Tanggal Mulai <span style="color: #dc2626;">*</span></label>
        <input id="maintenance-start-{{ $index }}" type="date" min="2020-01-01" max="2099-12-31" name="items[{{ $index }}][service_data][start_date]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.start_date', '') }}" required>
    </div>
    <div class="form-group">
        <label for="maintenance-end-{{ $index }}">Tanggal Selesai <span style="color: #dc2626;">*</span></label>
        <input id="maintenance-end-{{ $index }}" type="date" min="2020-01-01" max="2099-12-31" name="items[{{ $index }}][service_data][end_date]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.end_date', '') }}" required>
    </div>
</div>

<div class="form-group">
    <label for="maintenance-notes-{{ $index }}">Catatan Tambahan</label>
    <textarea id="maintenance-notes-{{ $index }}" name="items[{{ $index }}][service_data][notes]" class="form-control" rows="2"
        placeholder="Catatan tambahan yang belum dijelaskan di atas (opsional)">{{ data_get($oldItem, 'service_data.notes', '') }}</textarea>
</div>

@push('scripts')
    <script>
        (function () {
            if (window.__sinadasAssetComboReady) return;
            window.__sinadasAssetComboReady = true;

            function escapeHtml(str) {
                return String(str ?? '').replace(/[&<>"']/g, ch => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
                })[ch]);
            }

            // Algoritma Multi-Token Prefix + Substring Weighted Ranking
            function searchAssetsRanked(items, rawQuery, limit = 30) {
                const q = String(rawQuery || '').trim().toLowerCase();
                if (!q) {
                    return { total: items.length, results: items.slice(0, limit) };
                }
                const tokens = q.split(/\s+/).filter(Boolean);
                const scored = [];

                for (let i = 0; i < items.length; i++) {
                    const it = items[i];
                    let matchedAll = true;
                    for (let t = 0; t < tokens.length; t++) {
                        if (!it.haystack.includes(tokens[t])) {
                            matchedAll = false;
                            break;
                        }
                    }
                    if (!matchedAll) continue;

                    let score = 10;
                    if (it.codeLower.startsWith(q)) score += 100;
                    else if (it.codeLower.includes(q)) score += 80;
                    if (it.nameLower.startsWith(q)) score += 60;
                    else if (it.nameLower.includes(q)) score += 40;
                    if (it.locationLower.includes(q)) score += 20;

                    for (let t = 0; t < tokens.length; t++) {
                        if (it.codeLower.startsWith(tokens[t])) score += 25;
                        else if (it.codeLower.includes(tokens[t])) score += 15;
                    }
                    scored.push({ item: it, score });
                }

                scored.sort((a, b) => b.score - a.score || a.item.codeLower.localeCompare(b.item.codeLower));
                return {
                    total: scored.length,
                    results: scored.slice(0, limit).map(s => s.item)
                };
            }

            function getComboItems(selectEl) {
                if (!selectEl._cachedComboItems) {
                    selectEl._cachedComboItems = Array.from(selectEl.options)
                        .filter(opt => opt.value !== '')
                        .map(opt => {
                            const code = opt.dataset.code || '';
                            const name = opt.dataset.name || opt.textContent.trim();
                            const location = opt.dataset.location || '-';
                            const brand = opt.dataset.brand || '-';
                            return {
                                id: opt.value,
                                code,
                                name,
                                location,
                                brand,
                                codeLower: code.toLowerCase(),
                                nameLower: name.toLowerCase(),
                                locationLower: location.toLowerCase(),
                                haystack: `${code} ${name} ${location} ${brand}`.toLowerCase()
                            };
                        });
                }
                return selectEl._cachedComboItems;
            }

            window.fillAssetInfo = function (index, selectEl) {
                const opt = selectEl.options[selectEl.selectedIndex];
                const row = selectEl.closest('.item-row');
                const codeEl = row?.querySelector('[data-asset-code]');
                const locEl = row?.querySelector('[data-asset-location]');
                if (codeEl) codeEl.textContent = opt?.dataset?.code || '-';
                if (locEl) locEl.textContent = opt?.dataset?.location || '-';

                const locInput = row?.querySelector('input[name*="[service_data][location]"]');
                if (locInput) {
                    const currentVal = locInput.value.trim();
                    const isAutoFilled = locInput.dataset.autofilled === 'true';
                    if (currentVal === '' || isAutoFilled) {
                        locInput.value = opt?.dataset?.location && opt.dataset.location !== '-' ? opt.dataset.location : '';
                        locInput.dataset.autofilled = 'true';
                    }
                }
            };

            function renderComboDropdown(combo, query = '') {
                const selectEl = combo.querySelector('[data-asset-select]');
                const dropdown = combo.querySelector('[data-asset-dropdown]');
                const searchInput = combo.querySelector('[data-asset-search]');
                if (!selectEl || !dropdown) return;

                const allItems = getComboItems(selectEl);
                const { total, results } = searchAssetsRanked(allItems, query, 30);
                const selectedId = selectEl.value;
                combo._highlightedIndex = results.length > 0 ? 0 : -1;

                if (results.length === 0) {
                    dropdown.innerHTML = `<div class="asset-combo-empty">Tidak ada aset yang cocok dengan kata kunci "<strong>${escapeHtml(query)}</strong>".</div>`;
                } else {
                    const metaText = query.trim()
                        ? `Menampilkan ${results.length} dari ${total} aset cocok`
                        : `Menampilkan ${results.length} dari ${total} total aset (ketik untuk menyaring)`;
                    const rowsHtml = results.map((it, idx) => `
                        <div class="asset-combo-option ${it.id === selectedId ? 'is-selected' : ''} ${idx === 0 ? 'is-highlighted' : ''}" role="option" data-asset-option-id="${escapeHtml(it.id)}" data-opt-idx="${idx}">
                            <div class="asset-combo-opt-main">
                                <span class="asset-combo-opt-code">${escapeHtml(it.code)}</span> - ${escapeHtml(it.name)}
                            </div>
                            <div class="asset-combo-opt-sub">
                                Lokasi: ${escapeHtml(it.location)}${it.brand && it.brand !== '-' ? ' | Merek: ' + escapeHtml(it.brand) : ''}
                            </div>
                        </div>
                    `).join('');
                    dropdown.innerHTML = `<div class="asset-combo-meta">${metaText}</div>${rowsHtml}`;
                }

                dropdown.classList.add('is-open');
                searchInput?.setAttribute('aria-expanded', 'true');
            }

            function closeComboDropdown(combo) {
                const dropdown = combo.querySelector('[data-asset-dropdown]');
                const searchInput = combo.querySelector('[data-asset-search]');
                dropdown?.classList.remove('is-open');
                searchInput?.setAttribute('aria-expanded', 'false');
            }

            function selectComboAsset(combo, assetId) {
                const selectEl = combo.querySelector('[data-asset-select]');
                const searchInput = combo.querySelector('[data-asset-search]');
                const clearBtn = combo.querySelector('[data-asset-clear]');
                if (!selectEl || !searchInput) return;

                selectEl.value = assetId;
                const opt = selectEl.options[selectEl.selectedIndex];
                if (assetId && opt) {
                    searchInput.value = `${opt.dataset.code || ''} - ${opt.dataset.name || opt.textContent.trim()}`;
                    clearBtn?.classList.add('is-visible');
                } else {
                    searchInput.value = '';
                    clearBtn?.classList.remove('is-visible');
                }
                window.fillAssetInfo('', selectEl);
                closeComboDropdown(combo);
            }

            // Event Delegation agar item awal maupun item baru (+ Tambah Item Jasa) langsung aktif
            document.addEventListener('focusin', (e) => {
                const searchInput = e.target.closest('[data-asset-search]');
                if (!searchInput) return;
                const combo = searchInput.closest('[data-asset-combo]');
                const selectEl = combo?.querySelector('[data-asset-select]');
                const initialQuery = selectEl?.value ? '' : searchInput.value;
                renderComboDropdown(combo, initialQuery);
            });

            document.addEventListener('input', (e) => {
                if (e.target.matches('input[name*="[service_data][location]"]')) {
                    e.target.dataset.autofilled = 'false';
                    return;
                }
                const searchInput = e.target.closest('[data-asset-search]');
                if (!searchInput) return;
                const combo = searchInput.closest('[data-asset-combo]');
                const clearBtn = combo?.querySelector('[data-asset-clear]');
                const selectEl = combo?.querySelector('[data-asset-select]');
                if (selectEl && selectEl.value) {
                    selectEl.value = '';
                    window.fillAssetInfo('', selectEl);
                }
                clearBtn?.classList.toggle('is-visible', searchInput.value.trim().length > 0);
                renderComboDropdown(combo, searchInput.value);
            });

            document.addEventListener('keydown', (e) => {
                const searchInput = e.target.closest('[data-asset-search]');
                if (!searchInput) return;
                const combo = searchInput.closest('[data-asset-combo]');
                const dropdown = combo?.querySelector('[data-asset-dropdown]');
                if (!dropdown || !dropdown.classList.contains('is-open')) return;

                const options = Array.from(dropdown.querySelectorAll('.asset-combo-option'));
                if (e.key === 'Escape') {
                    closeComboDropdown(combo);
                    return;
                }
                if (options.length === 0) return;

                let idx = typeof combo._highlightedIndex === 'number' ? combo._highlightedIndex : 0;
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    idx = (idx + 1) % options.length;
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    idx = (idx - 1 + options.length) % options.length;
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const chosen = options[idx] || options[0];
                    if (chosen) selectComboAsset(combo, chosen.dataset.assetOptionId);
                    return;
                } else {
                    return;
                }

                combo._highlightedIndex = idx;
                options.forEach((el, i) => el.classList.toggle('is-highlighted', i === idx));
                options[idx]?.scrollIntoView({ block: 'nearest' });
            });

            document.addEventListener('click', (e) => {
                const optEl = e.target.closest('.asset-combo-option');
                if (optEl) {
                    const combo = optEl.closest('[data-asset-combo]');
                    selectComboAsset(combo, optEl.dataset.assetOptionId);
                    return;
                }
                const clearBtn = e.target.closest('[data-asset-clear]');
                if (clearBtn) {
                    const combo = clearBtn.closest('[data-asset-combo]');
                    selectComboAsset(combo, '');
                    combo?.querySelector('[data-asset-search]')?.focus();
                    return;
                }
                document.querySelectorAll('[data-asset-combo]').forEach(combo => {
                    if (!combo.contains(e.target)) closeComboDropdown(combo);
                });
            });

            // Pulihkan tampilan input jika old input sudah terpilih saat halaman dimuat
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('[data-asset-combo]').forEach(combo => {
                    const selectEl = combo.querySelector('[data-asset-select]');
                    if (selectEl && selectEl.value) {
                        selectComboAsset(combo, selectEl.value);
                    }
                });
            });
        })();
    </script>
@endpush