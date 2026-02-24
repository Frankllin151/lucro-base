<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Categoria;

class CadastroDeReceitas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        //Pega todas as categorias do banco de dados
        $categorias = Categoria::all();

        for ($i = 0; $i < 100; $i++){
               $categoria = $categorias->random(); // Seleciona uma categoria aleatória

               \App\Models\CadastroDeReceitas::create([
                  'nome' => $faker->words(3, true),
                'descricao' => $faker->sentence(),
                'categoria_id' => $categoria->id,
                'valor' => (int) $faker->numerify('######'),
                'data' => $faker->dateTimeBetween('-6 months', 'now'),
                'status' => $faker->randomElement([
                    'pendente',
                    'pago',
                    'Cancelado'
                ]),
               ]);
        }


    }
}
