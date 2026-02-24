<?php

namespace App\Filament\Resources\CadastroDeReceitas\Pages;

use App\Filament\Resources\CadastroDeReceitas\CadastroDeReceitasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCadastroDeReceitas extends ManageRecords
{
    protected static string $resource = CadastroDeReceitasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

   public function getTitle(): string
{
    $total = \App\Models\CadastroDeReceitas::sum('valor');

    return 'Cadastro de Receitas (R$ ' .
        number_format($total, 2, ',', '.') .
        ')';
}
}
