@php($kopPath = public_path('assets/kop-surat-stti-asli.jpg'))
<div class="letterhead">
    @if (is_file($kopPath))
        <img src="{{ $kopPath }}" alt="Kop surat resmi STTI" class="letterhead-image">
    @else
        <div class="letterhead-fallback">
            <strong>SEKOLAH TINGGI TEKNOLOGI INDONESIA CIREBON</strong><br>
            <span>Dokumen laporan internal SINADAS</span>
        </div>
    @endif
</div>
<h1>{{ $title }}</h1>
<table class="metadata"><tbody>
    <tr><th>Unit</th><td>{{ $unitLabel }}</td><th>Periode</th><td>{{ $filters['start_date'] ?? 'Awal data' }} s.d. {{ $filters['end_date'] ?? 'Saat ini' }}</td></tr>
    @if (!empty($filters['category']))<tr><th>Kategori</th><td colspan="3">{{ $filters['category'] }}</td></tr>@endif
    <tr><th>Tanggal cetak (WIB)</th><td colspan="3">{{ $printedAt->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td></tr>
</tbody></table>
