<div class="form-row">
    <div class="form-group">
        <label>Tanggal Mulai Sewa <span style="color: red;">*</span></label>
        <input type="date" min="2020-01-01" max="2099-12-31" name="items[{{ $index }}][service_data][start_date]" class="form-control" data-rental-start value="{{ data_get($oldItem, 'service_data.start_date', '') }}" required>
    </div>
    <div class="form-group">
        <label>Tanggal Selesai Sewa <span style="color: red;">*</span></label>
        <input type="date" min="2020-01-01" max="2099-12-31" name="items[{{ $index }}][service_data][end_date]" class="form-control" data-rental-end value="{{ data_get($oldItem, 'service_data.end_date', '') }}" required>
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label>Durasi <span style="color: red;">*</span></label>
        <input type="number" name="items[{{ $index }}][service_data][duration]" class="form-control" min="1" data-rental-duration value="{{ data_get($oldItem, 'service_data.duration', '') }}" required>
        <small class="service-help">Durasi Hari dihitung inklusif dari tanggal mulai sampai tanggal selesai. Untuk satuan lain, masukkan durasi sesuai kesepakatan penyedia.</small>
    </div>
    <div class="form-group">
        <label>Satuan Durasi <span style="color: red;">*</span></label>
        <select name="items[{{ $index }}][service_data][duration_unit]" class="form-control" required>
            <option value="Hari" {{ data_get($oldItem, 'service_data.duration_unit', 'Hari') === 'Hari' ? 'selected' : '' }}>Hari</option>
            @foreach (['Hari', 'Minggu', 'Bulan', 'Tahun'] as $unit)
                @if ($unit !== 'Hari')
                    <option value="{{ $unit }}" {{ data_get($oldItem, 'service_data.duration_unit') === $unit ? 'selected' : '' }}>{{ $unit }}</option>
                @endif
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>Tujuan Sewa</label>
        <input type="text" name="items[{{ $index }}][service_data][rental_purpose]" class="form-control"
            value="{{ data_get($oldItem, 'service_data.rental_purpose', '') }}" placeholder="Contoh: Kegiatan praktikum semester ganjil">
        <small class="service-help">Jelaskan kebutuhan penggunaan barang, perangkat, kendaraan, atau fasilitas yang disewa.</small>
    </div>
</div>
