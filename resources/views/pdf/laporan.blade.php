<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Laporan Penjualan Rainbow Roll Snack</h2>
    <p>Total Pendapatan (Sudah Dibayar): <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></p>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Tanggal Ambil</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $t)
                <tr>
                    <td>{{ $t->kode_transaksi }}</td>
                    <td>{{ $t->pelanggan->nama }}</td>
                    <td>{{ $t->tanggal_ambil }}</td>
                    <td>Rp {{ number_format($t->qty_harga, 0, ',', '.') }}</td>
                    <td>{{ $t->status_pembayaran }}</td>
                    <td>{{ $t->status_pesanan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>