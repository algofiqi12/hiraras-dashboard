@extends('layouts.app')

@section('title', 'Kasir POS — Hirara\'s Coffee')
@section('page_title', 'Kasir & Transaksi POS')

@section('content')
<!-- Navigation Tabs -->
<ul class="nav nav-pills mb-4 gap-2 border-bottom border-secondary border-opacity-25 pb-3" id="posTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active px-4 py-2 font-mono fw-bold" id="kasir-tab" data-bs-toggle="tab" data-bs-target="#kasir-pane" type="button" role="tab">
            <i class="fa-solid fa-cash-register me-2"></i>KASIR POS
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link px-4 py-2 font-mono fw-bold" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat-pane" type="button" role="tab">
            <i class="fa-solid fa-clock-rotate-left me-2"></i>RIWAYAT TRANSAKSI
        </button>
    </li>
</ul>

<div class="tab-content" id="posTabContent">
    <!-- ═══════════ TAB 1: KASIR POS ═══════════ -->
    <div class="tab-pane fade show active" id="kasir-pane" role="tabpanel">
        <div class="row g-4">

            <!-- ── Left: Product Catalog ── -->
            <div class="col-lg-8">
                <!-- Search & Category Filters -->
                <div class="glass-card p-3 mb-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" id="searchProduk" class="form-control form-control-glass fs-7" placeholder="Cari menu / minuman...">
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex align-items-center gap-2 overflow-auto py-1" id="categoryFilterPills">
                                <button class="btn btn-sm btn-amber pill-cat active" data-cat="all">Semua</button>
                                @foreach($kategori as $k)
                                    <button class="btn btn-sm btn-outline-glass pill-cat" data-cat="{{ $k->id }}">{{ $k->nama_kategori }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="row g-3" id="productGrid">
                    @forelse($produk as $p)
                    <div class="col-xl-4 col-md-6 product-item" data-id="{{ $p->id }}" data-name="{{ $p->nama_produk }}" data-price="{{ (float)$p->harga }}" data-stock="{{ $p->stok }}" data-cat="{{ $p->kategori_id }}">
                        <div class="glass-card p-0 h-100 d-flex flex-column">
                            <!-- Product Image -->
                            <div class="pos-img-wrapper">
                                <img src="{{ $p->gambar_url }}" alt="{{ $p->nama_produk }}" class="pos-product-img">
                                <span class="pos-cat-badge">{{ $p->kategori->nama_kategori ?? 'Kopi' }}</span>
                            </div>
                            <!-- Product Info -->
                            <div class="px-3 pb-3 d-flex flex-column flex-grow-1 justify-content-between">
                                <div>
                                    <h6 class="fw-bold text-main m-0 mb-1 text-truncate" style="font-size: 0.9rem;">{{ $p->nama_produk }}</h6>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="pos-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                                        <span class="pos-stock-badge font-mono {{ $p->stok <= 10 ? 'low' : 'ok' }}">
                                            {{ $p->stok <= 0 ? 'Habis' : 'Stok: ' . $p->stok }}
                                        </span>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-amber w-100 fw-bold btn-add-cart"
                                    onclick="addToCart({{ $p->id }}, '{{ addslashes($p->nama_produk) }}', {{ (float)$p->harga }}, {{ $p->stok }})"
                                    {{ $p->stok <= 0 ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-cart-plus me-1"></i>
                                    {{ $p->stok <= 0 ? 'Stok Habis' : 'Tambah' }}
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-box-open fa-3x mb-3 text-dim opacity-25 d-block"></i>
                        <p class="text-dim fs-6 font-mono m-0">Belum ada produk aktif di katalog.</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- ── Right: Order Cart Sidebar ── -->
            <div class="col-lg-4">
                <div class="glass-card pos-cart-panel p-4 position-sticky" style="top: 20px;">
                    <!-- Cart Header -->
                    <div class="pos-cart-header">
                        <h5 class="fw-bold text-amber-glow">
                            <i class="fa-solid fa-basket-shopping me-2"></i>Pesanan
                            <span class="pos-cart-count" id="cartBadge" style="display: none;">0</span>
                        </h5>
                        <button class="btn btn-sm btn-outline-glass text-danger py-1 px-2 font-mono fs-8" onclick="clearCart()" title="Kosongkan keranjang">
                            <i class="fa-solid fa-trash-can me-1"></i>Reset
                        </button>
                    </div>

                    <!-- Cart Items -->
                    <div id="cartItemsList" style="max-height: 340px; overflow-y: auto;" class="pe-1 mb-3">
                        <div class="pos-empty-cart" id="emptyCartNotice">
                            <i class="fa-solid fa-cart-arrow-down"></i>
                            Keranjang masih kosong.<br>Klik produk untuk menambah pesanan.
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="pos-cart-summary">
                        <div class="d-flex justify-content-between mb-2 fs-8 text-dim">
                            <span>Total Item</span>
                            <span class="text-main fw-bold" id="cartTotalQty">0 item</span>
                        </div>
                        <div class="pos-total-row">
                            <span class="pos-total-label">Total</span>
                            <span class="pos-total-value" id="cartTotalPrice">Rp 0</span>
                        </div>
                        <button class="btn btn-amber w-100 py-3 fw-bold fs-6 text-uppercase" id="btnCheckout" onclick="openModalBayar()" disabled>
                            <i class="fa-solid fa-credit-card me-2"></i>Bayar Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════ TAB 2: RIWAYAT TRANSAKSI ═══════════ -->
    <div class="tab-pane fade" id="riwayat-pane" role="tabpanel">
        <div class="glass-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-amber-glow m-0"><i class="fa-solid fa-receipt me-2"></i>Riwayat Transaksi</h5>
                <span class="font-mono fs-8 text-dim">{{ count($riwayatTransaksi) }} transaksi terakhir</span>
            </div>
            <div class="table-responsive">
                <table class="table table-glass align-middle w-100" id="tableRiwayatTrx">
                    <thead>
                        <tr>
                            <th>Kode Trx</th>
                            <th>Tanggal & Jam</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th>Total</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayatTransaksi as $t)
                        <tr>
                            <td class="fw-bold font-mono text-amber-glow">{{ $t->kode_transaksi }}</td>
                            <td class="text-dim font-mono fs-7">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-main fw-semibold">{{ $t->kasir->name ?? 'Kasir' }}</td>
                            <td>
                                <span class="badge font-mono {{ $t->metode_pembayaran === 'cash' ? 'badge-method-cash' : 'badge-method-qris' }}">
                                    {{ strtoupper($t->metode_pembayaran) }}
                                </span>
                            </td>
                            <td class="fw-bold font-mono text-main">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-glass text-amber-glow me-1" onclick="previewStruk({{ $t->id }})" title="Preview struk">
                                    <i class="fa-solid fa-file-lines"></i>
                                </button>
                                <a href="{{ route('kasir.print', $t->id) }}" target="_blank" class="btn btn-sm btn-amber" title="Cetak struk">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════ MODAL: PEMBAYARAN ═══════════ -->
<div class="modal fade" id="modalBayar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-glass">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-amber-glow"><i class="fa-solid fa-cash-register me-2"></i>Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Total Tagihan -->
                <div class="pos-total-row mb-4" style="border-width: 2px;">
                    <div>
                        <span class="d-block text-dim font-mono fs-8 text-uppercase mb-1">Total Tagihan</span>
                        <span class="pos-total-value" id="modalTotalTagihan" style="font-size: 1.5rem;">Rp 0</span>
                    </div>
                    <i class="fa-solid fa-receipt fa-2x text-amber-glow opacity-25"></i>
                </div>

                <!-- Metode Pembayaran -->
                <div class="mb-3">
                    <label class="form-label text-main fw-semibold d-block mb-2">Metode Pembayaran</label>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="metode_pembayaran" id="metodeCash" value="cash" checked onchange="toggleMetodePay()">
                        <label class="btn btn-outline-glass font-mono fw-bold" for="metodeCash">💵 CASH</label>
                        <input type="radio" class="btn-check" name="metode_pembayaran" id="metodeQris" value="qris" onchange="toggleMetodePay()">
                        <label class="btn btn-outline-glass font-mono fw-bold" for="metodeQris">📲 QRIS</label>
                    </div>
                </div>

                <!-- Panel Cash -->
                <div id="panelCash">
                    <div class="mb-3">
                        <label for="inputUangDibayar" class="form-label text-main fw-semibold">Uang Dibayar <span class="text-danger">*</span></label>
                        <input type="number" id="inputUangDibayar" class="form-control form-control-glass font-mono fs-5 fw-bold" placeholder="0" oninput="hitungKembalian()">
                    </div>
                    <!-- Quick Money -->
                    <div class="d-flex gap-2 mb-3 flex-wrap" id="quickMoneyButtons">
                        <button class="btn btn-sm btn-outline-glass font-mono fs-8" onclick="setQuickMoney('pas')">Uang Pas</button>
                        <button class="btn btn-sm btn-outline-glass font-mono fs-8" onclick="setQuickMoney(10000)">10k</button>
                        <button class="btn btn-sm btn-outline-glass font-mono fs-8" onclick="setQuickMoney(20000)">20k</button>
                        <button class="btn btn-sm btn-outline-glass font-mono fs-8" onclick="setQuickMoney(50000)">50k</button>
                        <button class="btn btn-sm btn-outline-glass font-mono fs-8" onclick="setQuickMoney(100000)">100k</button>
                    </div>
                    <!-- Kembalian -->
                    <div class="pos-kembalian-box font-mono d-flex justify-content-between align-items-center" id="kembalianBox">
                        <span class="text-dim fs-7">Kembalian:</span>
                        <span class="fw-bold fs-5 text-success" id="valKembalian">Rp 0</span>
                    </div>
                </div>

                <!-- Panel QRIS -->
                <div id="panelQris" style="display: none;" class="text-center py-2">
                    <div class="p-3 bg-dark d-inline-block mb-2 rounded-3 border border-secondary border-opacity-25">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=HIRARAS-COFFEE-POS-SIMULATION&color=D97736&bgcolor=100C09" alt="QRIS Code" class="img-fluid rounded-2" style="width: 180px; height: 180px;">
                    </div>
                    <p class="text-main fw-bold m-0 fs-7">Scan QRIS — Hirara's Coffee</p>
                    <span class="qris-scan-label">⏳ Menunggu Pembayaran...</span>
                </div>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-outline-glass" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-amber py-2 px-4 fw-bold" id="btnProsesTrx" onclick="submitCheckout()">
                    <i class="fa-solid fa-check-circle me-1"></i>Konfirmasi Bayar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════ MODAL: STRUK PREVIEW ═══════════ -->
<div class="modal fade" id="modalStruk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-glass">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-amber-glow"><i class="fa-solid fa-receipt me-2"></i>Struk Transaksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body font-mono">
                <div class="p-4 text-start" id="strukContainer">
                    <div class="text-center mb-3 pt-2">
                        <h4 class="fw-bold text-amber-glow m-0">HIRARA'S COFFEE</h4>
                        <small class="text-dim fs-8">Specialty Roastery & Cafe</small>
                    </div>
                    <div class="border-top border-bottom border-secondary border-opacity-25 py-2 my-2 fs-8">
                        <div class="d-flex justify-content-between mb-1"><span class="text-dim">No Trx:</span><span class="text-main fw-bold" id="strukKode">-</span></div>
                        <div class="d-flex justify-content-between mb-1"><span class="text-dim">Waktu:</span><span class="text-main" id="strukTgl">-</span></div>
                        <div class="d-flex justify-content-between"><span class="text-dim">Kasir:</span><span class="text-main" id="strukKasir">-</span></div>
                    </div>

                    <div id="strukItemList" class="py-2 border-bottom border-secondary border-opacity-25 fs-8">
                        <!-- Populated by JS -->
                    </div>

                    <div class="pt-2 fs-7">
                        <div class="d-flex justify-content-between fw-bold mb-1"><span>TOTAL:</span><span class="text-amber-glow fs-6" id="strukTotal">Rp 0</span></div>
                        <div class="d-flex justify-content-between text-dim fs-8 mb-1"><span>Metode:</span><span class="text-main text-uppercase" id="strukMetode">-</span></div>
                        <div class="d-flex justify-content-between text-dim fs-8 mb-1"><span>Dibayar:</span><span class="text-main" id="strukDibayar">Rp 0</span></div>
                        <div class="d-flex justify-content-between text-dim fs-8"><span>Kembali:</span><span class="text-success fw-bold" id="strukKembali">Rp 0</span></div>
                    </div>

                    <div class="text-center mt-3 pt-2 border-top border-secondary border-opacity-25">
                        <small class="text-dim fs-9 font-mono">Terima Kasih Atas Kunjungan Anda!</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-outline-glass" data-bs-dismiss="modal">Tutup</button>
                <a href="#" id="btnCetakThermal" target="_blank" class="btn btn-amber py-2 px-3 fw-bold">
                    <i class="fa-solid fa-print me-1"></i>Cetak Struk
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ═══════════ State ═══════════
    let cart = [];
    let currentTotal = 0;

    $(document).ready(function() {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // DataTable Riwayat
        $('#tableRiwayatTrx').DataTable({
            order: [[1, 'desc']],
            language: {
                search: "Cari:",
                lengthMenu: "Tampil _MENU_ data",
                info: "_START_ - _END_ dari _TOTAL_ transaksi",
                infoEmpty: "Belum ada data",
                zeroRecords: "Tidak ditemukan",
                paginate: { next: "→", previous: "←" }
            }
        });

        // Live Search
        $('#searchProduk').on('input', filterProducts);

        // Category Pills
        $('.pill-cat').on('click', function() {
            $('.pill-cat').removeClass('btn-amber active').addClass('btn-outline-glass');
            $(this).removeClass('btn-outline-glass').addClass('btn-amber active');
            filterProducts();
        });
    });

    function filterProducts() {
        const query = $('#searchProduk').val().toLowerCase().trim();
        const activeCat = $('.pill-cat.btn-amber').data('cat');

        $('.product-item').each(function() {
            const name = $(this).data('name').toLowerCase();
            const cat = $(this).data('cat');
            const matchQ = !query || name.includes(query);
            const matchC = (activeCat === 'all' || activeCat == cat);
            $(this).toggle(matchQ && matchC);
        });
    }

    // ═══════════ Cart Functions ═══════════
    function addToCart(id, name, price, maxStock) {
        const idx = cart.findIndex(i => i.id === id);

        if (idx > -1) {
            if (cart[idx].qty + 1 > maxStock) {
                Swal.fire({ icon: 'warning', title: 'Stok Terbatas!', text: `Sisa stok "${name}": ${maxStock} item`, background: '#14100C', color: '#F4EBE1', confirmButtonColor: '#D97736' });
                return;
            }
            cart[idx].qty += 1;
        } else {
            cart.push({ id, name, price, qty: 1, maxStock });
        }

        renderCart();
        bumpCartBadge();
    }

    function updateQty(id, delta) {
        const idx = cart.findIndex(i => i.id === id);
        if (idx === -1) return;

        const newQty = cart[idx].qty + delta;
        if (newQty <= 0) {
            cart.splice(idx, 1);
        } else if (newQty > cart[idx].maxStock) {
            Swal.fire({ icon: 'warning', title: 'Stok Terbatas!', text: `Maksimal: ${cart[idx].maxStock}`, background: '#14100C', color: '#F4EBE1', confirmButtonColor: '#D97736' });
            return;
        } else {
            cart[idx].qty = newQty;
        }
        renderCart();
    }

    function removeFromCart(id) {
        cart = cart.filter(i => i.id !== id);
        renderCart();
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    function bumpCartBadge() {
        const badge = $('#cartBadge');
        badge.removeClass('bump');
        void badge[0].offsetWidth; // force reflow
        badge.addClass('bump');
    }

    function renderCart() {
        const list = $('#cartItemsList');
        const badge = $('#cartBadge');
        list.empty();

        if (cart.length === 0) {
            list.append(`
                <div class="pos-empty-cart">
                    <i class="fa-solid fa-cart-arrow-down"></i>
                    Keranjang masih kosong.<br>Klik produk untuk menambahkan.
                </div>
            `);
            $('#cartTotalQty').text('0 item');
            $('#cartTotalPrice').text('Rp 0');
            $('#btnCheckout').prop('disabled', true);
            badge.hide();
            currentTotal = 0;
            return;
        }

        let totalQty = 0, totalPrice = 0;

        cart.forEach(item => {
            const sub = item.qty * item.price;
            totalQty += item.qty;
            totalPrice += sub;

            list.append(`
                <div class="pos-cart-item font-mono">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="fw-bold text-main fs-7 text-truncate" style="max-width: 170px;">${item.name}</span>
                        <button class="btn-cart-remove" onclick="removeFromCart(${item.id})" title="Hapus"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center fs-8">
                        <span class="text-dim">@ Rp ${item.price.toLocaleString('id-ID')}</span>
                        <div class="pos-qty-stepper">
                            <button class="btn-qty" onclick="updateQty(${item.id}, -1)">−</button>
                            <span class="qty-value">${item.qty}</span>
                            <button class="btn-qty" onclick="updateQty(${item.id}, 1)">+</button>
                        </div>
                        <span class="fw-bold text-main">Rp ${sub.toLocaleString('id-ID')}</span>
                    </div>
                </div>
            `);
        });

        currentTotal = totalPrice;
        $('#cartTotalQty').text(`${totalQty} item`);
        $('#cartTotalPrice').text(`Rp ${totalPrice.toLocaleString('id-ID')}`);
        $('#btnCheckout').prop('disabled', false);
        badge.text(totalQty).show();
    }

    // ═══════════ Payment Modal ═══════════
    function openModalBayar() {
        if (!cart.length) return;
        $('#modalTotalTagihan').text(`Rp ${currentTotal.toLocaleString('id-ID')}`);
        $('#inputUangDibayar').val('');
        $('#valKembalian').text('Rp 0').removeClass('text-danger').addClass('text-success');
        $('#kembalianBox').removeClass('positive negative');
        $('#metodeCash').prop('checked', true);
        toggleMetodePay();
        $('#modalBayar').modal('show');
        setTimeout(() => { $('#inputUangDibayar').focus(); }, 500);
    }

    function toggleMetodePay() {
        const me = $('input[name="metode_pembayaran"]:checked').val();
        $('#panelCash').toggle(me === 'cash');
        $('#panelQris').toggle(me === 'qris');
    }

    function setQuickMoney(val) {
        $('#inputUangDibayar').val(val === 'pas' ? currentTotal : val);
        hitungKembalian();
    }

    function hitungKembalian() {
        const dibayar = parseFloat($('#inputUangDibayar').val()) || 0;
        const kembalian = dibayar - currentTotal;
        const box = $('#kembalianBox');

        if (kembalian < 0) {
            $('#valKembalian').text(`Kurang Rp ${Math.abs(kembalian).toLocaleString('id-ID')}`).removeClass('text-success').addClass('text-danger');
            box.removeClass('positive').addClass('negative');
        } else {
            $('#valKembalian').text(`Rp ${kembalian.toLocaleString('id-ID')}`).removeClass('text-danger').addClass('text-success');
            box.removeClass('negative').addClass('positive');
        }
    }

    function submitCheckout() {
        const me = $('input[name="metode_pembayaran"]:checked').val();
        const dibayar = parseFloat($('#inputUangDibayar').val()) || 0;

        if (me === 'cash' && dibayar < currentTotal) {
            Swal.fire({ icon: 'error', title: 'Uang Kurang!', text: 'Pembayaran tunai kurang dari total tagihan.', background: '#14100C', color: '#F4EBE1', confirmButtonColor: '#B93829' });
            return;
        }

        const payload = {
            metode_pembayaran: me,
            jumlah_dibayar: me === 'qris' ? currentTotal : dibayar,
            items: cart.map(i => ({ id: i.id, qty: i.qty, harga: i.price }))
        };

        $('#btnProsesTrx').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');

        $.ajax({
            url: "{{ route('kasir.checkout') }}",
            type: 'POST',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            success: function(res) {
                $('#modalBayar').modal('hide');
                clearCart();
                showStrukModal(res.data);
                Swal.fire({ icon: 'success', title: 'Transaksi Sukses! ☕', text: res.message, background: '#14100C', color: '#F4EBE1', confirmButtonColor: '#D97736' });
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal!', text: xhr.responseJSON?.message || 'Gagal memproses.', background: '#14100C', color: '#F4EBE1', confirmButtonColor: '#B93829' });
            },
            complete: function() {
                $('#btnProsesTrx').prop('disabled', false).html('<i class="fa-solid fa-check-circle me-1"></i>Konfirmasi Bayar');
            }
        });
    }

    // ═══════════ Struk Preview ═══════════
    function showStrukModal(data) {
        $('#strukKode').text(data.kode_transaksi);
        $('#strukTgl').text(new Date(data.created_at).toLocaleString('id-ID'));
        $('#strukKasir').text(data.kasir ? data.kasir.name : 'Kasir');
        $('#strukTotal').text(`Rp ${parseFloat(data.total).toLocaleString('id-ID')}`);
        $('#strukMetode').text(data.metode_pembayaran);
        $('#strukDibayar').text(`Rp ${parseFloat(data.jumlah_dibayar).toLocaleString('id-ID')}`);
        $('#strukKembali').text(`Rp ${parseFloat(data.kembalian).toLocaleString('id-ID')}`);

        const items = $('#strukItemList').empty();
        if (data.detail_transaksi) {
            data.detail_transaksi.forEach(item => {
                const name = item.produk ? item.produk.nama_produk : 'Produk';
                items.append(`
                    <div class="mb-1">
                        <div class="fw-bold text-main">${name}</div>
                        <div class="d-flex justify-content-between text-dim">
                            <span>${item.qty} x Rp ${parseFloat(item.harga_satuan).toLocaleString('id-ID')}</span>
                            <span class="text-main">Rp ${parseFloat(item.subtotal).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                `);
            });
        }

        $('#btnCetakThermal').attr('href', `/kasir/transaksi/${data.id}/print`);
        $('#modalStruk').modal('show');
    }

    function previewStruk(id) {
        $.get(`/kasir/transaksi/${id}`, function(res) {
            if (res.success) showStrukModal(res.data);
        });
    }
</script>
@endpush
@endsection
