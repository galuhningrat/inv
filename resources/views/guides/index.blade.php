@extends('layouts.app')

@section('title', 'Peta Alur Operasional SINADAS')
@section('page-title', 'Peta Alur Operasional')

@push('styles')
<link rel="stylesheet" href="{{ asset('guide-assets/guide.css') }}">
@endpush

@section('content')
<div class="sg-wrap">
    <div class="sg-track" id="sgTrack">
        <div class="sg-stage" id="sgStage">
            <div class="sg-scenes" id="sgScenes"></div>
            <div class="sg-vignette"></div>
            <div class="sg-grain"></div>

            <div class="sg-top">
                <div class="sg-modes">
                    <button type="button" class="sg-mode-btn is-active" data-sg-mode="borrowing">1. Peminjaman</button>
                    <button type="button" class="sg-mode-btn" data-sg-mode="maintenance">2. Pemeliharaan</button>
                    <button type="button" class="sg-mode-btn" data-sg-mode="requests">3. Pengajuan</button>
                </div>
                <div class="sg-role">Peran: <strong>{{ auth()->user()->level }}</strong></div>
            </div>

            <div class="sg-rail" id="sgRail"></div>

            <div class="sg-bottom">
                <div class="sg-card" id="sgCard">
                    <div class="sg-meta">
                        <div style="display:flex;align-items:center;gap:0.4rem;flex-wrap:wrap;">
                            <span class="sg-step" id="sgStep">TAHAP 01 / 06</span>
                            <span class="sg-loc" id="sgLoc">Lokasi: -</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:0.35rem;">
                            <button type="button" class="sg-toggle" id="sgToggle">Detail</button>
                            <span class="sg-badge" id="sgBadge" style="display:none;">Wewenang Anda</span>
                        </div>
                    </div>
                    <h3 id="sgTitle">Memuat Alur...</h3>
                    <p id="sgDesc"></p>
                    <div class="sg-grid">
                        <div class="sg-pill">
                            <span>Status &amp; Percabangan</span>
                            <strong id="sgStatus">-</strong>
                        </div>
                        <div class="sg-pill">
                            <span>Dokumen &amp; Dampak Aset</span>
                            <strong id="sgOutput">-</strong>
                        </div>
                    </div>
                    <div class="sg-footer">
                        <span class="sg-actor" id="sgActor">Aktor: -</span>
                        <a href="{{ route('borrowings.index') }}" id="sgCta" class="btn btn-primary" style="padding: 0.42rem 0.9rem; font-size: 0.78rem; border-radius: 8px; font-weight: 700;">Buka Modul &rarr;</a>
                    </div>
                </div>
                <div class="sg-cue">Gulir untuk masuk ke ruang aktor berikutnya</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
import { initGuidesEngine } from '{{ asset('guide-assets/guide-engine.js') }}';

initGuidesEngine({
    currentRole: @json(auth()->user()->level),
    routes: {
        borrowingCreate: @json(route('borrowings.create')),
        borrowingsIndex: @json(route('borrowings.index')),
        maintenancesIndex: @json(route('maintenances.index')),
        requestsIndex: @json(route('requests.index')),
        assetsIndex: @json(route('assets-inv.index')),
    }
});
</script>
@endpush