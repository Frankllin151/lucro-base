<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CadastroDeReceitas extends Model
{
    //
    protected $table = 'cadastro_de_receitas';
    protected $fillable = [
        "nome",
        'descricao',
        'categoria_id',
        'valor',
        'data',
        'status',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}
