@extends('layouts.app')

@section('page_title', 'Kelola Data Anggota')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-modern p-4">
            <h6 class="fw-bold mb-4">Tambah Anggota</h6>
            <form action="{{ route('members.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label-sm mb-1">NAMA LENGKAP</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama anggota" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-sm mb-1">EMAIL LOGIN</label>
                    <input type="email" name="email" class="form-control" placeholder="anggota@perpus.test" required>
                </div>
                <div class="mb-4">
                    <label class="form-label-sm mb-1">PASSWORD AKUN</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn btn-primary-modern w-100">Simpan Anggota</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-modern p-4">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                        <tr>
                            <td class="fw-bold text-primary">AG-{{ str_pad($member->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td class="fw-semibold">{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td><span class="badge bg-light text-dark border">{{ ucfirst($member->role) }}</span></td>
                            <td class="text-center">
                                <form action="{{ route('members.destroy', $member) }}" method="POST" onsubmit="return confirm('Hapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data anggota.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection