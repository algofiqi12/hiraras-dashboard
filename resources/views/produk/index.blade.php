@extends('layouts.app')

@section('title', 'Kelola Produk — Hirara\'s Coffee')
@section('page_title', 'Kelola Produk & Stok')

@section('content')
<div class="row g-4">
    <!-- Header Card -->
    <div class="col-12">
        <div class="glass-card p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="fw-bold text-amber-glow m-0"><i class="fa-solid fa-box-open me-2"></i>Katalog Produk & Penyesuaian Stok</h5>
                <p class="text-dim fs-6 m-0">Kelola menu makanan/minuman, upload foto, atur harga, dan penyesuaian stok produk Hirara's Coffee.</p>
            </div>
            <button class="btn btn-amber" onclick="openModalTambahProduk()">
                <i class="fa-solid fa-plus me-2"></i>Tambah Produk Baru
            </button>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="col-12">
        <div class="glass-card p-3 d-flex flex-wrap align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-filter text-amber-glow"></i>
                <span class="fw-semibold text-main fs-7">Filter Data:</span>
            </div>
            <div style="min-width: 200px;">
                <select id="filterKategori" class="form-select form-control-glass fs-7">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div style="min-width: 160px;">
                <select id="filterStatus" class="form-select form-control-glass fs-7">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table table-glass align-middle w-100" id="tableProduk">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-end" style="width: 220px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Populated via AJAX / DataTables -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form Produk (Tambah & Edit) -->
<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-content-glass">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-amber-glow" id="modalProdukTitle">
                    <i class="fa-solid fa-box me-2"></i>Tambah Produk Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formProduk" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="produkId" name="id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="nama_produk" class="form-label text-main fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" id="nama_produk" name="nama_produk" class="form-control form-control-glass" placeholder="Contoh: Iced Caramel Latte" required>
                                <div class="invalid-feedback" id="error_nama_produk"></div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label for="kategori_id" class="form-label text-main fw-semibold">Kategori <span class="text-danger">*</span></label>
                                    <select id="kategori_id" name="kategori_id" class="form-select form-control-glass" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategori as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback" id="error_kategori_id"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label text-main fw-semibold">Status Produk <span class="text-danger">*</span></label>
                                    <select id="status" name="status" class="form-select form-control-glass" required>
                                        <option value="aktif">Aktif (Tampil di POS)</option>
                                        <option value="nonaktif">Nonaktif (Disembunyikan)</option>
                                    </select>
                                    <div class="invalid-feedback" id="error_status"></div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label for="harga" class="form-label text-main fw-semibold">Harga Jual (Rp) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-dark border-glass text-amber-glow">Rp</span>
                                        <input type="number" id="harga" name="harga" class="form-control form-control-glass" placeholder="25000" min="0" required>
                                    </div>
                                    <div class="invalid-feedback d-block" id="error_harga"></div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="stok" class="form-label text-main fw-semibold">Stok Awal <span class="text-danger">*</span></label>
                                    <input type="number" id="stok" name="stok" class="form-control form-control-glass" placeholder="50" min="0" required>
                                    <div class="invalid-feedback" id="error_stok"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Image Preview Column -->
                        <div class="col-md-4 text-center">
                            <label class="form-label text-main fw-semibold d-block">Foto Produk</label>
                            <div class="border border-secondary border-opacity-25 rounded-4 p-3 bg-dark bg-opacity-50 mb-2">
                                <img id="previewGambar" src="https://ui-avatars.com/api/?name=Coffee&background=2A201B&color=F59E0B&size=150" 
                                     alt="Preview" class="rounded-3 img-fluid shadow-sm" style="max-height: 140px; object-fit: cover;">
                            </div>
                            <input type="file" id="gambar" name="gambar" class="form-control form-control-glass fs-7" accept="image/*" onchange="previewImage(this)">
                            <small class="text-dim fs-8 d-block mt-1">Format: JPG, PNG, WEBP, BMP. Max: 10MB.</small>
                            <div class="invalid-feedback d-block" id="error_gambar"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-outline-glass text-main" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-amber" id="btnSubmitProduk">
                        <i class="fa-solid fa-save me-1"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Penyesuaian Stok (Restock Cepat) -->
