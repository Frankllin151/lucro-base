<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;
class Categorias extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
         //  RECEITAS  
         ["nome" =>  "Salário", "tipo" => 1], 
         ["nome" =>  "Freelance", "tipo" => 1], 
         ["nome" =>  "Investimentos", "tipo" => 1], 
         ["nome" =>  "Aluguel", "tipo" => 1], 
         ["nome" =>  "Outras Receitas", "tipo" => 1],

         // DESPESAS
         ["nome" =>  "Alimentação", "tipo" => 0], 
         ["nome" =>  "Transporte", "tipo" => 0], 
         ["nome" =>  "Moradia", "tipo" => 0], 
         ["nome" =>  "Lazer", "tipo" => 0], 
         ["nome" =>  "Saúde", "tipo" => 0], 
        ];

        foreach ($categorias as $categoria){
            Categoria::create($categoria);
        }

    }
}
