<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    
   public function run()
{
    Category::insert([
        [
            'nama_kategori' => 'Teknologi',
            'deskripsi' => 'Buku tentang IT dan pemrograman'
        ],
        [
            'nama_kategori' => 'Sains',
            'deskripsi' => 'Buku tentang ilmu pengetahuan'
        ],
        [
            'nama_kategori' => 'Sastra',
            'deskripsi' => 'Buku tentang karya sastra'
        ],
    ]);
}
}
