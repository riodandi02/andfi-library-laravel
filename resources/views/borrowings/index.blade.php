@extends('layouts.app')

@section('page_title', 'Transaksi Peminjaman & Pengembalian')

@section('content')
<div class="card-modern p-4 mb-4">
    <h6 class="fw-bold mb-3">Form Peminjaman Buku Baru</h6>
    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf
        <div class="row g-3 align-items-end">
            @if(in_array(auth()->user()->role, ['admin', 'petugas']))
            <div class="col-md-3">
                <label class="form-label-sm mb-1">PILIH ANGGOTA</label>
                <select name="user_id" class="form-select" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}">{{ $member->name }} (AG-{{ str_pad($member->id, 3, '0', STR_PAD_LEFT) }})</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="col-md-3">
                <label class="form-label-sm mb-1">PILIH BUKU (TERSEDIA)</label>
                <select name="book_id" class="form-select" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}">{{ $book->title }} (Stok: {{ $book->stock }})</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label-sm mb-1">TGL PINJAM</label>
                <input type="date" name="borrow_date" value="{{ date('Y-m-d') }}" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label-sm mb-1">TGL TENGGAT (JATUH TEMPO)</label>
                <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+3 days')) }}" class="form-control" required>
            </div>

            <div class="col-12 text-end mt-3">
                <button type="submit" class="btn btn-primary-modern px-4">
                    <i class="bi bi-hand-index-thumb me-1"></i> Proses Peminjaman
                </button>
            </div>
        </div>
    </form>
</div>

<div class="card-modern p-4">
    <div class="table-responsive">
        <table class="table table-modern mb-0">
            <thead>
                <tr>
                    <th>Kode TRX</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Pinjam / Tenggat</th>
                    <th>Tgl Kembali</th>
                    <th>Denda (Rp 5.000/hr)</th>
                    <th>Status</th>
                    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                    <th>Aksi Pengembalian</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $item)
                <tr>
                    <td class="fw-bold">TRX-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="fw-semibold">{{ $item->user->name }}</td>
                    <td>{{ $item->book->title }}</td>
                    <td class="small">
                        Pinjam: {{ $item->borrow_date }}<br>
                        Tenggat: <span class="text-warning fw-semibold">{{ $item->due_date }}</span>
                    </td>
                    <td>{{ $item->return_date ?? '-' }}</td>
                    <td class="fw-bold text-danger">Rp {{ number_format($item->fine, 0, ',', '.') }}</td>
                    <td>
                        @if($item->status === 'dipinjam')
                            <span class="badge rounded-pill px-3 py-2" style="background:#fef3c7;color:#b45309;">Dipinjam</span>
                        @else
                            <span class="badge rounded-pill px-3 py-2" style="background:#dcfce7;color:#15803d;">Dikembalikan</span>
                        @endif
                    </td>
                    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                    <td>
                        @if($item->status === 'dipinjam')
                        <form action="{{ route('borrowings.return', $item) }}" method="POST" class="d-flex gap-2 align-items-center">
                            @csrf
                            @method('PATCH')
                            <input type="date" name="return_date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm" style="width:135px;">
                            <button type="submit" class="btn btn-sm btn-success rounded-3 px-3">Kembalikan</button>
                        </form>
                        @else
                            <span class="text-muted fst-italic small">Selesai</span>
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada transaksi peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection