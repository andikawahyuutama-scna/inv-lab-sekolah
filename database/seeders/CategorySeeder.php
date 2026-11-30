<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
  
    public function run(): void
    {
        $categories = ['Perangkat Jaringan', 'Komponen PC', 'Periferal & Input', 'AlatUkur & Kabel'];
        foreach ($categories as $cat) {
        Category::create(['name' => $cat]);
    }
    }

}
