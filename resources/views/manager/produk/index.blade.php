@extends('layouts.admin')
@section('title', 'Kelola Produk - Manager')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-white font-weight-bold">Kelola Produk</h1>
    <button type="button" class="btn btn-sm btn-rainbow" data-toggle="modal" data-target="#modalTambahProduk">
        <i class="fas fa-plus mr-1"></i> Tambah Produk Baru
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0" role="alert" style="background-color: #163322; color: #75e0a7;">
        {{ session('success') }}
        <button type="button" class="close text-white" data-dismiss="alert">&times;</button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border-0 mb-4" style="background-color: #3a1c1c; color: #ff8a8a;">
        <ul class="mb-0 pl-3 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card card-dark shadow">
    <div class="card-header">
        <i class="fas fa-box-open mr-2"></i> Daftar Produk Rainbow Roll Snack
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-dark-custom align-middle">
                <thead>
                    <tr>
                        <th style="width: 75px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-right" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $b)
                        <tr>
                            <td>
                                @if($b->alamat_gambar)
                                    <img src="{{ asset('storage/' . $b->alamat_gambar) }}" alt="{{ $b->nama }}" class="rounded" style="width: 55px; height: 55px; object-fit: cover;">
                                @else
                                    <div class="bg-dark rounded d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; border: 1px solid #333;">
                                        <i class="fas fa-utensils text-secondary"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="font-weight-bold text-white">{{ $b->nama }}</div>
                                <small class="text-secondary">{{ Str::limit($b->deskripsi, 50) }}</small>
                            </td>
                            <td class="text-light">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                            <td class="text-warning font-weight-bold">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                @if($b->stok <= 0)
                                    <span class="badge badge-danger px-2 py-1">0</span>
                                @else
                                    <span class="font-weight-bold text-info">{{ $b->stok }}</span>
                                @endif
                            </td>
                            <td>
                                @if($b->stok > 0 && $b->status_po === 'Tersedia')
                                    <span class="badge badge-success px-2 py-1">Tersedia</span>
                                @else
                                    <span class="badge badge-danger px-2 py-1">Habis</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <button type="button" class="btn btn-sm btn-warning mr-1" data-toggle="modal" data-target="#modalEdit{{ $b->id }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('manager.produk.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ $b->nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Produk -->
                        <div class="modal fade" id="modalEdit{{ $b->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content" style="background-color: #1f1f1f; border: 1px solid #333;">
                                    <div class="modal-header border-secondary">
                                        <h5 class="modal-title text-white font-weight-bold">Edit Produk</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form action="{{ route('manager.produk.update', $b->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label class="text-light small font-weight-bold">Nama Produk</label>
                                                <input type="text" name="nama" class="form-control form-control-dark" value="{{ $b->nama }}" required>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="text-light small font-weight-bold">Harga Beli (Rp)</label>
                                                    <input type="number" name="harga_beli" class="form-control form-control-dark" value="{{ $b->harga_beli }}" min="0" required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="text-light small font-weight-bold">Harga Jual (Rp)</label>
                                                    <input type="number" name="harga_jual" class="form-control form-control-dark" value="{{ $b->harga_jual }}" min="0" required>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-group col-md-6">
                                                    <label class="text-light small font-weight-bold">Stok</label>
                                                    <input type="number" name="stok" class="form-control form-control-dark" value="{{ $b->stok }}" min="0" required>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label class="text-light small font-weight-bold">Status</label>
                                                    <select name="status_po" class="form-control form-control-dark" required>
                                                        <option value="Tersedia" {{ $b->status_po == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                        <option value="Habis" {{ $b->status_po == 'Habis' ? 'selected' : '' }}>Habis</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="text-light small font-weight-bold">Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control form-control-dark" rows="3" required>{{ $b->deskripsi }}</textarea>
                                            </div>
                                            <div class="form-group mb-0">
                                                <label class="text-light small font-weight-bold">Ganti Gambar (Opsional)</label>
                                                @if($b->alamat_gambar)
                                                    <div class="mb-2">
                                                        <img src="{{ asset('storage/' . $b->alamat_gambar) }}" alt="{{ $b->nama }}" class="rounded" style="max-height: 90px;">
                                                    </div>
                                                @endif
                                                <input type="file" name="gambar" class="form-control form-control-dark" accept="image/*">
                                            </div>
                                        </div>
                                        <div class="modal-footer border-secondary">
                                            <button type="button" class="btn btn-sm btn-outline-light" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sm btn-rainbow">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk Baru -->
<div class="modal fade" id="modalTambahProduk" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="background-color: #1f1f1f; border: 1px solid #333;">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white font-weight-bold">Tambah Produk Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('manager.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Nama Produk</label>
                        <input type="text" name="nama" class="form-control form-control-dark" placeholder="Contoh: Rainbow Snack Roll Matcha" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="text-light small font-weight-bold">Harga Beli (Rp)</label>
                            <input type="number" name="harga_beli" class="form-control form-control-dark" min="0" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="text-light small font-weight-bold">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control form-control-dark" min="0" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label class="text-light small font-weight-bold">Stok</label>
                            <input type="number" name="stok" class="form-control form-control-dark" value="10" min="0" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="text-light small font-weight-bold">Status</label>
                            <select name="status_po" class="form-control form-control-dark" required>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Habis">Habis</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control form-control-dark" rows="3" placeholder="Jelaskan rasa dan keistimewaan produk..." required></textarea>
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-light small font-weight-bold">Gambar Produk (Opsional)</label>
                        <input type="file" name="gambar" class="form-control form-control-dark" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-sm btn-outline-light" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-rainbow">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection