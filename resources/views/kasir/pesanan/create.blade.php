@extends('layouts.admin')
@section('title', 'Buat Pesanan Langsung - Kasir')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-white font-weight-bold">Buat Pesanan Langsung (Walk-In)</h1>
    <a href="{{ route('kasir.pesanan.index') }}" class="btn btn-sm btn-outline-light">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger border-0 mb-4" style="background-color: #3a1c1c; color: #ff8a8a;">
    <ul class="mb-0 pl-3 small">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('kasir.pesanan.store') }}" method="POST" id="formPesananKasir">
    @csrf
    <div class="row">
        <!-- Kiri: Grid 3 Kolom Produk dengan Tombol - / + -->
        <div class="col-lg-8 mb-4">
            <div class="card card-dark shadow h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-th-large mr-2"></i> Pilih Produk</span>
                    <small class="text-secondary">Klik + atau - untuk mengatur jumlah</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($barangs as $b)
                        @php
                        $isHabis = ($b->stok <= 0 || $b->status_po === 'Habis');
                            @endphp
                            <div class="col-md-4 col-sm-6 mb-3">
                                <div class="card h-100 produk-card"
                                    data-id="{{ $b->id }}"
                                    data-harga="{{ $b->harga_jual }}"
                                    data-stok="{{ $b->stok }}"
                                    style="background-color: #161616; border: 1px solid #333; border-radius: 10px; overflow: hidden; transition: border-color 0.2s;">

                                    <!-- Gambar Produk -->
                                    <div class="position-relative" style="height: 130px; background-color: #242424; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                        @if($b->alamat_gambar)
                                        @if($b->alamat_gambar)
                                        <img src="{{ asset('storage/' . $b->alamat_gambar) }}"
                                            alt="{{ $b->nama }}"
                                            class="w-100 h-100"
                                            @if($isHabis) style="object-fit: cover; filter: brightness(35%);" @else style="object-fit: cover;" @endif>
                                        @else
                                        <i class="fas fa-utensils fa-2x text-secondary" @if($isHabis) style="opacity: 0.3;" @endif></i>
                                        @endif
                                        @endif

                                        @if($isHabis)
                                        <div class="position-absolute d-flex align-items-center justify-content-center"
                                            style="inset: 0; background: rgba(0, 0, 0, 0.35);">
                                            <div class="d-flex align-items-center justify-content-center font-weight-bold text-white"
                                                style="width: 72px; height: 72px; border-radius: 50%; border: 2px solid #f5a623; background: rgba(26, 26, 26, 0.85); letter-spacing: 1px; font-size: 0.78rem;">
                                                HABIS
                                            </div>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Nama, Harga, Stok & Kontrol - / + -->
                                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                                        <div class="mb-2">
                                            <div class="text-white font-weight-bold small" style="line-height: 1.3;">
                                                {{ $b->nama }}
                                            </div>
                                            <div class="text-warning font-weight-bold small mt-1">
                                                Rp {{ number_format($b->harga_jual, 0, ',', '.') }}
                                            </div>
                                            <div class="small mt-1 {{ $isHabis ? 'text-danger' : 'text-info' }}">
                                                Stok: <strong>{{ $b->stok }}</strong>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between bg-dark rounded p-1" style="border: 1px solid #383838;">
                                            <button type="button" class="btn btn-sm btn-outline-light btn-minus px-2 py-0" style="font-weight: bold;" {{ $isHabis ? 'disabled' : '' }}>
                                                &minus;
                                            </button>
                                            <span class="qty-text text-white font-weight-bold px-2">0</span>
                                            <button type="button" class="btn btn-sm btn-rainbow btn-plus px-2 py-0" style="font-weight: bold;" {{ $isHabis ? 'disabled' : '' }}>
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12 text-center py-4 text-secondary">
                                Belum ada produk tersedia.
                            </div>
                            @endforelse
                    </div>

                    <!-- Wadah hidden input yang dikirim ke controller -->
                    <div id="hiddenItemsContainer"></div>

                    <div class="form-group mt-3 mb-0">
                        <label class="text-light small font-weight-bold">Catatan Pesanan (Opsional)</label>
                        <textarea name="catatan" class="form-control form-control-dark" rows="2" placeholder="Contoh: Tanpa sambal, extra keju, dll.">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kanan: Pelanggan & Pembayaran -->
        <div class="col-lg-4 mb-4">
            <div class="card card-dark shadow h-100">
                <div class="card-header">
                    <i class="fas fa-cash-register mr-2"></i> Pelanggan & Pembayaran
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Nama Pelanggan</label>
                        <input type="text"
                            name="nama_pelanggan"
                            list="daftarPelanggan"
                            class="form-control form-control-dark"
                            value="{{ old('nama_pelanggan') }}"
                            placeholder="Ketik nama pelanggan atau pilih..."
                            autocomplete="off"
                            required>
                        <datalist id="daftarPelanggan">
                            @foreach($pelanggans as $p)
                            <option value="{{ $p->nama }}">{{ $p->nomer_telepon }}</option>
                            @endforeach
                        </datalist>
                        <small class="text-secondary d-block mt-1">
                            Bisa pilih dari daftar atau ketik langsung nama pelanggan baru (walk-in).
                        </small>
                    </div>

                    <!-- Ringkasan Item Terpilih -->
                    <div class="mb-3 p-2 rounded" style="background-color: #161616; border: 1px solid #333;">
                        <small class="text-secondary d-block mb-1 font-weight-bold">Item Dipilih:</small>
                        <div id="ringkasanItem" class="small text-secondary">
                            Belum ada produk dipilih.
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Total Tagihan</label>
                        <input type="text" id="totalDisplay" class="form-control form-control-dark text-warning h5 font-weight-bold" value="Rp 0" readonly>
                    </div>

                    <div class="form-group">
                        <label class="text-light small font-weight-bold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="metodePembayaran" class="form-control form-control-dark" required>
                            <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="QRIS" {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                        </select>
                    </div>

                    <div id="infoQris" class="text-center p-3 rounded d-none mb-3" style="background-color: #161616; border: 1px solid #f5a623; color: #f5a623;">
                        <div class="small font-weight-bold mb-2">
                            <i class="fas fa-qrcode mr-1"></i> Scan QRIS untuk Membayar
                        </div>
                        <div class="bg-white p-2 rounded d-inline-block mb-2">
                            <img src="{{ asset('image/qrcode.png') }}" alt="QRIS Rainbow Roll Snack" class="img-fluid" style="max-width: 190px;">
                        </div>
                        <div class="small text-secondary mb-0">
                            Nominal otomatis pas sesuai total tagihan.<br>
                            Silakan arahkan pelanggan untuk scan QR di atas.
                        </div>
                    </div>

                    <div id="boxTunai">
                        <div class="form-group">
                            <label class="text-light small font-weight-bold">Nominal Uang Dibayar (Rp)</label>
                            <input type="number" name="nominal" id="nominalBayar" class="form-control form-control-dark" value="{{ old('nominal', 0) }}" min="0">
                        </div>
                        <div class="form-group">
                            <label class="text-light small font-weight-bold">Kembalian (Rp)</label>
                            <input type="text" id="kembalianDisplay" class="form-control form-control-dark font-weight-bold" value="Rp 0" readonly>
                        </div>
                    </div>

                    <button type="submit" id="btnSimpan" class="btn btn-rainbow btn-block py-2 mt-3" disabled>
                        <i class="fas fa-check-circle mr-1"></i> Simpan & Proses Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const cards = document.querySelectorAll('.produk-card');
    const hiddenContainer = document.getElementById('hiddenItemsContainer');
    const ringkasanItem = document.getElementById('ringkasanItem');
    const totalDisplay = document.getElementById('totalDisplay');
    const metodeSelect = document.getElementById('metodePembayaran');
    const boxTunai = document.getElementById('boxTunai');
    const infoQris = document.getElementById('infoQris');
    const nominalInput = document.getElementById('nominalBayar');
    const kembalianDisplay = document.getElementById('kembalianDisplay');
    const btnSimpan = document.getElementById('btnSimpan');

    const cart = {};
    let totalTagihan = 0;

    function formatRupiah(angka) {
        return 'Rp ' + (angka || 0).toLocaleString('id-ID');
    }

    function renderCart() {
        hiddenContainer.innerHTML = '';
        totalTagihan = 0;
        const listHtml = [];

        Object.keys(cart).forEach(id => {
            const item = cart[id];
            if (item.qty > 0) {
                const subtotal = item.harga * item.qty;
                totalTagihan += subtotal;

                hiddenContainer.innerHTML +=
                    `<input type="hidden" name="barang_id[]" value="${id}">` +
                    `<input type="hidden" name="qty[]" value="${item.qty}">`;

                listHtml.push(
                    `<div class="d-flex justify-content-between text-light mb-1">` +
                    `<span>${item.nama} <strong class="text-warning">x${item.qty}</strong></span>` +
                    `<span>${formatRupiah(subtotal)}</span>` +
                    `</div>`
                );
            }
        });

        ringkasanItem.innerHTML = listHtml.length ? listHtml.join('') : 'Belum ada produk dipilih.';
        totalDisplay.value = formatRupiah(totalTagihan);
        btnSimpan.disabled = totalTagihan === 0;
        hitungKembalian();
    }

    function hitungKembalian() {
        const nominal = parseInt(nominalInput.value) || 0;
        const kembalian = Math.max(0, nominal - totalTagihan);
        kembalianDisplay.value = formatRupiah(kembalian);
    }

    function toggleMetode() {
        if (metodeSelect.value === 'QRIS') {
            boxTunai.classList.add('d-none');
            infoQris.classList.remove('d-none');
        } else {
            boxTunai.classList.remove('d-none');
            infoQris.classList.add('d-none');
        }
    }

    cards.forEach(card => {
        const id = card.dataset.id;
        const harga = parseInt(card.dataset.harga) || 0;
        const stok = parseInt(card.dataset.stok) || 0;
        const nama = card.querySelector('.text-white.font-weight-bold.small').innerText.trim();
        const qtyText = card.querySelector('.qty-text');
        const btnPlus = card.querySelector('.btn-plus');
        const btnMinus = card.querySelector('.btn-minus');

        cart[id] = {
            nama,
            harga,
            stok,
            qty: 0
        };

        function updateCardUI() {
            qtyText.textContent = cart[id].qty;
            card.style.borderColor = cart[id].qty > 0 ? '#f5a623' : '#333';
            btnPlus.disabled = (cart[id].qty >= cart[id].stok);
            renderCart();
        }

        btnPlus.addEventListener('click', () => {
            if (cart[id].qty < cart[id].stok) {
                cart[id].qty++;
                updateCardUI();
            }
        });

        btnMinus.addEventListener('click', () => {
            if (cart[id].qty > 0) {
                cart[id].qty--;
                updateCardUI();
            }
        });
    });

    nominalInput.addEventListener('input', hitungKembalian);
    metodeSelect.addEventListener('change', toggleMetode);

    toggleMetode();
    renderCart();
</script>
@endpush