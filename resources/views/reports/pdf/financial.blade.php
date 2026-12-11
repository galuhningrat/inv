<!doctype html><html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head><body>
@include('reports.pdf.partials.header')
<table class="report"><colgroup><col style="width:68%"><col style="width:32%"></colgroup><thead><tr><th>Metrik</th><th>Nilai</th></tr></thead><tbody>
<tr><td>Jumlah aset fisik terdaftar</td><td>{{ $data['total_assets'] }}</td></tr>
<tr><td>Nilai Perolehan Inventaris Aset</td><td>Rp {{ number_format($data['inventory_acquisition_value'],0,',','.') }}</td></tr>
<tr><td>Estimasi Nilai Pengadaan Disetujui/Cair</td><td>Rp {{ number_format($data['approved_procurement_estimate'],0,',','.') }}</td></tr>
<tr><td>Biaya Pemeliharaan Aktual</td><td>Rp {{ number_format($data['maintenance_actual_cost'],0,',','.') }}</td></tr>
<tr><td>Jumlah record pemeliharaan</td><td>{{ $data['maintenance_records'] }}</td></tr>
<tr><td>Nilai Ganti Rugi Ditetapkan</td><td>Rp {{ number_format($data['compensation_assessed'],0,',','.') }}</td></tr>
<tr><td>Nilai Ganti Rugi berstatus Dibayar</td><td>Rp {{ number_format($data['compensation_reported_paid'],0,',','.') }} <small>(status pada peminjaman; transaksi kas terpisah tidak tersedia)</small></td></tr>
</tbody></table><p class="report-notice">Nilai kompensasi dibayar mengacu pada status peminjaman; transaksi kas terpisah tidak tersedia pada sumber laporan.</p>@include('reports.pdf.partials.signatures')</body></html>
