<div class="form-row">
    <div class="form-group">
        <label>Jumlah Peserta <span style="color: red;">*</span></label>
        <input type="number" name="items[{{ $index }}][service_data][participant_count]" class="form-control" min="1"
            value="{{ data_get($oldItem, 'service_data.participant_count', '') }}" required>
        <small class="service-help">Jumlah orang yang akan mengikuti pelatihan.</small>
    </div>
    <div class="form-group">
        <label>Target Sertifikasi <span style="color: red;">*</span></label>
        <input type="text" name="items[{{ $index }}][service_data][certification_target]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.certification_target', '') }}"
            placeholder="Contoh: MTCNA, CCNA, AWS Certified" required>
        <small class="service-help">Masukkan sertifikasi atau kompetensi yang ingin dicapai peserta.</small>
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label>Jadwal Mulai <span style="color: red;">*</span></label>
    <input type="date" min="2020-01-01" max="2099-12-31" name="items[{{ $index }}][service_data][schedule_start]" class="form-control"
        value="{{ data_get($oldItem, 'service_data.schedule_start', '') }}" required>
    </div>
    <div class="form-group">
        <label>Jadwal Selesai <span style="color: red;">*</span></label>
    <input type="date" min="2020-01-01" max="2099-12-31" name="items[{{ $index }}][service_data][schedule_end]" class="form-control"
        value="{{ data_get($oldItem, 'service_data.schedule_end', '') }}" required>
    </div>
    <div class="form-group">
        <label>Tempat Pelaksanaan</label>
        <input type="text" name="items[{{ $index }}][service_data][venue]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.venue', '') }}" placeholder="Contoh: Aula STTI">
        <small class="service-help">Tuliskan lokasi pelatihan atau penyelenggara bila sudah diketahui.</small>
    </div>
</div>
