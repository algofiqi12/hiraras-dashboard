@extends('layouts.app')

@section('title', 'Kelola Pengguna — Hirara\'s Coffee')
@section('page_title', 'Manajemen Pengguna (Admin & Kasir)')

@section('content')
<div class="row g-4">
    <!-- Header Summary Card -->
    <div class="col-12">
        <div class="glass-card p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="fw-bold text-amber-glow m-0"><i class="fa-solid fa-users-gear me-2"></i>Daftar Pengguna Sistem</h5>
                <p class="text-dim fs-6 m-0">Kelola hak akses pengguna, tambah kasir baru, atau ubah kata sandi Hirara's Coffee.</p>
            </div>
            <button class="btn btn-amber" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="fa-solid fa-plus me-2"></i>Tambah Kasir / Admin Baru
            </button>
        </div>
    </div>

    <!-- Users Table Card -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table table-glass align-middle w-100" id="tableUsers">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Avatar</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Terdaftar</th>
                            <th class="text-end" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td>
                                <img src="{{ $u->foto ? asset('storage/'.$u->foto) : 'https://ui-avatars.com/api/?name='.urlencode($u->name).'&background=D97736&color=FFF' }}" 
                                     alt="Avatar" 
                                     class="rounded-3 border border-secondary border-opacity-50" 
                                     style="width: 40px; height: 40px; object-fit: cover;">
                            </td>
                            <td class="fw-bold text-main">{{ $u->name }}</td>
                            <td class="text-muted font-mono fs-7">{{ $u->email }}</td>
                            <td>
                                @if($u->role === 'admin')
                                    <span class="badge badge-role-admin">⚡ Admin</span>
                                @else
                                    <span class="badge badge-role-kasir">☕ Kasir</span>
                                @endif
                            </td>
                            <td class="text-dim fs-7 font-mono">{{ $u->created_at->format('d M Y, H:i') }}</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-glass text-warning me-1 btn-edit-user"
                                        data-id="{{ $u->id }}"
                                        data-name="{{ $u->name }}"
                                        data-email="{{ $u->email }}"
                                        data-role="{{ $u->role }}">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                @if(auth()->id() !== $u->id)
                                <button class="btn btn-sm btn-outline-glass text-danger btn-delete-user" data-id="{{ $u->id }}" data-name="{{ $u->name }}">
                                    <i class="fa-solid fa-trash-can"></i> Hapus
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-glass">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-amber-glow"><i class="fa-solid fa-user-plus me-2"></i>Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-glass" required placeholder="Contoh: Budi Santoso">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control form-control-glass" required placeholder="budi@hirarascoffee.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Password Default <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control form-control-glass" required minlength="6" placeholder="Minimal 6 karakter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Role Sistem <span class="text-danger">*</span></label>
                        <select name="role" class="form-select form-control-glass" required>
                            <option value="kasir" selected>☕ Kasir</option>
                            <option value="admin">⚡ Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Foto Profil (Opsional)</label>
                        <input type="file" name="foto" class="form-control form-control-glass" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-outline-glass" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-amber"><i class="fa-solid fa-save me-1"></i> Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-glass">
            <div class="modal-header border-secondary border-opacity-25">
                <h5 class="modal-title fw-bold text-amber-glow"><i class="fa-solid fa-user-pen me-2"></i>Edit Pengguna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditUser" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="edit_name" name="name" class="form-control form-control-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" id="edit_email" name="email" class="form-control form-control-glass" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Password Baru (Kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control form-control-glass" minlength="6" placeholder="Kosongkan jika tidak ganti">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Role Sistem <span class="text-danger">*</span></label>
                        <select id="edit_role" name="role" class="form-select form-control-glass" required>
                            <option value="kasir">☕ Kasir</option>
                            <option value="admin">⚡ Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-main fw-semibold">Foto Profil Baru (Opsional)</label>
                        <input type="file" name="foto" class="form-control form-control-glass" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-25">
                    <button type="button" class="btn btn-outline-glass" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-amber"><i class="fa-solid fa-arrows-rotate me-1"></i> Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="formDeleteUser" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableUsers').DataTable({
            language: {
                search: "Cari User:",
                lengthMenu: "Tampil _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ user",
                paginate: {
                    first: "«",
                    last: "»",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });

        // Click Edit Button
        $('.btn-edit-user').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const email = $(this).data('email');
            const role = $(this).data('role');

            $('#edit_name').val(name);
            $('#edit_email').val(email);
            $('#edit_role').val(role);

            $('#formEditUser').attr('action', `/users/${id}`);
            $('#modalEditUser').modal('show');
        });

        // Click Delete Button
        $('.btn-delete-user').on('click', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');

            Swal.fire({
                title: 'Hapus User?',
                text: `Apakah Anda yakin ingin menghapus akun user "${name}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#B93829',
                cancelButtonColor: '#4B5563',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#14100C',
                color: '#F4EBE1'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = $('#formDeleteUser');
                    form.attr('action', `/users/${id}`);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
