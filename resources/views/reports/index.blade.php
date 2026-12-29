@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@push('styles')
<style>
    .rpt-wrap {
        padding: 1.5rem;
    }
    .rpt-filter-box {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 14px;
        padding: 1.25rem 1.4rem;
        margin-bottom: 1.5rem;
    }
    body.dark-mode .rpt-filter-box {
        background: #0f172a;
        border-color: #334155;
    }
    .rpt-filter-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 0.95rem;
    }
    .rpt-filter-head h4 {
        margin: 0;
        font-size: 0.96rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .rpt-presets {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.38rem;
    }
    .rpt-preset-btn {
        border: 1px solid var(--border-color, #cbd5e1);
        background: var(--card-bg, #ffffff);
        color: var(--text-primary);
        border-radius: 999px;
        padding: 0.28rem 0.72rem;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    body.dark-mode .rpt-preset-btn {
        background: #1e293b;
        border-color: #334155;
    }
    .rpt-preset-btn:hover {
        border-color: var(--primary-color, #2563eb);
        color: var(--primary-color, #2563eb);
    }
    .rpt-filter-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
        gap: 0.85rem;
        align-items: end;
    }
    .rpt-filter-row .form-group {
        margin: 0;
    }
    .rpt-filter-row .form-control {
        min-height: 42px;
        border-radius: 9px;
    }
    .rpt-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.15rem;
    }
    .rpt-card {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.35rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1rem;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .rpt-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    body.dark-mode .rpt-card {
        background: #0f172a;
        border-color: #334155;
    }
    .rpt-icon-badge {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
    }
    .rpt-card h4 {
        margin: 0 0 0.35rem;
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .rpt-card p {
        margin: 0;
        font-size: 0.84rem;
        line-height: 1.5;
        color: var(--text-secondary);
    }
    .rpt-card .form-group {
        margin-top: 0.85rem;
        margin-bottom: 0;
    }
    .rpt-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem;
        padding-top: 0.85rem;
        border-top: 1px dashed var(--border-color, #cbd5e1);
    }
    body.dark-mode .rpt-actions {
        border-top-color: #334155;
    }
    .rpt-actions .btn-preview-full {
        grid-column: 1 / -1;
    }
    .rpt-actions .btn {
        min-height: 42px;
        border-radius: 9px;
        font-size: 0.82rem;
        font-weight: 600;
        justify-content: center;
    }
    .rpt-empty {
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid var(--border-color, #cbd5e1);
        background: var(--card-bg, #ffffff);
        color: var(--text-secondary);
        text-align: center;
    }
    body.dark-mode .rpt-empty {
        background: #0f172a;
        border-color: #334155;
    }

    @media (max-width: 768px) {
        .rpt-wrap {
            padding: 1rem;
        }
        .rpt-filter-row {
            grid-template-columns: 1fr;
        }
        .rpt-filter-row .btn {
            width: 100%;
            min-height: 42px;
        }
    }
</style>
@endpush

@section('content')
<div class="data-table-container">
    <div class="table-header">
        <h3 class="table-title">Pusat Laporan &amp; Rekapitulasi</h3>
    </div>

    <div class="rpt-wrap">
        <div class="rpt-filter-box">
            <div class="rpt-filter-head">
                <h4>Filter Periode &amp; Cakupan Unit (Opsional)</h4>
                <div class="rpt-presets">
                    <button type="button" class="rpt-preset-btn" onclick="applyDatePreset('month')">Bulan Ini</button>
                    <button type="button" class="rpt-preset-btn" onclick="applyDatePreset('year')">Tahun Ini</button>
                    <button type="button" class="rpt-preset-btn" onclick="resetDateFilter()">Semua Periode</button>
                </div>
            </div>

            <div class="rpt-filter-row">
                <div class="form-group">
                    <label for="start_date">Dari Tanggal</label>
                    <input type="date" id="start_date" class="form-control">
                </div>
                <div class="form-group">
                    <label for="end_date">Sampai Tanggal</label>
                    <input type="date" id="end_date" class="form-control">
                </div>
                <div class="form-group">
                    <label for="report_paper_size">Ukuran Kertas PDF</label>
                    <select id="report_paper_size" class="form-control">
                        <option value="a4" selected>A4 — Standar (Default)</option>
                        <option value="f4">F4 / Folio (215 &times; 330 mm)</option>
                    </select>
                </div>
                @can('filter-report-units')
                    <div class="form-group">
                        <label for="report_unit_id">Unit Laporan</label>
                        <select id="report_unit_id" class="form-control">
                            <option value="">Semua unit sesuai kewenangan</option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endcan
                <button type="button" onclick="resetDateFilter()" class="btn btn-secondary" style="min-height: 42px;">Reset</button>
            </div>
            <p style="margin: 0.65rem 0 0; font-size: 0.78rem; color: var(--text-secondary);">
                Kosongkan tanggal jika ingin mencetak seluruh riwayat data tanpa batas periode.
            </p>
        </div>

        <div class="rpt-grid">
            @can('view-report', 'assets')
                <div class="rpt-card">
                    <div>
                        <span class="rpt-icon-badge" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                        </span>
                        <h4>Laporan Inventaris Aset</h4>
                        <p>Rekapitulasi lengkap seluruh unit aset fisik, lokasi penempatan, kondisi, dan status ketersediaan.</p>
                    </div>
                    <div class="rpt-actions">
                        <button type="button" onclick="previewReport('assets')" class="btn btn-primary btn-preview-full">Pratinjau &amp; Cetak</button>
                        <button type="button" onclick="exportReport('assets', 'pdf')" class="btn btn-danger">Unduh PDF</button>
                        <button type="button" onclick="exportReport('assets', 'excel')" class="btn btn-success">Unduh Excel</button>
                    </div>
                </div>
            @endcan

            @can('view-report', 'borrowing')
                <div class="rpt-card">
                    <div>
                        <span class="rpt-icon-badge" style="background: rgba(14, 165, 233, 0.12); color: #0284c7;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        </span>
                        <h4>Laporan Peminjaman</h4>
                        <p>Riwayat transaksi peminjaman, jadwal kembali, status keterlambatan, dan tindak lanjut ganti rugi.</p>
                    </div>
                    <div class="rpt-actions">
                        <button type="button" onclick="previewReport('borrowing')" class="btn btn-primary btn-preview-full">Pratinjau &amp; Cetak</button>
                        <button type="button" onclick="exportReport('borrowing', 'pdf')" class="btn btn-danger">Unduh PDF</button>
                        <button type="button" onclick="exportReport('borrowing', 'excel')" class="btn btn-success">Unduh Excel</button>
                    </div>
                </div>
            @endcan

            @can('view-report', 'maintenance')
                <div class="rpt-card">
                    <div>
                        <span class="rpt-icon-badge" style="background: rgba(245, 158, 11, 0.14); color: #d97706;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                        </span>
                        <h4>Laporan Pemeliharaan</h4>
                        <p>Catatan tiket pemeliharaan reguler, insiden emergensi, pelaksana teknis, dan rincian biaya.</p>
                    </div>
                    <div class="rpt-actions">
                        <button type="button" onclick="previewReport('maintenance')" class="btn btn-primary btn-preview-full">Pratinjau &amp; Cetak</button>
                        <button type="button" onclick="exportReport('maintenance', 'pdf')" class="btn btn-danger">Unduh PDF</button>
                        <button type="button" onclick="exportReport('maintenance', 'excel')" class="btn btn-success">Unduh Excel</button>
                    </div>
                </div>
            @endcan

            @can('view-report', 'financial')
                <div class="rpt-card">
                    <div>
                        <span class="rpt-icon-badge" style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                        </span>
                        <h4>Laporan Keuangan Aset</h4>
                        <p>Ringkasan nilai perolehan inventaris, realisasi anggaran pengadaan, biaya perawatan, dan ganti rugi.</p>
                    </div>
                    <div class="rpt-actions">
                        <button type="button" onclick="previewReport('financial')" class="btn btn-primary btn-preview-full">Pratinjau &amp; Cetak</button>
                        <button type="button" onclick="exportReport('financial', 'pdf')" class="btn btn-danger">Unduh PDF</button>
                        <button type="button" onclick="exportReport('financial', 'excel')" class="btn btn-success">Unduh Excel</button>
                    </div>
                </div>
            @endcan

            @can('view-report', 'intangible')
                <div class="rpt-card report-card-intangible" data-report-type="intangible">
                    <div>
                        <span class="rpt-icon-badge" style="background: rgba(139, 92, 246, 0.14); color: #7c3aed;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                        </span>
                        <h4>Laporan Aset Non-Fisik</h4>
                        <p>Rekap lisensi perangkat lunak, HAKI/paten, domain/hosting, serta status masa berlakunya.</p>
                        <div class="form-group">
                            <label for="report_category">Kategori Aset Non-Fisik</label>
                            <select id="report_category" class="form-control">
                                <option value="">Semua kategori</option>
                                @foreach (['Software', 'HAKI/Paten', 'Jurnal Ilmiah', 'Domain/Hosting', 'Kurikulum'] as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="rpt-actions">
                        <button type="button" onclick="previewReport('intangible')" class="btn btn-primary btn-preview-full">Pratinjau &amp; Cetak</button>
                        <button type="button" onclick="exportReport('intangible', 'pdf')" class="btn btn-danger">Unduh PDF</button>
                        <button type="button" onclick="exportReport('intangible', 'excel')" class="btn btn-success">Unduh Excel</button>
                    </div>
                </div>
            @endcan
        </div>

        @if ($allowedTypes->isEmpty())
            <div class="rpt-empty" style="margin-top: 1rem;">
                Anda tidak memiliki akses ke kategori laporan apapun.
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function applyDatePreset(range) {
    const now = new Date();
    const pad = n => String(n).padStart(2, '0');
    const today = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
    if (range === 'month') {
        document.getElementById('start_date').value = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-01`;
        document.getElementById('end_date').value = today;
    } else if (range === 'year') {
        document.getElementById('start_date').value = `${now.getFullYear()}-01-01`;
        document.getElementById('end_date').value = today;
    }
}

function resetDateFilter() {
    document.getElementById('start_date').value = '';
    document.getElementById('end_date').value = '';
    const unitSel = document.getElementById('report_unit_id');
    if (unitSel) unitSel.value = '';
    const paperSel = document.getElementById('report_paper_size');
    if (paperSel) paperSel.value = 'a4';
}

function exportReport(type, format) {
    const start = document.getElementById('start_date').value;
    const end = document.getElementById('end_date').value;
    const baseUrl = format === 'pdf' ? '{{ route('reports.export.pdf') }}' : '{{ route('reports.export.excel') }}';
    const params = new URLSearchParams();
    params.append('type', type);
    if (start) params.append('start_date', start);
    if (end) params.append('end_date', end);
    const category = document.getElementById('report_category')?.value;
    if (type === 'intangible' && category) params.append('category', category);
    const unit = document.getElementById('report_unit_id')?.value;
    if (unit) params.append('unit_id', unit);
    const paperSize = document.getElementById('report_paper_size')?.value;
    if (format === 'pdf' && paperSize && paperSize !== 'a4') params.append('paper_size', paperSize);
    window.location.href = `${baseUrl}?${params.toString()}`;
}

function previewReport(type) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('reports.generate') }}';
    const values = {
        _token: '{{ csrf_token() }}',
        type,
        start_date: document.getElementById('start_date').value,
        end_date: document.getElementById('end_date').value,
        category: type === 'intangible' ? (document.getElementById('report_category')?.value || '') : '',
        unit_id: document.getElementById('report_unit_id')?.value || ''
    };
    Object.entries(values).forEach(([name, value]) => {
        if (value === '') return;
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
}
</script>
@endpush