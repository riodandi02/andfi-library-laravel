<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $borrowings = Borrowing::with(['user', 'book'])
            ->when($user->role === 'anggota', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->paginate(10);

        $members = User::where('role', 'anggota')->get();
        $books = Book::where('stock', '>', 0)->get();

        return view('borrowings.index', compact('borrowings', 'members', 'books'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $rules = [
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
        ];

        if ($user->role !== 'anggota') {
            $rules['user_id'] = 'required|exists:users,id';
        }

        $request->validate($rules);

        $book = Book::findOrFail($request->book_id);
        if ($book->stock < 1) {
            return back()->with('error', 'Stok buku habis.');
        }

        $borrowerId = $user->role === 'anggota' ? $user->id : $request->user_id;

        Borrowing::create([
            'user_id' => $borrowerId,
            'book_id' => $book->id,
            'borrow_date' => $request->borrow_date,
            'due_date' => $request->due_date,
            'status' => 'dipinjam',
            'fine' => 0,
        ]);

        $book->decrement('stock');

        return back()->with('success', 'Transaksi peminjaman berhasil diproses.');
    }

    public function returnBook(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $returnDate = $request->return_date ? Carbon::parse($request->return_date) : Carbon::today();
        $dueDate = Carbon::parse($borrowing->due_date);

        // Denda Rp 5.000 per hari sesuai tampilan Andfi Library
        $lateDays = $returnDate->greaterThan($dueDate) ? $dueDate->diffInDays($returnDate) : 0;
        $fine = $lateDays * 5000;

        $borrowing->update([
            'return_date' => $returnDate->format('Y-m-d'),
            'status' => 'dikembalikan',
            'fine' => $fine,
        ]);

        $borrowing->book->increment('stock');

        $msg = $fine > 0
            ? 'Buku dikembalikan. Terlambat ' . $lateDays . ' hari, denda: Rp ' . number_format($fine, 0, ',', '.')
            : 'Buku berhasil dikembalikan tepat waktu.';

        return back()->with('success', $msg);
    }

    public function report()
    {
        $borrowings = Borrowing::with(['user', 'book'])->latest()->get();
        $totalFine = $borrowings->sum('fine');

        return view('borrowings.report', compact('borrowings', 'totalFine'));
    }
}