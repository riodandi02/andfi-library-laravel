@extends('layouts.app')

@section('page_title', 'Kelola Data Buku')

@section('content')
<div class="row g-4">
    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
    <div class="col-lg-4">
        <div class="card-modern p-4">
            <h6 class="fw-bold mb-4">Tambah Buku Baru</h6>
            <form action="{{ route('books.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label-sm mb-1">KODE BUKU</label>
                    <input type="text" name="code" class="form-control" placeholder="BK-004" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-sm mb-1">KATEGORI</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label-sm mb-1">JUDUL BUKU</label>
                    <input type="text" name="title" class="form-control" placeholder="Judul buku" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-sm mb-1">PENGARANG</label>
                    <input type="text" name="author" class="form-control" placeholder="Nama pengarang" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-sm mb-1">PENERBIT</label>
                    <input type="text" name="publisher" class="form-control" placeholder="Penerbit" required>
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label-sm mb-1">TAHUN</label>
                        <input type="number" name="publication_year" value="{{ date('Y') }}" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label-sm mb-1">STOK</label>
                        <input type="number" name="stock" class="form-control" placeholder="Jumlah stok" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary-modern w-100">Simpan Buku</button>
            </form>
        </div>
    </div>
    @endif

    <div class="{{ in_array(auth()->user()->role, ['admin', 'petugas']) ? 'col-lg-8' : 'col-12' }}">
        <div class="card-modern p-4">
            <form action="{{ route('books.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-6">
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari judul, pengarang, atau kode...">
                </div>
                <div class="col-md-4">
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-modern w-100">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-modern mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Stok</th>
                            @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                            <th class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                        <tr>
                            <td class="fw-bold text-success">{{ $book->code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $book->title }}</div>
                                <small class="text-muted">{{ $book->category->name }} • {{ $book->publisher }} ({{ $book->publication_year }})</small>
                            </td>
                            <td>{{ $book->author }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1" style="background:#dcfce7;color:#15803d;">
                                    {{ $book->stock }}
                                </span>
                            </td>
                            @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                            <td class="text-center">
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-warning rounded-3">Edit</a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data buku.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $books->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection