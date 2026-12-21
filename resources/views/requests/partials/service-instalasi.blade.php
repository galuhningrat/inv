<div class="form-row">
    <div class="form-group">
        <label for="installation-location-{{ $index }}">Lokasi Instalasi <span style="color: red;">*</span></label>
        <input id="installation-location-{{ $index }}" type="text" name="items[{{ $index }}][service_data][location]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.location', '') }}" placeholder="Contoh: Gedung A Lt. 3" required>
        <small class="service-help">Tuliskan gedung, lantai, ruangan, atau titik lokasi instalasi.</small>
    </div>
    <div class="form-group">
        <label for="installation-date-{{ $index }}">Target Tanggal Selesai <span style="color: red;">*</span></label>
        <input id="installation-date-{{ $index }}" type="date" min="2020-01-01" max="2099-12-31" name="items[{{ $index }}][service_data][target_date]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.target_date', '') }}" required>
    </div>
</div>
<div class="form-group">
    <label for="installation-scope-{{ $index }}">Ruang Lingkup Instalasi</label>
    <textarea id="installation-scope-{{ $index }}" name="items[{{ $index }}][service_data][installation_scope]" class="form-control" rows="2"
        placeholder="Contoh: Pemasangan 5 unit AC + instalasi kabel">{{ data_get($oldItem, 'service_data.installation_scope', '') }}</textarea>
    <small class="service-help">Jelaskan pekerjaan, jumlah titik, material, dan hasil yang diharapkan.</small>
</div>
