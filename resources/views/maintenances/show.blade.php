@extends('layouts.app')
@section('title', 'Tiket Pemeliharaan')
@section('page-title', 'Tiket Pemeliharaan')
@section('content')
<div class="data-table-container" style="max-width:1100px;margin:auto">
    <div class="table-header"><h3 class="table-title">{{ $maintenance->maintenance_id }} · {{ $maintenance->type }}</h3><a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Kembali</a></div>
    <div style="padding:1.25rem">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <h3>{{ $maintenance->asset->name }} ({{ $maintenance->asset->asset_id }})</h3>
        <p>Unit: {{ $maintenance->asset->unit?->name ?? '-' }} · Lokasi: {{ $maintenance->asset->location_detail ?? $maintenance->asset->location ?? '-' }}</p>
        <p>Status: <span class="status-badge {{ $maintenance->status_badge_class }}">{{ $maintenance->status }}</span> · Dilaporkan oleh {{ $maintenance->recorder?->name ?? '-' }} pada {{ $maintenance->created_at?->format('d/m/Y H:i') }}</p>
        <p>{{ $maintenance->description }}</p>

        @php $incident = $maintenance->incident; @endphp
        @if($maintenance->type === 'Emergensi' && $incident)
            @php
                $detectedMinutes = $incident->created_at ? $incident->detected_at->diffInMinutes($incident->created_at) : null;
                $activationMinutes = $incident->detected_at && $incident->emergency_activated_at ? $incident->detected_at->diffInMinutes($incident->emergency_activated_at) : null;
            @endphp
            <section style="padding:1rem;background:#fff7ed;border-radius:8px;margin:1rem 0">
                <h4>Laporan Insiden Emergency</h4>
                <p>Deteksi: {{ $incident->detected_at?->format('d/m/Y H:i') }} · {{ $incident->location }} · Urgensi {{ $incident->urgency }}</p>
                <p>Kronologi: {{ $incident->chronology }}</p>
                <p>Kondisi: {{ $incident->incident_condition ?? '-' }} · Dampak: {{ $incident->operational_impact ?? '-' }}</p>
                <p>Konfirmasi unit: {{ $incident->unit_confirmed_at?->format('d/m/Y H:i') ?? 'Belum' }} · Aktivasi Sarpras: {{ $incident->emergency_activated_at?->format('d/m/Y H:i') ?? 'Belum' }}</p>
                @if($incident->emergency_activated_at)
                    <p>Indikator audit: deteksi {{ $detectedMinutes !== null && $detectedMinutes < 15 ? 'di bawah 15 menit' : 'di atas/tepat 15 menit' }}; aktivasi {{ $activationMinutes < 30 ? 'di bawah 30 menit' : 'di atas/tepat 30 menit' }}. Indikator ini tidak menjamin SLA otomatis.</p>
                @endif
                <p>Pelaksana: {{ $incident->technician_type ?? '-' }} · {{ $incident->technician?->name ?? $incident->technician_name ?? $incident->vendor_name ?? '-' }} {{ $incident->technician_contact ?? $incident->vendor_contact }}</p>
                <p>Tindakan darurat: {{ $incident->emergency_actions ?? '-' }}</p>
                <p>Rekomendasi: {{ $incident->recommendation ?? '-' }} · Keputusan Rektor: {{ $incident->rector_decision ?? 'Menunggu review' }}</p>
                @if($incident->rector_notes)<p>Catatan Rektor: {{ $incident->rector_notes }}</p>@endif
            </section>
        @endif

        @if($maintenance->type !== 'Emergensi' && $maintenance->status === 'Menunggu Verifikasi')
            @can('verify', $maintenance)
                <form method="POST" action="{{ route('maintenances.verify', $maintenance) }}" class="form-row">@csrf
                    <select name="decision" required class="form-control"><option value="Diterima">Terima</option><option value="Ditolak">Tolak</option></select>
                    <input name="verification_notes" class="form-control" placeholder="Catatan pemeriksaan">
                    <button class="btn btn-primary">Simpan keputusan</button>
                </form>
            @endcan
        @endif

        @if($maintenance->type === 'Emergensi' && $maintenance->status === 'Menunggu Konfirmasi Unit')
            @can('confirmEmergency', $maintenance)
                <form method="POST" action="{{ route('maintenances.confirm-emergency', $maintenance) }}" style="margin:1rem 0">@csrf
                    <label><input type="checkbox" name="secure_area" value="1" required> Area kejadian telah ditinjau/diamankan</label>
                    <input name="notes" class="form-control" placeholder="Catatan pemeriksaan lapangan">
                    <button class="btn btn-primary">Konfirmasi insiden</button>
                </form>
            @endcan
        @endif

        @if($maintenance->type === 'Emergensi' && $maintenance->status === 'Terkonfirmasi')
            @can('activateEmergency', $maintenance)
                <form method="POST" action="{{ route('maintenances.activate-emergency', $maintenance) }}" class="form-row">@csrf
                    <select name="priority" class="form-control"><option>Rendah</option><option>Sedang</option><option>Tinggi</option><option>Kritis</option></select>
                    <input name="vendor_name" class="form-control" placeholder="Vendor eksternal (opsional)">
                    <input name="vendor_contact" class="form-control" placeholder="Kontak vendor">
                    <button class="btn btn-warning">Aktifkan respons darurat</button>
                </form>
            @endcan
        @endif

        @can('update', $maintenance)
            <form method="POST" action="{{ route('maintenances.update', $maintenance) }}" style="margin:1.25rem 0">@csrf @method('PUT')
                <h4>{{ $maintenance->type === 'Emergensi' ? 'Catatan Penanganan' : 'Progres Pemeliharaan' }}</h4>
                <div class="form-row">
                    <select name="status" class="form-control" required>
                        @foreach(($maintenance->type === 'Emergensi' ? ['Dalam Penanganan','Menunggu Komponen','Laporan Menunggu Review Ketua STTI'] : ['Diterima','Dalam Proses','Menunggu Komponen','Selesai']) as $status)
                            @if($status === $maintenance->status || in_array($status, ($maintenance->type === 'Emergensi' ? ['Dalam Penanganan','Menunggu Komponen','Laporan Menunggu Review Ketua STTI'] : ['Diterima','Dalam Proses','Menunggu Komponen','Selesai']), true))<option value="{{ $status }}" @selected($maintenance->status === $status)>{{ $status }}</option>@endif
                        @endforeach
                    </select>
                    <input name="completion_condition" class="form-control" list="conditions" placeholder="Kondisi akhir (wajib saat selesai/laporan)">
                    @if($maintenance->type !== 'Emergensi')<input name="technician" class="form-control" value="{{ old('technician', $maintenance->technician) }}" placeholder="Teknisi / pelaksana">@endif
                    <datalist id="conditions"><option>Baik</option><option>Rusak Ringan</option><option>Rusak Berat</option><option>Tidak Layak Pakai</option></datalist>
                </div>
                <div class="form-row">
                    <select name="incident[technician_type]" class="form-control"><option value="">Pelaksana</option><option>Internal</option><option>Eksternal</option></select>
                    <select name="incident[technician_user_id]" class="form-control"><option value="">Pilih teknisi internal</option>@foreach($technicians as $technician)<option value="{{ $technician->id }}">{{ $technician->name }}</option>@endforeach</select>
                    <input name="incident[technician_name]" class="form-control" placeholder="Nama teknisi/vendor">
                    <input name="incident[technician_contact]" class="form-control" placeholder="Kontak teknisi/vendor">
                </div>
                <input name="incident[emergency_actions]" class="form-control" placeholder="Tindakan darurat / pekerjaan">
                @if($maintenance->type === 'Emergensi')
                    <select name="incident[recommendation]" class="form-control"><option value="">Pilih rekomendasi (wajib untuk review)</option><option>Kembali Beroperasi</option><option>Perlu Penggantian Aset Baru</option><option>Rekomendasi Penghapusan Aset</option></select>
                @endif
                <div class="form-group"><label>Rincian biaya</label>
                    <div id="cost-items"><div class="form-row cost-item"><select name="cost_items[0][category]" class="form-control"><option>Jasa</option><option>Komponen</option><option>Lainnya</option></select><input name="cost_items[0][description]" class="form-control" placeholder="Deskripsi item"><input name="cost_items[0][quantity]" type="number" step="0.01" min="0.01" class="form-control" placeholder="Jumlah"><input name="cost_items[0][unit_price]" type="number" step="0.01" min="0" class="form-control" placeholder="Harga satuan"></div></div>
                    <button type="button" class="btn btn-secondary" id="add-cost-item">Tambah rincian biaya</button>
                    <small>Total dihitung di server dari rincian item.</small>
                </div>
                <textarea name="completion_notes" class="form-control" placeholder="Catatan penyelesaian/tindakan"></textarea>
                <button class="btn btn-success">Simpan progres</button>
            </form>
        @endcan

        @if($maintenance->status === 'Laporan Menunggu Review Ketua STTI')
            @can('decideEmergency', $maintenance)
                <form method="POST" action="{{ route('maintenances.emergency-decision', $maintenance) }}" class="form-row">@csrf
                    <select name="decision" class="form-control"><option>Disetujui</option><option>Perlu Tindak Lanjut</option></select>
                    <input name="notes" class="form-control" required placeholder="Keputusan/catatan Ketua STTI">
                    <button class="btn btn-primary">Catat keputusan</button>
                </form>
            @endcan
        @endif

        <section style="margin:1.25rem 0"><h4>Lampiran Privat</h4>
            @can('attach', $maintenance)
                <form method="POST" enctype="multipart/form-data" action="{{ route('maintenances.attachments.store', $maintenance) }}" class="form-row">@csrf
                    <select name="category" class="form-control"><option>Foto Insiden</option><option>Foto Perbaikan</option><option>Invoice</option><option>Bukti Transaksi</option><option>Dokumen Lain</option></select>
                    <input type="file" name="file" accept="image/jpeg,image/png,application/pdf" required class="form-control">
                    <button class="btn btn-secondary">Unggah</button>
                </form>
            @endcan
            @foreach($maintenance->attachments as $attachment)
                <p>{{ $attachment->category }} — <a href="{{ route('maintenances.attachments.download', [$maintenance, $attachment]) }}">{{ $attachment->original_name }}</a></p>
            @endforeach
        </section>
        <section><h4>Rincian biaya</h4><ul>@forelse($maintenance->costItems as $item)<li>{{ $item->category }}: {{ $item->description }} × {{ $item->quantity }} — Rp {{ number_format($item->subtotal,0,',','.') }}</li>@empty<li>Belum ada rincian biaya.</li>@endforelse</ul><strong>Total: Rp {{ number_format($maintenance->cost,0,',','.') }}</strong></section>
        <section><h4>Riwayat</h4>@foreach($maintenance->logs as $log)<p>{{ $log->created_at?->format('d/m/Y H:i') }} · {{ $log->user?->name ?? 'Sistem' }} · {{ $log->old_status }} → {{ $log->new_status }} · {{ $log->notes }}</p>@endforeach</section>
        <div class="btn-group">
            @if($maintenance->status === 'Selesai')<a class="btn btn-secondary" href="{{ route('maintenances.pdf', [$maintenance, 'record']) }}">Berita Acara PDF</a>@endif
            @if($maintenance->type === 'Emergensi' && $maintenance->incident?->rector_decided_at)<a class="btn btn-secondary" href="{{ route('maintenances.pdf', [$maintenance, 'emergency']) }}">Laporan Insiden PDF</a>@endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('add-cost-item')?.addEventListener('click', () => {
        const container = document.getElementById('cost-items');
        const index = container.querySelectorAll('.cost-item').length;
        const row = document.createElement('div');
        row.className = 'form-row cost-item';
        row.innerHTML = `<select name="cost_items[${index}][category]" class="form-control"><option>Jasa</option><option>Komponen</option><option>Lainnya</option></select><input name="cost_items[${index}][description]" class="form-control" placeholder="Deskripsi item"><input name="cost_items[${index}][quantity]" type="number" step="0.01" min="0.01" class="form-control" placeholder="Jumlah"><input name="cost_items[${index}][unit_price]" type="number" step="0.01" min="0" class="form-control" placeholder="Harga satuan">`;
        container.appendChild(row);
    });
</script>
@endpush
