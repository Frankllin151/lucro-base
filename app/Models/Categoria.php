<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $fillable = [
        "nome",
        'tipo',
    ];

    public function cadastroDeReceitas()
    {
        return $this->hasMany(CadastroDeReceitas::class);
    }

    public function cadastroDeDespesas()
    {
        return $this->hasMany(CadastroDeDespesas::class);
    }
}
