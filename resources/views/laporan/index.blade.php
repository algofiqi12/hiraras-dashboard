@extends('layouts.app')

@section('title', 'Laporan Penjualan — Hirara\'s Coffee')
@section('page_title', 'Laporan & Analisis Penjualan')

@section('content')
<!-- Filter Period Card -->
<div class="glass-card p-4 mb-4">
    <h5 class="fw-bold text-amber-glow mb-3"><i class="fa-solid fa-sliders me-2"></i>Filter Periode Laporan</h5>
    <form method="GET" action="{{ route('laporan.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4 col-sm-6">
            <label for="startDate" class="form-label text-dim font-mono fs-8 text-uppercase">Tanggal Mulai</label>
            <input type="date" id="startDate" name="start_date" class="form-control form-control-glass" value="{{ $startDate }}">
        </div>
        <div class="col-md-4 col-sm-6">
            <label for="endDate" class="form-label text-dim font-mono fs-8 text-uppercase">Tanggal Akhir</label>
            <input type="date" id="endDate" name="end_date" class="form-control form-control-glass" value="{{ $endDate }}">
        </div>
        <div class="col-md-4 col-12 d-flex gap-2">
            <button type="submit" class="btn btn-amber flex-grow-1 py-2.5">
                <i class="fa-solid fa-magnifying-glass me-1"></i> Filter
            </button>
            <a href="{{ route('laporan.index') }}" class="btn btn-outline-glass py-2.5 px-3" title="Reset filter">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        </div>
    </form>
</div>

<!-- Report Summary Cards -->
<div class="row g-4 mb-4">
    <!-- Total Omset -->
    <div class="col-md-4">
        <div class="metric-card">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-dim fs-8 text-uppercase font-mono">Total Omset Penjualan</span>
                    <div class="metric-icon-box bg-warning bg-opacity-10 text-amber-glow">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-amber-glow font-mono m-0">Rp {{ number_format($totalOmset, 0, ',', '.') }}</h3>
            </div>
            <div class="metric-footer">
                <i class="fa-solid fa-calendar text-amber-glow"></i>
                <span>Periode Terpilih</span>
            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-md-4">
        <div class="metric-card">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-dim fs-8 text-uppercase font-mono">Transaksi Sukses</span>
                    <div class="metric-icon-box bg-success bg-opacity-10 text-teal-accent">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-teal-accent font-mono m-0">{{ $totalTransaksi }} TRX</h3>
            </div>
            <div class="metric-footer">
                <i class="fa-solid fa-circle-check text-teal-accent"></i>
                <span>Metode Cash & QRIS</span>
            </div>
        </div>
    </div>

    <!-- Rata-rata per Transaksi -->
    <div class="col-md-4">
        <div class="metric-card">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-dim fs-8 text-uppercase font-mono">Rata-rata Penjualan</span>
                    <div class="metric-icon-box bg-info bg-opacity-10 text-info">
                        <i class="fa-solid fa-calculator"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-info font-mono m-0">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</h3>
            </div>
            <div class="metric-footer">
                <i class="fa-solid fa-chart-line text-info"></i>
                <span>Nilai Rata-rata / TRX</span>
            </div>
        </div>
    </div>
</div>

<!-- Data Table Card -->
<div class="glass-card p-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <h5 class="fw-bold text-amber-glow m-0"><i class="fa-solid fa-receipt me-2"></i>Rincian Transaksi Selesai</h5>
        <div class="d-flex gap-2">
            <!-- PDF Export Link -->
            <a href="{{ route('laporan.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-outline-glass text-danger font-mono fs-8 py-2">
                <i class="fa-solid fa-file-pdf me-1"></i> Export PDF
            </a>
            <!-- Excel Export Link -->
            <a href="{{ route('laporan.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-outline-glass text-success font-mono fs-8 py-2">
                <i class="fa-solid fa-file-excel me-1"></i> Export Excel
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-glass align-middle w-100" id="tableLaporan">
            <thead>
                <tr>
                    <th>Kode Trx</th>
                    <th>Tanggal & Jam</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th class="text-end">Struk</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $t)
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
                        <button class="btn btn-sm btn-outline-glass text-amber-glow" onclick="previewStruk({{ $t->id }})" title="Preview struk">
                            <i class="fa-solid fa-file-lines"></i>
                        </button>
                        <a href="{{ route('kasir.print', $t->id) }}" target="_blank" class="btn btn-sm btn-amber ms-1" title="Cetak struk">
                            <i class="fa-solid fa-print"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Struk Preview -->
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
    $(document).ready(function() {
        // Initialize DataTable
        $('#tableLaporan').DataTable({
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
    });

    function previewStruk(id) {
        $.get(`/kasir/transaksi/${id}`, function(res) {
            if (res.success) {
                const data = res.data;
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
        });
    }
</script>
@endpush
@endsection
