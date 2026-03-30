<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Tiket</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        h2, h4 { text-align: center; margin: 4px 0; }
    </style>
</head>
<body>
    <h2>
        Data Laporan – 
        @if(!empty($grup))
            {{ $grup }} Service Desk
        @else
            Service Desk
        @endif
    </h2>

    @if(!empty($start_date) && !empty($end_date))
        <h4>{{ \Carbon\Carbon::parse($start_date)->format('d M Y') }} – {{ \Carbon\Carbon::parse($end_date)->format('d M Y') }}</h4>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Tanggal</th>
                <th>Kendala</th>
                <th>Teknisi</th>
                <th>Grup</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $ticket->barang ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($ticket->tanggal ?? $ticket->created_at)->format('d M Y') }}</td>
                <td>{{ $ticket->kendala ?? '-' }}</td>
                <td>{{ $ticket->admin->teknisi ?? '-' }}</td>
                <td>{{ $ticket->grup ?? '-' }}</td>
                <td>{{ $ticket->status ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
