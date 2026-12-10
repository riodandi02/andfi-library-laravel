<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalMembers = User::where('role', 'anggota')->count();
        $totalBooks = Book::count();
        $activeBorrowings = Borrowing::where('status', 'dipinjam')->count();
        $returnedBorrowings = Borrowing::where('status', 'dikembalikan')->count();

        $recentBorrowings = Borrowing::with(['user', 'book'])
            ->when($user->role === 'anggota', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'user',
            'totalMembers',
            'totalBooks',
            'activeBorrowings',
            'returnedBorrowings',
            'recentBorrowings'
        ));
    }
}