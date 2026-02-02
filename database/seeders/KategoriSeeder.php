<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::updateOrcreate(
            ['ket_kategori'=>'Sarana'],
        );
        Kategori::updateOrcreate(
            ['ket_kategori'=>'Prasarana'],
        );
        Kategori::updateOrcreate(
            ['ket_kategori'=>'Lainnya'],
        );
    }
}
