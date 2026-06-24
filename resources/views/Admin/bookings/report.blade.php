<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Booking</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size:12px; }
        .header { text-align:center; margin-bottom:20px }
        .title { font-size:18px; font-weight:bold }
        table { width:100%; border-collapse: collapse; margin-top:10px }
        th, td { border:1px solid #000; padding:6px; font-size:11px }
        th { background:#f2f2f2 }
        .right { text-align:right }
        .footer { margin-top:20px }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">SEVEN RENT</div>
        <div>Laporan Booking Rental PS</div>
        <div style="margin-top:6px">Tanggal Cetak: {{ $printedAt }}</div>
        <div>Periode: {{ $startDate ?? 'Semua' }} - {{ $endDate ?? 'Semua' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama Pelanggan</th>
                <th>Konsol</th>
                <th>Unit</th>
                <th>Tanggal Booking</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $b)
            <tr>
                <td>{{ $b->user->name }}</td>
                <td>{{ $b->console->name }}</td>
                <td>{{ $b->unit_number }}</td>
                <td>{{ \Carbon\Carbon::parse($b->start_time)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($b->start_time)->format('H:i') }}</td>
                <td>{{ \Carbon\Carbon::parse($b->end_time)->format('H:i') }}</td>
                <td class="right">Rp {{ number_format($b->total_price) }}</td>
                <td>{{ ucwords(str_replace('_',' ',$b->status)) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <table style="width:50%">
            <tr>
                <td>Total Booking:</td>
                <td class="right">{{ $totalBookings }}</td>
            </tr>
            <tr>
                <td>Total Pendapatan:</td>
                <td class="right">Rp {{ number_format($totalRevenue) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>