<div class="modal fade" id="modalStok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content modal-content-glass">
            <div class="modal-header border-secondary border-opacity-25">
                <h6 class="modal-title fw-bold text-amber-glow">
                    <i class="fa-solid fa-cubes me-2"></i>Penyesuaian Stok
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formStok">
                @csrf
                @method('PATCH')
                <input type="hidden" id="stokProdukId">
                <div class="modal-body text-center">
                    <p class="fs-7 text-main mb-2" id="stokNamaProduk">-</p>
                    <div class="mb-3">
                        <label for="inputStok" class="form-label text-dim fs-8">Jumlah Stok Baru</label>
                        <input type="number" id="inputStok" name="stok" class="form-control form-control-glass text-center fw-bold fs-5" min="0" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-sm btn-outline-glass text-main" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-amber" id="btnSubmitStok">Simpan Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Riwayat Log Stok -->
<div class="modal fade" id="modalLogStok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-content-glass">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-amber-glow">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i>Riwayat Perubahan Stok
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="fs-7 text-main mb-3">Produk: <strong id="logNamaProduk" class="text-amber-glow"></strong></p>
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-glass align-middle fs-7">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Perubahan</th>
                                <th>Tipe</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="logStokTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-secondary border-opacity-25">
                <button type="button" class="btn btn-outline-glass text-main" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let tableProduk;

    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        tableProduk = $('#tableProduk').DataTable({
            processing: true,
            ajax: {
                url: "{{ route('produk.data') }}",
                data: function(d) {
                    d.kategori_id = $('#filterKategori').val();
                    d.status = $('#filterStatus').val();
                },
                dataSrc: 'data'
            },
            columns: [
                { 
                    data: 'gambar_url',
                    orderable: false,
                    render: function(data, type, row) {
                        const img = data ? data : 'https://ui-avatars.com/api/?name=' + encodeURIComponent(row.nama_produk) + '&background=2A201B&color=F59E0B';
                        return `<img src="${img}" class="rounded-3 border border-secondary border-opacity-25" style="width: 44px; height: 44px; object-fit: cover;">`;
                    }
                },
                { 
                    data: 'nama_produk',
                    render: function(data) {
                        return `<span class="fw-bold text-main">${data}</span>`;
                    }
                },
                { 
                    data: 'kategori',
                    render: function(data) {
                        return data ? `<span class="badge bg-dark border border-secondary border-opacity-50 text-dim fs-7">${data.nama_kategori}</span>` : '-';
                    }
                },
                { 
                    data: 'harga',
                    render: function(data) {
                        const val = parseFloat(data) || 0;
                        return `<span class="fw-semibold text-amber-glow">Rp ${val.toLocaleString('id-ID')}</span>`;
                    }
                },
                { 
                    data: 'stok',
                    render: function(data) {
                        const stok = parseInt(data) || 0;
                        let badgeClass = 'bg-success text-white';
                        if (stok === 0) {
                            badgeClass = 'bg-danger text-white';
                        } else if (stok <= 10) {
                            badgeClass = 'bg-warning text-dark';
                        }
                        return `<span class="badge ${badgeClass} px-2.5 py-1.5 fs-7">${stok} ${stok === 0 ? '(Habis)' : 'unit'}</span>`;
                    }
                },
                { 
                    data: 'status',
                    render: function(data) {
                        if (data === 'aktif') {
                            return `<span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 fs-8"><i class="fa-solid fa-check me-1"></i>Aktif</span>`;
                        }
                        return `<span class="badge bg-secondary bg-opacity-25 text-muted border border-secondary border-opacity-25 fs-8"><i class="fa-solid fa-ban me-1"></i>Nonaktif</span>`;
                    }
                },
                {
                    data: null,
                    className: 'text-end',
                    orderable: false,
                    render: function(data) {
                        return `
                            <button class="btn btn-sm btn-outline-glass text-info me-1" onclick="openModalStok(${data.id}, '${data.nama_produk}', ${data.stok})" title="Penyesuaian Stok">
                                <i class="fa-solid fa-boxes-stacked"></i> Stok
                            </button>
                            <button class="btn btn-sm btn-outline-glass text-amber me-1" onclick="openModalLogStok(${data.id}, '${data.nama_produk}')" title="Riwayat Stok">
                                <i class="fa-solid fa-clock-rotate-left"></i> Log
                            </button>
                            <button class="btn btn-sm btn-outline-glass text-warning me-1" onclick="editProduk(${data.id})" title="Edit Produk">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-outline-glass text-danger" onclick="deleteProduk(${data.id}, '${data.nama_produk}')" title="Hapus">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        `;
                    }
                }
            ],
            language: {
                search: "Cari Produk:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ produk",
                infoEmpty: "Tidak ada data produk",
                zeroRecords: "Produk tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });

        // Trigger filter
        $('#filterKategori, #filterStatus').on('change', function() {
            tableProduk.ajax.reload();
        });

        // Submit form produk (Tambah & Edit via FormData)
        $('#formProduk').on('submit', function(e) {
            e.preventDefault();
            $('.form-control, .form-select').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            // Validasi file gambar di sisi klien (sebelum upload ke server)
            const gambarInput = document.getElementById('gambar');
            if (gambarInput.files.length > 0) {
                const file = gambarInput.files[0];
                const maxSize = 20 * 1024 * 1024; // 20MB
                const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/bmp'];

                if (file.size > maxSize) {
                    $('#gambar').addClass('is-invalid');
                    $('#error_gambar').text(`Ukuran file terlalu besar (${(file.size / 1024 / 1024).toFixed(1)} MB). Maksimal 20MB.`).addClass('d-block');
                    Swal.fire({
                        icon: 'warning', title: 'File Terlalu Besar!',
                        text: `Ukuran gambar ${(file.size / 1024 / 1024).toFixed(1)} MB melebihi batas 20MB.`,
                        background: '#120E0B', color: '#F3F4F6', confirmButtonColor: '#F59E0B'
                    });
                    return;
                }

                if (!allowedTypes.includes(file.type)) {
                    $('#gambar').addClass('is-invalid');
                    $('#error_gambar').text('Format file tidak didukung. Gunakan JPG, PNG, WEBP, GIF, atau BMP.').addClass('d-block');
                    return;
                }
            }

            const id = $('#produkId').val();
            const url = id ? `/produk/${id}` : "{{ route('produk.store') }}";
            
            const formData = new FormData(this);
            if (id) {
                formData.append('_method', 'PUT');
            }

            $('#btnSubmitProduk').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    $('#modalProduk').modal('hide');
                    tableProduk.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        background: '#120E0B',
                        color: '#F3F4F6',
                        confirmButtonColor: '#F59E0B'
                    });
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let firstErr = '';
                        $.each(errors, function(field, messages) {
                            if (!firstErr) firstErr = messages[0];
                            $(`#${field}`).addClass('is-invalid');
                            $(`#error_${field}`).text(messages[0]).addClass('d-block');
                        });
                        Swal.fire({
                            icon: 'warning',
                            title: 'Validasi Gagal!',
                            text: firstErr || 'Mohon periksa kembali inputan Anda.',
                            background: '#120E0B',
                            color: '#F3F4F6',
                            confirmButtonColor: '#F59E0B'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan sistem.',
                            background: '#120E0B',
                            color: '#F3F4F6',
                            confirmButtonColor: '#F43F5E'
                        });
                    }
                },
                complete: function() {
                    $('#btnSubmitProduk').prop('disabled', false).html('<i class="fa-solid fa-save me-1"></i> Simpan Produk');
                }
            });
        });

        // Submit form penyesuaian stok
        $('#formStok').on('submit', function(e) {
            e.preventDefault();
            const id = $('#stokProdukId').val();
            
            $('#btnSubmitStok').prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: `/produk/${id}/stok`,
                type: 'PATCH',
                data: $(this).serialize(),
                success: function(response) {
                    $('#modalStok').modal('hide');
                    tableProduk.ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'Stok Diperbarui!',
                        text: response.message,
                        background: '#120E0B',
                        color: '#F3F4F6',
                        confirmButtonColor: '#F59E0B'
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: xhr.responseJSON?.message || 'Gagal mengubah stok.',
                        background: '#120E0B',
                        color: '#F3F4F6',
                        confirmButtonColor: '#F43F5E'
                    });
                },
                complete: function() {
                    $('#btnSubmitStok').prop('disabled', false).text('Simpan Stok');
                }
            });
        });
    });

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#previewGambar').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function openModalTambahProduk() {
        $('#formProduk')[0].reset();
        $('#produkId').val('');
        $('.form-control, .form-select').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#previewGambar').attr('src', 'https://ui-avatars.com/api/?name=Coffee&background=2A201B&color=F59E0B&size=150');
        $('#modalProdukTitle').html('<i class="fa-solid fa-box me-2"></i>Tambah Produk Baru');
        $('#modalProduk').modal('show');
    }

    function editProduk(id) {
        $('.form-control, .form-select').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        $.get(`/produk/${id}`, function(response) {
            if (response.success) {
                const data = response.data;
                $('#produkId').val(data.id);
                $('#nama_produk').val(data.nama_produk);
                $('#kategori_id').val(data.kategori_id);
                $('#harga').val(parseInt(data.harga));
                $('#stok').val(data.stok);
                $('#status').val(data.status);
                
                const img = data.gambar_url ? data.gambar_url : 'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.nama_produk) + '&background=2A201B&color=F59E0B&size=150';
                $('#previewGambar').attr('src', img);

                $('#modalProdukTitle').html('<i class="fa-solid fa-pen-to-square me-2"></i>Edit Data Produk');
                $('#modalProduk').modal('show');
            }
        });
    }

    function openModalStok(id, name, currentStok) {
        $('#stokProdukId').val(id);
        $('#stokNamaProduk').text(name);
        $('#inputStok').val(currentStok);
        $('#modalStok').modal('show');
    }

    function deleteProduk(id, name) {
        Swal.fire({
            title: 'Hapus Produk?',
            text: `Apakah Anda yakin ingin menghapus produk "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#F43F5E',
            cancelButtonColor: '#4B5563',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#120E0B',
            color: '#F3F4F6'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/produk/${id}`,
                    type: 'DELETE',
                    success: function(response) {
                        tableProduk.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: response.message,
                            background: '#120E0B',
                            color: '#F3F4F6',
                            confirmButtonColor: '#F59E0B'
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: xhr.responseJSON?.message || 'Gagal menghapus produk.',
                            background: '#120E0B',
                            color: '#F3F4F6',
                            confirmButtonColor: '#F43F5E'
                        });
                    }
                });
            }
        });
    }

    function openModalLogStok(id, name) {
        $('#logNamaProduk').text(name);
        $('#logStokTableBody').html('<tr><td colspan="5" class="text-center py-3"><i class="fa-solid fa-spinner fa-spin me-2"></i>Memuat riwayat...</td></tr>');
        $('#modalLogStok').modal('show');

        $.get(`/produk/${id}/stok-logs`, function(response) {
            if (response.success) {
                let rows = '';
                if (response.data.length === 0) {
                    rows = '<tr><td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat perubahan stok.</td></tr>';
                } else {
                    response.data.forEach(function(log) {
                        const date = new Date(log.created_at).toLocaleString('id-ID', {
                            dateStyle: 'medium',
                            timeStyle: 'short'
                        });
                        const change = log.jumlah_perubahan > 0 ? `+${log.jumlah_perubahan}` : log.jumlah_perubahan;
                        const changeClass = log.jumlah_perubahan > 0 ? 'text-success' : 'text-danger';
                        const tipeClass = log.tipe === 'transaksi' ? 'bg-dark border border-secondary border-opacity-50 text-amber-glow' : 'bg-secondary bg-opacity-25 text-main';
                        const tipeLabel = log.tipe === 'transaksi' ? 'Transaksi' : 'Manual';
                        
                        rows += `
                            <tr>
                                <td>${date}</td>
                                <td>${log.user ? log.user.name : '-'}</td>
                                <td class="fw-bold ${changeClass}">${change}</td>
                                <td><span class="badge ${tipeClass} fs-8">${tipeLabel}</span></td>
                                <td>${log.keterangan || '-'}</td>
                            </tr>
                        `;
                    });
                }
                $('#logStokTableBody').html(rows);
            }
        });
    }
</script>
@endpush
@endsection
