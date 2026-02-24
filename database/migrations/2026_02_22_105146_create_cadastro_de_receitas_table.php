<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Categoria;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cadastro_de_receitas', function (Blueprint $table) {
            $table->id();
            $table->string("nome");
            $table->string('descricao')->nullable();
            $table->foreignIdFor(Categoria::class);
            $table->integer("valor");
            $table->date("data");
            $table->string("status");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cadastro_de_receitas');
    }
};
