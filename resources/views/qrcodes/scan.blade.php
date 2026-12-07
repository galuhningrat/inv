<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>Hasil Pemindaian Aset | SINADAS</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; color: #172033; background: #f1f5f9; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 20px 14px; }
        main { width: min(100%, 560px); margin: 0 auto; }
        header { background: #163b72; color: #fff; padding: 22px; border-radius: 16px 16px 0 0; }
        header h1 { margin: 0; font-size: 1.2rem; }
        header p { margin: 6px 0 0; opacity: .85; }
        article { background: #fff; padding: 18px; border-radius: 0 0 16px 16px; box-shadow: 0 8px 24px #0f172a12; }
        .asset-photo { display: block; width: 100%; height: 240px; object-fit: cover; border-radius: 10px; background: #e2e8f0; margin-bottom: 18px; }
        h2 { margin: 0 0 14px; font-size: 1.4rem; overflow-wrap: anywhere; }
        dl { display: grid; grid-template-columns: 1fr; gap: 10px; margin: 0; }
        .field { padding: 12px; background: #f8fafc; border-radius: 9px; }
        dt { color: #64748b; text-transform: uppercase; letter-spacing: .04em; font-size: .7rem; font-weight: 700; }
        dd { margin: 4px 0 0; font-weight: 600; overflow-wrap: anywhere; }
        .notice { min-height: 220px; display: grid; place-content: center; text-align: center; color: #475569; }
        footer { text-align: center; color: #64748b; font-size: .75rem; padding: 16px 0; }
        @media (min-width: 480px) { dl { grid-template-columns: 1fr 1fr; } .wide { grid-column: 1 / -1; } }
    </style>
</head>
<body>
<main>
    <header><h1>SINADAS</h1><p>Informasi aset untuk pengguna internal</p></header>
    <article>
        @if (! $asset)
            <div class="notice"><div><strong>QR tidak tersedia atau Anda tidak memiliki akses.</strong><p>Periksa QR atau hubungi pengelola inventaris.</p></div></div>
        @else
            <img class="asset-photo" src="{{ $asset['image_url'] }}" alt="Foto aset {{ $asset['name'] }}">
            <h2>{{ $asset['name'] }}</h2>
            <dl>
                <div class="field"><dt>ID Aset</dt><dd>{{ $asset['asset_id'] }}</dd></div>
                <div class="field"><dt>Jenis/Kategori</dt><dd>{{ $asset['type'] ?: '—' }}</dd></div>
                <div class="field"><dt>Kondisi</dt><dd>{{ $asset['condition'] ?: '—' }}</dd></div>
                <div class="field"><dt>Status Ketersediaan</dt><dd>{{ $asset['status'] ?: '—' }}</dd></div>
                <div class="field"><dt>Unit</dt><dd>{{ $asset['unit'] ?: '—' }}</dd></div>
                <div class="field wide"><dt>Lokasi Spesifik</dt><dd>{{ $asset['location'] ?: '—' }}</dd></div>
            </dl>
        @endif
    </article>
    <footer>Informasi ditampilkan sesuai hak akses akun internal.</footer>
</main>
</body>
</html>
