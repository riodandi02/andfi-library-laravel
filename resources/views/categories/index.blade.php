@extends('layouts.app')

@section('page_title', 'Kategori Buku')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-modern p-4">
            <h6 class="fw-bold mb-4">Tambah Kategori Baru</h6>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label-sm mb-1">NAMA KATEGORI</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Teknologi & Pemrograman" required>
                </div>
                <button type="submit" class="btn btn-primary-modern w-100">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-modern p-4">
            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Buku</th>
                            <th class="text-center" width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $index => $cat)
                        <tr>
                            <td class="fw-bold">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $cat->name }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1" style="background:#e0ecff;color:#2563eb;">
                                    {{ $cat->books_count }} buku
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-warning rounded-3" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}">Edit</button>
                                <form action="{{ route('categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('categories.update', $cat) }}" method="POST" class="modal-content rounded-4 border-0">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Edit Kategori</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <label class="form-label-sm mb-1">NAMA KATEGORI</label>
                                        <input type="text" name="name" value="{{ $cat->name }}" class="form-control" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary-modern">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data kategori.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection