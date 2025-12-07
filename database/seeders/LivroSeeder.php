<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LivroSeeder extends Seeder
{
    public function run()
    {
        DB::table('livros')->insert([
            ['titulo' => 'Dom Quixote', 'autor' => 'Miguel de Cervantes', 'ano' => 1605],
            ['titulo' => 'A Divina Comédia', 'autor' => 'Dante Alighieri', 'ano' => 1320],
            ['titulo' => '1984', 'autor' => 'George Orwell', 'ano' => 1949],
        ]);
    }
}
