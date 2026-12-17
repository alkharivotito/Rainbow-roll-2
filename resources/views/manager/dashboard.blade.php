@extends('layouts.admin')
@section('title', 'Dashboard Manager - Rainbow Roll Snack')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-white font-weight-bold">Dashboard Manager</h1>
    <div class="d-flex flex-wrap align-items-center mt-2 mt-sm-0">
        <div class="btn-group btn-group-sm mr-2 mb-1" role="group">
            <a href="{{ route('manager.dashboard', ['periode' => 'harian']) }}" class="btn {{ ($periode ?? 'semua') === 'harian' ? 'btn-warning' : 'btn-outline-secondary text-white' }}">Harian</a>
            <a href="{{ route('manager.dashboard', ['periode' => 'mingguan']) }}" class="btn {{ ($periode ?? 'semua') === 'mingguan' ? 'btn-warning' : 'btn-outline-secondary text-white' }}">Mingguan</a>
            <a href="{{ route('manager.dashboard', ['periode' => 'bulanan']) }}" class="btn {{ ($periode ?? 'semua') === 'bulanan' ? 'btn-warning' : 'btn-outline-secondary text-white' }}">Bulanan</a>
            <a href="{{ route('manager.dashboard', ['periode' => 'tahunan']) }}" class="btn {{ ($periode ?? 'semua') === 'tahunan' ? 'btn-warning' : 'btn-outline-secondary text-white' }}">Tahunan</a>
            <a href="{{ route('manager.dashboard', ['periode' => 'semua']) }}" class="btn {{ ($periode ?? 'semua') === 'semua' ? 'btn-warning' : 'btn-outline-secondary text-white' }}">Semua</a>
        </div>
        <a href="{{ route('manager.laporan.excel', request()->query()) }}" class="btn btn-sm btn-success font-weight-bold mr-2 mb-1 shadow-sm">
            <i class="fas fa-file-excel fa-sm mr-1"></i> Export Excel
        </a>
        <a href="{{ route('manager.laporan.pdf', request()->query()) }}" class="btn btn-sm btn-rainbow mb-1 shadow-sm">
            <i class="fas fa-file-pdf fa-sm mr-1"></i> Export Laporan PDF
        </a>
    </div>
</div>

