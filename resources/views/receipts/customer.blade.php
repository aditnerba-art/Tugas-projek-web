<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $service->no_nota }}</title>
    <style>
        body { max-width: 760px; margin: 32px auto; padding: 0 20px; color: #19324d; font: 16px Arial, sans-serif; }
        header { border-bottom: 3px solid #19324d; padding-bottom: 16px; }
        h1 { font-size: 24px; }
        table { width: 100%; margin: 24px 0; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th:last-child, td:last-child { text-align: right; }
        .summary { line-height: 1.8; }
        .print { padding: 10px 16px; border: 0; border-radius: 8px; background: #19324d; color: #fff; }
        @media print { .print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <header>
        <h1>Nota Servis Komputer</h1>
        <strong>{{ $service->no_nota }}</strong>
    </header>

    <section class="summary">
        <p>Pelanggan: {{ $service->customer->nama }}</p>
        <p>Perangkat: {{ trim(($service->jenis_unit ? $service->jenis_unit.' ' : '').$service->merek_tipe) }}</p>
        @if ($takenAt)
            <p>Tanggal pengambilan: {{ \Illuminate\Support\Carbon::parse($takenAt)->timezone(config('app.timezone'))->format('d-m-Y H:i') }}</p>
        @endif
    </section>

    <table>
        <thead>
            <tr><th>Item</th><th>Jumlah</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
            @if ($service->biaya_jasa > 0)
                <tr><td>Jasa servis</td><td>1</td><td>Rp {{ number_format($service->biaya_jasa, 0, ',', '.') }}</td></tr>
            @endif
            @foreach ($items as $item)
                @if ($item->subtotal > 0)
                    <tr>
                        <td>{{ $item->sparepart->nama_barang }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endif
            @endforeach
            @if ($service->biaya_jasa <= 0 && $items->every(fn ($item) => $item->subtotal <= 0))
                <tr><td colspan="3">Tidak ada rincian biaya.</td></tr>
            @endif
        </tbody>
        @if ($service->total_biaya > 0)
            <tfoot>
                <tr><th colspan="2">Total biaya</th><th>Rp {{ number_format($service->total_biaya, 0, ',', '.') }}</th></tr>
            </tfoot>
        @endif
    </table>

    <section class="summary">
        <p>Status pembayaran: {{ ['lunas' => 'Lunas', 'sebagian' => 'Dibayar sebagian', 'belum' => 'Belum bayar', 'belum_bayar' => 'Belum bayar'][$service->status_pembayaran] ?? $service->status_pembayaran }}</p>
        @if ($paidAmount > 0)
            <p>Jumlah dibayar: Rp {{ number_format($paidAmount, 0, ',', '.') }}</p>
        @endif
        @if ($balanceDue > 0)
            <p>Sisa tagihan: Rp {{ number_format($balanceDue, 0, ',', '.') }}</p>
        @endif
        @if ($service->metode_pembayaran)
            <p>Metode pembayaran: {{ $service->metode_pembayaran }}</p>
        @endif
        @if ($service->warranty_expires_at)
            <p>Garansi berakhir: {{ $service->warranty_expires_at->format('d-m-Y') }}</p>
        @elseif ($service->warranty_days > 0)
            <p>Masa garansi: {{ $service->warranty_days }} hari</p>
        @endif
    </section>

    <button class="print" type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
</body>
</html>
