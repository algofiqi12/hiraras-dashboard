@extends('layouts.app')

@section('title', 'Kategori Produk — Hirara\'s Coffee')
@section('page_title', 'Kelola Kategori Produk')

@section('content')
<div class="row g-4">
    <!-- Header Card -->
    <div class="col-12">
        <div class="glass-card p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="fw-bold text-amber-glow m-0"><i class="fa-solid fa-tags me-2"></i>Daftar Kategori Produk</h5>
                <p class="text-dim fs-6 m-0">Kelola kelompok & jenis menu produk Hirara's Coffee.</p>
            </div>
            <button class="btn btn-amber" onclick="openModalTambah()">
                <i class="fa-solid fa-plus me-2"></i>Tambah Kategori Baru
            </button>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table table-glass align-middle w-100" id="tableKategori">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Produk</th>
                            <th>Tanggal Dibuat</th>
                            <th class="text-end" style="width: 180px;">Aksi</th>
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

<!-- Modal Form Kategori (Tambah & Edit) -->
<div class="modal fade" id="modalKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-glass">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-amber-glow" id="modalKategoriTitle">
                    <i class="fa-solid fa-tag me-2"></i>Tambah Kategori Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formKategori">
                @csrf
                <input type="hidden" id="kategoriId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label text-main fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" id="nama_kategori" name="nama_kategori" class="form-control form-control-glass" placeholder="Contoh: Kopi Espreso, Non-Kopi, Snack..." required>
                        <div class="invalid-feedback" id="error_nama_kategori"></div>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-outline-glass text-main" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-amber" id="btnSubmitKategori">
                        <i class="fa-solid fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let tableKategori;

    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        tableKategori = $('#tableKategori').DataTable({
            processing: true,
            ajax: {
                url: "{{ route('kategori.data') }}",
                dataSrc: 'data'
            },
            columns: [
                { 
                    data: null, 
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    } 
                },
                { 
                    data: 'nama_kategori',
                    render: function(data) {
                        return `<span class="fw-semibold text-main">${data}</span>`;
                    }
                },
                { 
                    data: 'produk_count',
                    render: function(data) {
                        return `<span class="badge bg-secondary bg-opacity-25 text-amber-glow border border-secondary border-opacity-25 px-2.5 py-1.5 fs-7"><i class="fa-solid fa-box me-1"></i>${data || 0} Produk</span>`;
                    }
                },
                { 
                    data: 'created_at',
                    render: function(data) {
                        if (!data) return '-';
                        const date = new Date(data);
                        return `<span class="text-dim fs-7">${date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })}</span>`;
                    }
                },
                {
                    data: null,
                    className: 'text-end',
                    orderable: false,
                    render: function(data) {
                        return `
                            <button class="btn btn-sm btn-outline-glass text-warning me-1" onclick="editKategori(${data.id})">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-outline-glass text-danger" onclick="deleteKategori(${data.id}, '${data.nama_kategori}')">
                                <i class="fa-solid fa-trash-can"></i> Hapus
                            </button>
                        `;
                    }
                }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ kategori",
                infoEmpty: "Tidak ada data kategori",
                zeroRecords: "Kategori tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });

        // Handle submit form (Create / Edit)
        $('#formKategori').on('submit', function(e) {
            e.preventDefault();
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            const id = $('#kategoriId').val();
            const url = id ? `/kategori/${id}` : "{{ route('kategori.store') }}";
            const method = id ? 'PUT' : 'POST';

            $('#btnSubmitKategori').prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...');

            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                success: function(response) {
                    $('#modalKategori').modal('hide');
                    tableKategori.ajax.reload();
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
                        $.each(errors, function(field, messages) {
                            $(`#${field}`).addClass('is-invalid');
                            $(`#error_${field}`).text(messages[0]);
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
                    $('#btnSubmitKategori').prop('disabled', false).html('<i class="fa-solid fa-save me-1"></i> Simpan');
                }
            });
        });
    });

    function openModalTambah() {
        $('#formKategori')[0].reset();
        $('#kategoriId').val('');
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#modalKategoriTitle').html('<i class="fa-solid fa-tag me-2"></i>Tambah Kategori Baru');
        $('#modalKategori').modal('show');
    }

    function editKategori(id) {
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        
        $.get(`/kategori/${id}`, function(response) {
            if (response.success) {
                $('#kategoriId').val(response.data.id);
                $('#nama_kategori').val(response.data.nama_kategori);
                $('#modalKategoriTitle').html('<i class="fa-solid fa-pen-to-square me-2"></i>Edit Kategori Produk');
                $('#modalKategori').modal('show');
            }
        });
    }

    function deleteKategori(id, name) {
        Swal.fire({
            title: 'Hapus Kategori?',
            text: `Apakah Anda yakin ingin menghapus kategori "${name}"?`,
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
                    url: `/kategori/${id}`,
                    type: 'DELETE',
                    success: function(response) {
                        tableKategori.ajax.reload();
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
                            text: xhr.responseJSON?.message || 'Gagal menghapus kategori.',
                            background: '#120E0B',
                            color: '#F3F4F6',
                            confirmButtonColor: '#F43F5E'
                        });
                    }
                });
            }
        });
    }
</script>
@endpush
@endsection
