<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun 3 Role (Admin, Petugas, Anggota)
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpus.test',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Petugas Sirkulasi',
            'email' => 'petugas@perpus.test',
            'role' => 'petugas',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Rio Dandi Mareto',
            'email' => 'anggota@perpus.test',
            'role' => 'anggota',
            'password' => Hash::make('password123'),
        ]);

        // 2. Data Kategori Awal
        $catTech = Category::create(['name' => 'Teknologi & Pemrograman']);
        $catNovel = Category::create(['name' => 'Fiksi & Sastra']);
        $catSains = Category::create(['name' => 'Sains & Matematika']);

        // 3. Data Buku Awal
        Book::create([
            'category_id' => $catTech->id,
            'code' => 'BK-001',
            'title' => 'Pemrograman Web Modern dengan Laravel',
            'author' => 'Budi Raharjo',
            'publisher' => 'Informatika',
            'publication_year' => 2025,
            'stock' => 5,
        ]);

        Book::create([
            'category_id' => $catTech->id,
            'code' => 'BK-002',
            'title' => 'Arsitektur dan Jaringan Komputer',
            'author' => 'Andrew S. Tanenbaum',
            'publisher' => 'Andi Publisher',
            'publication_year' => 2024,
            'stock' => 3,
        ]);

        Book::create([
            'category_id' => $catNovel->id,
            'code' => 'BK-003',
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang Pustaka',
            'publication_year' => 2023,
            'stock' => 4,
        ]);
    }
}