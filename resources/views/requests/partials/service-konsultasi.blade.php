<div class="form-row">
    <div class="form-group">
        <label>Topik Konsultasi <span style="color: red;">*</span></label>
        <input type="text" name="items[{{ $index }}][service_data][topic]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.topic', '') }}"
            placeholder="Contoh: Audit Keamanan Jaringan" required>
        <small class="service-help">Jelaskan bidang atau permasalahan yang membutuhkan pendampingan ahli.</small>
    </div>
    <div class="form-group">
        <label>Durasi Konsultasi (Hari) <span style="color: red;">*</span></label>
        <input type="number" name="items[{{ $index }}][service_data][duration_days]" class="form-control" min="1"
            value="{{ data_get($oldItem, 'service_data.duration_days', '') }}" required>
        <small class="service-help">Masukkan perkiraan jumlah hari kegiatan konsultasi.</small>
    </div>
</div>
<div class="form-group">
    <label>Target Output</label>
    <textarea name="items[{{ $index }}][service_data][output_target]" class="form-control" rows="2"
        placeholder="Contoh: Laporan audit + rekomendasi perbaikan">{{ data_get($oldItem, 'service_data.output_target', '') }}</textarea>
    <small class="service-help">Tuliskan hasil akhir yang diharapkan dari konsultasi.</small>
</div>
