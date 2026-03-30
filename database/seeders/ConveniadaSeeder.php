<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Conveniada;

class ConveniadaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['codigo' => '1', 'nome' => 'Prefeitura de Leopoldina'],
            ['codigo' => '2', 'nome' => 'Prefeitura de Cataguases'],
            ['codigo' => '3', 'nome' => 'Prefeitura de Ponte Nova'],
            ['codigo' => '4', 'nome' => 'Prefeitura de Ubá'],
            ['codigo' => '5', 'nome' => 'Prefeitura de Muriaé'],
            ['codigo' => '6', 'nome' => 'Exército de Leopoldina'],
            ['codigo' => '7', 'nome' => 'Exército de Cataguases'],
            ['codigo' => '8', 'nome' => 'Governo de SP'],
            ['codigo' => '9', 'nome' => 'Prefeitura de Goiânia'],
            ['codigo' => '10', 'nome' => 'Prefeitura de São Paulo'],
        ];

        foreach ($data as $item) {
            Conveniada::updateOrCreate(['codigo' => $item['codigo']], ['nome' => $item['nome']]);
        }
    }
}
