<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Area;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Area::create(['nome' => 'Informática', 'slug' => 'informatica']);
        Area::create(['nome' => 'Multimédia', 'slug' => 'multimedia']);
        Area::create(['nome' => 'Marketing', 'slug' => 'marketing']);
        Area::create(['nome' => 'Gestão', 'slug' => 'gestao']);
    }
}
