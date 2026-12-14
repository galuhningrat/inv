<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $title }}</title></head>
<body style="margin:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f1f5f9;padding:24px 8px"><tr><td align="center">
<table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background:#fff;border-radius:10px;overflow:hidden">
<tr><td style="padding:22px 28px;background:#123b68;color:#fff;font-size:18px;font-weight:bold">SINADAS — STTI Cirebon</td></tr>
<tr><td style="padding:28px"><span style="display:inline-block;padding:5px 10px;background:#e0efff;color:#164477;border-radius:14px;font-size:12px">{{ $categoryLabel }}</span>
<p style="margin:22px 0 8px">Yth. {{ $recipientName }},</p><h1 style="font-size:22px;line-height:1.35;margin:8px 0 14px">{{ $title }}</h1>
<p style="font-size:15px;line-height:1.6;margin:0 0 18px">{{ $summary }}</p>
@if(count($details))<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin:0 0 22px">@foreach($details as $label => $value)<tr><td style="padding:8px;border-bottom:1px solid #e2e8f0;color:#64748b;width:38%">{{ $label }}</td><td style="padding:8px;border-bottom:1px solid #e2e8f0">{{ $value }}</td></tr>@endforeach</table>@endif
@if($actionUrl)<p style="margin:24px 0"><a href="{{ $actionUrl }}" style="display:inline-block;background:#1769aa;color:#fff;text-decoration:none;padding:12px 20px;border-radius:6px;font-weight:bold">{{ $actionLabel }}</a></p><p style="font-size:12px;line-height:1.5;color:#64748b">Jika tombol tidak berfungsi, buka tautan berikut:<br><a href="{{ $actionUrl }}" style="overflow-wrap:anywhere;color:#1769aa">{{ $actionUrl }}</a></p>@endif
<p style="font-size:12px;line-height:1.5;color:#64748b;margin-top:26px">Pesan otomatis dari Sistem Informasi Inventaris (SINADAS) STTI Cirebon.</p></td></tr>
</table></td></tr></table></body></html>
