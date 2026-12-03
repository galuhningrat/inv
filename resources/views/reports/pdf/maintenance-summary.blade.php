<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10pt; margin: 20px; }
        h1, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5f5f5; }
        tfoot { font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>Dicetak oleh {{ $user->name }} · {{ now()->format('d F Y H:i') }}</p>
    <table>
        <thead><tr><th>Unit</th><th>Jumlah Tiket</th><th>Total Biaya</th></tr></thead>
        <tbody>
            @foreach ($data['rows'] as $row)
                <tr><td>{{ $row->unit_name ?? 'Tanpa Unit' }}</td><td>{{ $row->record_count }}</td><td>Rp {{ number_format($row->total_cost ?? 0, 0, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
        <tfoot><tr><td>Total</td><td>{{ $data['total_records'] }}</td><td>Rp {{ number_format($data['total_cost'], 0, ',', '.') }}</td></tr></tfoot>
    </table>
</body>
</html>
