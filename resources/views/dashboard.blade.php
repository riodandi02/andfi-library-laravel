@extends('layouts.app')

@section('title', 'Beranda Utama')
@section('page_title', 'Beranda Utama')

@section('content')
<style>
    .folder-card {
        position: relative;
        border-radius: 0 18px 18px 18px;
        padding: 1.4rem 1.35rem;
        margin-top: 14px;
        transition: 0.25s;
        display: block;
        text-decoration: none;
    }
    .folder-card::before {
        content: "";
        position: absolute;
        top: -14px;
        left: 0;
        width: 44%;
        height: 15px;
        border-radius: 12px 14px 0 0;
        background: inherit;
    }
    .folder-card:hover {
        transform: translateY(-4px);
    }
    .folder-primary {
        background: #7db7b0;
        color: #ffffff;
        box-shadow: 0 12px 24px rgba(26, 99, 216, 0.22);
    }
    .folder-soft {
        background: #f1f5fb;
        color: #1e293b;
        border: 1px solid #e4ecf7;
    }
    .folder-soft::before {
        border-top: 1px solid #e4ecf7;
        border-left: 1px solid #e4ecf7;
        border-right: 1px solid #e4ecf7;
        top: -15px;
        left: -1px;
    }
    .folder-icon-badge {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
</style>

<!-- SECTION: QUICK ACCESS / RINGKASAN DATA -->
<div class="mb-2">
    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.8px;">Ringkasan Perpustakaan</span>
</div>

<div class="row g-4 mb-5">
    <!-- Kartu 1 (Biru Utama seperti kartu pertama di referensi) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('books.index') }}" class="folder-card folder-primary">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-uppercase fw-bold opacity-75" style="font-size: 0.7rem; letter-spacing: 0.6px;">Koleksi Katalog</span>
                <div class="folder-icon-badge" style="background: rgba(255,255,255,0.2); color: #fff;">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1">{{ $totalBooks ?? 0 }}</h2>
            <div class="small opacity-75">Total Judul Buku</div>
        </a>
    </div>

    <!-- Kartu 2 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ in_array(auth()->user()->role, ['admin', 'petugas']) ? route('members.index') : '#' }}" class="folder-card folder-soft">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.6px;">Data Anggota</span>
                <div class="folder-icon-badge bg-white text-primary shadow-sm">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1 text-dark">{{ $totalMembers ?? 0 }}</h2>
            <div class="small text-primary fw-semibold">Anggota Terdaftar</div>
        </a>
    </div>

    <!-- Kartu 3 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('borrowings.index') }}" class="folder-card folder-soft">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.6px;">Sirkulasi Aktif</span>
                <div class="folder-icon-badge bg-white text-warning shadow-sm">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1 text-dark">{{ $activeBorrowings ?? 0 }}</h2>
            <div class="small text-primary fw-semibold">Sedang Dipinjam</div>
        </a>
    </div>

    <!-- Kartu 4 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('borrowings.index') }}" class="folder-card folder-soft">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.6px;">Selesai</span>
                <div class="folder-icon-badge bg-white text-success shadow-sm">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1 text-dark">{{ $returnedBorrowings ?? 0 }}</h2>
            <div class="small text-primary fw-semibold">Buku Dikembalikan</div>
        </a>
    </div>
</div>

<!-- SECTION: ALL RECENT BORROWINGS -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.8px;">Aktivitas Peminjaman Terbaru</span>
    <a href="{{ route('borrowings.index') }}" class="small fw-bold text-decoration-none text-primary">Lihat Semua <i class="bi bi-arrow-right"></i></a>
</div>

<div class="table-responsive">
    <table class="table table-modern align-middle">
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentBorrowings ?? [] as $item)
            <tr>
                <td class="fw-semibold text-dark">
                    <i class="bi bi-book text-primary me-2"></i>{{ $item->book->title ?? '-' }}
                </td>
                <td>{{ $item->user->name ?? '-' }}</td>
                <td class="text-muted">{{ \Carbon\Carbon::parse($item->borrow_date)->format('d M Y') }}</td>
                <td class="text-muted">{{ \Carbon\Carbon::parse($item->due_date)->format('d M Y') }}</td>
                <td>
                    @if($item->status === 'dipinjam')
                        <span class="badge rounded-pill px-3 py-1" style="background: #eef4ff; color: #1a63d8;">Dipinjam</span>
                    @else
                        <span class="badge rounded-pill px-3 py-1" style="background: #ecfdf5; color: #059669;">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">Belum ada data transaksi peminjaman.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection