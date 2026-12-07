@extends('layouts.app')
@section('title','Formulir Permohonan Peminjaman Aset')
@section('page-title','Formulir Permohonan Peminjaman Aset')
@section('content')
<div class="data-table-container" style="max-width:1000px;margin:auto;padding:24px">
 <div class="table-header"><h3>Data Pemohon & Kegiatan</h3><a class="btn btn-secondary" href="{{ route('borrowings.index') }}">Kembali</a></div>
 <form method="POST" action="{{ route('borrowings.store') }}">@csrf
  <div class="form-row">
   <div class="form-group"><label>Nama Unit / Organisasi *</label><input class="form-control" name="organization_name" required value="{{ old('organization_name',auth()->user()->unit?->name) }}">@error('organization_name')<small class="error-message">{{ $message }}</small>@enderror</div>
   <div class="form-group"><label>Nama Peminjam *</label><input class="form-control" name="borrower_name" required value="{{ old('borrower_name',auth()->user()->name) }}"></div>
   <div class="form-group"><label>No. HP / WhatsApp *</label><input class="form-control" name="borrower_phone" required value="{{ old('borrower_phone') }}"></div>
   <div class="form-group"><label>Lokasi Penggunaan *</label><input class="form-control" name="usage_location" required value="{{ old('usage_location') }}"></div>
   <div class="form-group"><label>Tanggal Pinjam *</label><input type="date" class="form-control" name="borrow_date" required value="{{ old('borrow_date',now('Asia/Jakarta')->toDateString()) }}"></div>
   <div class="form-group"><label>Tanggal Kembali *</label><input type="date" class="form-control" name="return_date" required value="{{ old('return_date',now('Asia/Jakarta')->addWeek()->toDateString()) }}"></div>
   <div class="form-group"><label>Kategori Peminjam *</label><select class="form-control" name="borrower_role" required><option value="">Pilih</option>@foreach(['Dosen','Mahasiswa','Staff','Karyawan'] as $role)<option value="{{ $role }}" @selected(old('borrower_role',auth()->user()->level)===$role)>{{ $role }}</option>@endforeach</select></div>
  </div>
  <div class="form-group"><label>Keperluan / Kegiatan *</label><textarea class="form-control" name="purpose" required rows="3">{{ old('purpose') }}</textarea></div>
  <h3>Daftar Aset yang Dipinjam</h3>
  <div id="items">
   <div class="borrowing-item form-row" style="border:1px solid #ddd;padding:12px;margin:8px 0">
    <div class="form-group" style="flex:3"><label>Nama Aset / Kode / Unit *</label><select class="form-control" name="items[0][asset_id]" required><option value="">Pilih aset</option>@foreach($availableAssets as $asset)<option value="{{ $asset->id }}">{{ $asset->batch?->name ?? $asset->name }} — {{ $asset->asset_id }} ({{ $asset->unit?->name ?? 'Tanpa unit' }})</option>@endforeach</select></div>
    <input type="hidden" name="items[0][quantity]" value="1"><div class="form-group"><label>Satuan</label><input class="form-control" name="items[0][unit]" value="unit" required></div><div class="form-group" style="flex:2"><label>Keterangan</label><input class="form-control" name="items[0][note]"></div><button type="button" class="btn btn-danger remove-item" aria-label="Hapus item">Hapus</button>
   </div>
  </div>
  <button type="button" id="add-item" class="btn btn-secondary">+ Tambah Aset</button>
  <div class="btn-group" style="margin-top:24px"><a class="btn btn-secondary" href="{{ route('borrowings.index') }}">Batal</a><button class="btn btn-primary" type="submit">Kirim Pengajuan</button></div>
 </form>
</div>
@endsection
@push('scripts')
<script>
(()=>{let n=1;const root=document.getElementById('items');const first=root.querySelector('.borrowing-item');document.getElementById('add-item').addEventListener('click',()=>{const row=first.cloneNode(true);row.querySelectorAll('input,select').forEach(el=>{el.name=el.name.replace(/items\[0\]/,`items[${n}]`);if(el.tagName==='SELECT')el.selectedIndex=0;else if(el.name.endsWith('[note]'))el.value='';});root.append(row);n++;});root.addEventListener('click',e=>{if(e.target.closest('.remove-item')){if(root.querySelectorAll('.borrowing-item').length>1)e.target.closest('.borrowing-item').remove();}});})();
</script>
@endpush
