<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        Admin::create([
            'name' => 'Superuser',
            'email' => 'admin@tokoku.com',
            'password' => Hash::make('password123'),
        ]);

        // Opsional: Buat beberapa kategori default
        Category::insert([
            ['nama_kategori' => 'Elektronik', 'slug' => 'elektronik'],
            ['nama_kategori' => 'Pakaian', 'slug' => 'pakaian'],
        ]);
    }
}
