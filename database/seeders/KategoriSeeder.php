<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            'Web Development',
            'Mobile Development',
            'Data Science',
            'Artificial Intelligence',
            'Internet of Things (IoT)',
            'Cybersecurity',
            'Game Development',
            'UI/UX Design',
            'Blockchain',
            'Cloud Computing',
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create(['nama' => $kategori]);
        }
    }
}