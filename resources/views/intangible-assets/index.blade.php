@extends('layouts.app')

@section('title', 'Aset Non-Fisik')
@section('page-title', 'Aset Non-Fisik')

@section('content')
    <div class="data-table-container">
        <div class="table-header">
            <h3 class="table-title">Daftar Aset Non-Fisik</h3>
            <div style="display: flex; gap: 0.75rem; align-items: center;">
                {{-- 🔥 TOMBOL PANDUAN DITAMBAHKAN 🔥 --}}
                <a href="{{ route('guides.index') }}" class="btn btn-secondary"
                    style="background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb;">
                    📖 Panduan
                </a>
                @can('create', App\Models\IntangibleAsset::class)
                    <a href="{{ route('intangible-assets.create') }}" class="btn btn-primary">+ Tambah Aset Non-Fisik</a>
                @endcan
            </div>
        </div>

        {{-- 🔥 POIN 15: FORM PENCARIAN & FILTER 🔥 --}}
        @include('intangible-assets.partials.listing', ['items' => $items, 'categories' => $categories, 'formAction' => route('intangible-assets.index'), 'resetUrl' => route('intangible-assets.index'), 'keepViewParam' => false])
    </div>
@endsection
