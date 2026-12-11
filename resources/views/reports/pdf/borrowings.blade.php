<!doctype html><html><head><meta charset="utf-8"><title>{{ $title }}</title>@include('reports.pdf.partials.styles')</head><body>
@include('reports.pdf.partials.header')
<table class="report borrowing-report">
<colgroup><col style="width:8%"><col style="width:10%"><col style="width:9%"><col style="width:7%"><col style="width:7%"><col style="width:7%"><col style="width:7%"><col style="width:4%"><col style="width:21%"><col style="width:7%"><col style="width:6%"><col style="width:7%"></colgroup>
<thead><tr><th>ID</th><th>Peminjam</th><th>Unit/Organisasi</th><th>Tgl Pinjam</th><th>Wajib Kembali</th><th>Aktual</th><th>Status</th><th>Terlambat</th><th>Rincian Item dan Pengembalian</th><th>Ganti Rugi</th><th>Status Ganti Rugi</th><th>Sanksi</th></tr></thead>
<tbody>@forelse ($data as $borrowing)
<tr>
    <td>{{ $borrowing->borrowing_id }}</td>
    <td>{{ $borrowing->borrower_name }}<br><small>{{ $borrowing->borrower_role }}</small></td>
    <td>{{ $borrowing->requester_unit_snapshot ?? $borrowing->requesterUnit?->name ?? $borrowing->organization_name ?? '-' }}</td>
    <td>{{ $borrowing->borrow_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $borrowing->return_date?->format('d/m/Y') ?? '-' }}</td><td>{{ $borrowing->actual_return_date?->format('d/m/Y') ?? '-' }}</td>
    <td>{{ $borrowing->status }}</td><td class="ctr">{{ $borrowing->isLateForReport() ? 'Ya' : 'Tidak' }}</td>
    <td><table class="nested-items"><tbody>
        @forelse ($borrowing->items as $item)
            <tr><td><strong>{!! preg_replace('/([\/-])/', '$1<wbr>', e($item->asset_code_snapshot ?? $item->asset?->asset_id ?? '-')) !!}</strong><br>{{ $item->asset_name_snapshot ?? $item->asset?->batch?->name ?? '-' }}<br><small>Disetujui {{ $item->approved_quantity }} · Diserahkan {{ $item->handed_over_quantity }} · Kembali {{ $item->returned_quantity }}@if($item->item_note) · {{ $item->item_note }}@endif</small></td></tr>
        @empty
            <tr><td>{{ $borrowing->asset?->asset_id ?? '-' }} · {{ $borrowing->asset?->batch?->name ?? '-' }} (legacy)</td></tr>
        @endforelse
        @foreach ($borrowing->returns as $return)
            @foreach ($return->items as $returnItem)
                <tr><td><small>Pengembalian {{ $return->returned_at?->format('d/m/Y H:i') }} · {{ $returnItem->quantity_returned }} kembali · {{ $returnItem->quantity_lost }} hilang · {{ $returnItem->condition }}@if($returnItem->notes) · {{ $returnItem->notes }}@endif</small></td></tr>
            @endforeach
        @endforeach
    </tbody></table></td>
    <td>{{ $borrowing->compensation_required ? 'Rp '.number_format((float)$borrowing->compensation_amount,0,',','.') : 'Tidak ditetapkan' }}</td>
    <td>{{ $borrowing->compensation_status ?? 'Belum ditetapkan' }}</td>
    <td>{{ $borrowing->academic_sanction_status ?? 'Belum dicatat' }}@if($borrowing->academic_sanction_notes)<br><small>{{ $borrowing->academic_sanction_notes }}</small>@endif</td>
</tr>
@empty<tr><td colspan="12" class="empty">Tidak ada transaksi peminjaman yang sesuai filter.</td></tr>@endforelse</tbody>
</table>
<div class="closing-summary"><strong>Total transaksi:</strong> {{ number_format($data->count(), 0, ',', '.') }}</div>
@include('reports.pdf.partials.signatures')
</body></html>
