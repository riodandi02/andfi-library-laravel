<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index()
    {
        $members = User::where('role', 'anggota')->latest()->get();
        return view('members.index', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'anggota',
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Anggota baru berhasil ditambahkan.');
    }

    public function destroy(User $member)
    {
        if ($member->role === 'anggota') {
            $member->delete();
        }
        return back()->with('success', 'Data anggota berhasil dihapus.');
    }
}