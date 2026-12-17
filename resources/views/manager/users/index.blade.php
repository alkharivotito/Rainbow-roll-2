@extends('layouts.admin')
@section('title', 'Kelola Kasir - Manager')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-white font-weight-bold">Kelola Kasir</h1>
    <button type="button" class="btn btn-sm btn-rainbow" data-toggle="modal" data-target="#modalTambahKasir">
        <i class="fas fa-user-plus mr-1"></i> Tambah Kasir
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
        <i class="fas fa-users mr-2"></i> Daftar Akun Kasir
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-dark-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No. Telepon / Username</th>
                        <th>Role</th>
                        <th class="text-right" style="width: 190px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td class="font-weight-bold text-white">{{ $u->nama }}</td>
                            <td class="text-light">{{ $u->nomer_telepon }}</td>
                            <td>
                                <span class="badge px-2 py-1" style="background-color: #f5a623; color: #1a1a1a;">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td class="text-right">
                                <button type="button" class="btn btn-sm btn-warning mr-1" data-toggle="modal" data-target="#modalEditKasir{{ $u->id }}" title="Edit Kasir">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </button>
                                <form action="{{ route('manager.users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kasir {{ $u->nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Kasir">
                                        <i class="fas fa-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Kasir (FR-005) -->
                        <div class="modal fade" id="modalEditKasir{{ $u->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content" style="background-color: #1f1f1f; border: 1px solid #333;">
                                    <div class="modal-header border-secondary">
                                        <h5 class="modal-title text-white font-weight-bold">Edit Akun Kasir</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                    </div>
                                    <form action="{{ route('manager.users.update', $u->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body text-left">
                                            <div class="form-group">
                                                <label class="text-light small font-weight-bold">Nama Lengkap</label>
                                                <input type="text" name="nama" class="form-control form-control-dark" value="{{ $u->nama }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="text-light small font-weight-bold">No. Telepon / Username</label>
                                                <input type="text" name="nomer_telepon" class="form-control form-control-dark" value="{{ $u->nomer_telepon }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="text-light small font-weight-bold">Role</label>
                                                <select name="role" class="form-control form-control-dark" required>
                                                    <option value="kasir" {{ $u->role === 'kasir' ? 'selected' : '' }}>Kasir</option>
                                                    <option value="manager" {{ $u->role === 'manager' ? 'selected' : '' }}>Manager</option>
                                                    <option value="pelanggan" {{ $u->role === 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-0">
                                                <label class="text-light small font-weight-bold">Reset Password <span class="text-secondary font-weight-normal">(kosongkan jika tidak diubah)</span></label>
                                                <input type="password" name="password" class="form-control form-control-dark" placeholder="Minimal 6 karakter" minlength="6">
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
                            <td colspan="4" class="text-center text-secondary py-4">Belum ada akun kasir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Kasir -->
<div class="modal fade" id="modalTambahKasir" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="background-color: #1f1f1f; border: 1px solid #333;">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white font-weight-bold">Tambah Akun Kasir</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('manager.users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="role" value="kasir">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control form-control-dark" placeholder="Contoh: Kasir Shift Pagi" required>
                    </div>
                    <div class="form-group">
                        <label class="text-light small font-weight-bold">No. Telepon / Username</label>
                        <input type="text" name="nomer_telepon" class="form-control form-control-dark" placeholder="Contoh: kasir2" required>
                    </div>
                    <div class="form-group mb-0">
                        <label class="text-light small font-weight-bold">Password</label>
                        <input type="password" name="password" class="form-control form-control-dark" placeholder="Minimal 6 karakter" minlength="6" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-sm btn-outline-light" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-rainbow">Simpan Kasir</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection