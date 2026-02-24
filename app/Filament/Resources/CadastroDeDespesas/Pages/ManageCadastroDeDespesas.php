<?php

namespace App\Filament\Resources\CadastroDeDespesas\Pages;

use App\Filament\Resources\CadastroDeDespesas\CadastroDeDespesasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCadastroDeDespesas extends ManageRecords
{
  
    protected static string $resource = CadastroDeDespesasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
     public function getTitle(): string
{
    $total = \App\Models\CadastroDeDespesas::sum('valor');

    return 'Cadastro de Despesas (R$ ' .
        number_format($total, 2, ',', '.') .
        ')';
}
}
