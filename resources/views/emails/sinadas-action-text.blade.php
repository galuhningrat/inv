SINADAS — STTI Cirebon
{{ $categoryLabel }}

Yth. {{ $recipientName }},

{{ $title }}
{{ $summary }}
@foreach($details as $label => $value)
{{ $label }}: {{ $value }}
@endforeach
@if($actionUrl)
{{ $actionLabel }}: {{ $actionUrl }}
@endif

Pesan otomatis dari SINADAS STTI Cirebon.