<!-- 4 Kartu Ringkasan Utama -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Pendapatan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-info-custom shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Transaksi
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $totalTransaksi }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-success-custom shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Produk
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $totalProduk }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-danger-custom shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Total Pelanggan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-white">
                            {{ $totalPelanggan }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Analisis: Estimasi Laba, Tunai, QRIS -->
<div class="row mb-4">
    <div class="col-md-4 mb-2">
        <div class="card card-dark p-3 border-left-warning shadow">
            <small class="text-secondary text-uppercase font-weight-bold">Estimasi Laba</small>
            <div class="h5 text-warning font-weight-bold mb-0">Rp {{ number_format($estimasiLaba ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="card card-dark p-3 border-left-success shadow">
            <small class="text-secondary text-uppercase font-weight-bold">Pemasukan Tunai</small>
            <div class="h5 text-success font-weight-bold mb-0">Rp {{ number_format($totalTunai ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="card card-dark p-3 border-left-info shadow">
            <small class="text-secondary text-uppercase font-weight-bold">Pemasukan QRIS</small>
            <div class="h5 text-info font-weight-bold mb-0">Rp {{ number_format($totalQris ?? 0, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- Grafik Pendapatan & Produk Terlaris (FR-015) -->
<div class="row mb-4">
    <div class="col-lg-8 mb-3">
        <div class="card card-dark shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fas fa-chart-line mr-2"></i> Grafik Pendapatan
                </h6>
            </div>
            <div class="card-body">
                @if(count($chartLabels ?? []) > 0)
                    <canvas id="grafikPendapatan" height="100"></canvas>
                @else
                    <p class="text-secondary text-center my-4 mb-0">Tidak ada data penjualan pada periode ini.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div class="card card-dark shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fas fa-fire mr-2"></i> Produk Terlaris
                </h6>
            </div>
            <div class="card-body">
                @forelse($produkTerlaris ?? [] as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-secondary">
                        <div>
                            <div class="text-white small font-weight-bold">{{ $item['nama'] }}</div>
                            <small class="text-secondary">Rp {{ number_format($item['omzet'], 0, ',', '.') }}</small>
                        </div>
                        <span class="badge badge-warning text-dark px-2 py-1">{{ $item['qty'] }} terjual</span>
                    </div>
                @empty
                    <p class="text-secondary text-center my-4 mb-0">Belum ada produk terjual.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Transaksi dengan Filter (FR-020) -->
<div class="card card-dark shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-warning mb-3">
            <i class="fas fa-history mr-2"></i> Riwayat Transaksi
        </h6>
        <form method="GET" action="{{ route('manager.dashboard') }}" class="row align-items-end">
            <div class="col-md-3 col-6 mb-2 mb-md-0">
                <label class="small text-secondary mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control form-control-sm form-control-dark">
            </div>
            <div class="col-md-3 col-6 mb-2 mb-md-0">
                <label class="small text-secondary mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control form-control-sm form-control-dark">
            </div>
            <div class="col-md-2 col-6 mb-2 mb-md-0">
                <label class="small text-secondary mb-1">Metode</label>
                <select name="metode_pembayaran" class="form-control form-control-sm form-control-dark">
                    <option value="">Semua</option>
                    <option value="Tunai" {{ request('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="QRIS" {{ request('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
            <div class="col-md-2 col-6 mb-2 mb-md-0">
                <label class="small text-secondary mb-1">Status</label>
                <select name="status_pesanan" class="form-control form-control-sm form-control-dark">
                    <option value="">Semua</option>
                    <option value="Menunggu" {{ request('status_pesanan') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Diproses" {{ request('status_pesanan') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Siap Diambil" {{ request('status_pesanan') == 'Siap Diambil' ? 'selected' : '' }}>Siap Diambil</option>
                    <option value="Selesai" {{ request('status_pesanan') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ request('status_pesanan') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-2 d-flex">
                <button type="submit" class="btn btn-sm btn-rainbow mr-1 w-100">Filter</button>
                <a href="{{ route('manager.dashboard') }}" class="btn btn-sm btn-outline-light">Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tgl Ambil</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="text-center">Struk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $trx)
                        <tr>
                            <td class="font-weight-bold text-white">{{ $trx->kode_transaksi }}</td>
                            <td>{{ $trx->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $trx->tanggal_ambil }}</td>
                            <td class="text-warning font-weight-bold">
                                Rp {{ number_format($trx->qty_harga, 0, ',', '.') }}
                            </td>
                            <td>{{ $trx->metode_pembayaran }}</td>
                            <td>
                                @if($trx->status_pembayaran == 'Sudah Dibayar')
                                    <span class="badge badge-success px-2 py-1">{{ $trx->status_pembayaran }}</span>
                                @else
                                    <span class="badge badge-warning text-dark px-2 py-1">{{ $trx->status_pembayaran }}</span>
                                @endif
                            </td>
                            <td>
                                @if($trx->status_pesanan == 'Selesai')
                                    <span class="badge badge-success px-2 py-1">{{ $trx->status_pesanan }}</span>
                                @elseif($trx->status_pesanan == 'Diproses')
                                    <span class="badge badge-primary px-2 py-1">{{ $trx->status_pesanan }}</span>
                                @elseif($trx->status_pesanan == 'Dibatalkan')
                                    <span class="badge badge-danger px-2 py-1">{{ $trx->status_pesanan }}</span>
                                @else
                                    <span class="badge badge-info text-dark px-2 py-1">{{ $trx->status_pesanan }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transaksi.struk', $trx->id) }}" target="_blank" class="btn btn-sm btn-outline-light" title="Cetak Struk">
                                    <i class="fas fa-print"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">Belum ada transaksi masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartLabels = JSON.parse('{!! addslashes(json_encode($chartLabels ?? [])) !!}');
    const chartValues = JSON.parse('{!! addslashes(json_encode($chartValues ?? [])) !!}');

    const ctx = document.getElementById('grafikPendapatan');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: chartValues,
                    borderColor: '#f5a623',
                    backgroundColor: 'rgba(245, 166, 35, 0.15)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                plugins: {
                    legend: { labels: { color: '#ffffff' } }
                },
                scales: {
                    x: { ticks: { color: '#aaaaaa' }, grid: { color: 'rgba(255,255,255,0.08)' } },
                    y: { ticks: { color: '#aaaaaa' }, grid: { color: 'rgba(255,255,255,0.08)' } }
                }
            }
        });
    }
</script>
@endpush