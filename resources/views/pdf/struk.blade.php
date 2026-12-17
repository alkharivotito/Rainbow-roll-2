<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk {{ $transaksi->kode_transaksi }}</title>
    <style>
        body { font-family: monospace; font-size: 12px; color: #111; }
        .center { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td, th { padding: 4px 0; border-bottom: 1px dashed #999; }
        .right { text-align: right; }
        .no-print { text-align: center; margin-top: 15px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div id="areaStrukPdf" style="background: #fff; padding: 10px;">
        <div class="center">
            <h3 style="margin:0;">RAINBOW ROLL SNACK</h3>
            <small>Struk Transaksi</small>
        </div>
        <hr>
        <p style="margin: 0; line-height: 1.5;">
            Kode: {{ $transaksi->kode_transaksi }}<br>
            Pelanggan: {{ $transaksi->pelanggan->nama ?? '-' }}<br>
            Kasir: {{ $transaksi->kasir->nama ?? '-' }}<br>
            Tgl Pesan: {{ $transaksi->waktu_tanggal_transaksi ?? $transaksi->created_at }}<br>
            Tgl Ambil: {{ $transaksi->tanggal_ambil }}<br>
            Metode: {{ $transaksi->metode_pembayaran }}<br>
            Status: {{ $transaksi->status_pembayaran }}
        </p>
        <table>
            <thead>
                <tr>
                    <th align="left">Produk</th>
                    <th align="center">Qty</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $d)
                    <tr>
                        <td>{{ $d->barang->nama ?? 'Produk tidak tersedia' }}</td>
                        <td align="center">{{ $d->qty }}</td>
                        <td class="right">Rp {{ number_format($d->subtotal_harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="right">
            <strong>Total: Rp {{ number_format($transaksi->qty_harga, 0, ',', '.') }}</strong><br>
            Bayar: Rp {{ number_format($transaksi->nominal, 0, ',', '.') }}<br>
            Kembali: Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}
        </p>
        <div class="center"><small>Terima kasih telah memesan!</small></div>
    </div>
</body>
</html>