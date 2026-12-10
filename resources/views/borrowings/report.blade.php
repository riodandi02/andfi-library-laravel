@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
    <h4 class="fw-bold mb-0">Laporan Peminjaman & Denda Perpustakaan</h4>
    <button onclick="window.print()" class="btn btn-dark">Cetak Laporan (PDF / Print)</button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="text-center mb-4">
            <h5 class="fw-bold mb-1">LAPORAN SIRKULASI PEMINJAMAN BUKU</h5>
            <p class="text-muted small mb-0">Dicetak pada: {{ now()->format('d-m-Y H:i') }} WIB</p>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Kode & Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>[{{ $item->book->code }}] {{ $item->book->title }}</td>
                    <td>{{ $item->borrow_date }}</td>
                    <td>{{ $item->due_date }}</td>
                    <td>{{ $item->return_date ?? '-' }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    <td>Rp {{ number_format($item->fine, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-3">Tidak ada data transaksi.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="fw-bold table-light">
                    <td colspan="7" class="text-end">Total Pemasukan Denda:</td>
                    <td>Rp {{ number_format($totalFine, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection