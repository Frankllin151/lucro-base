<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\CadastroDeDespesas;
use App\Models\CadastroDeReceitas;

class FinanceOverview extends StatsOverviewWidget
{
    
    protected function getStats(): array
    {
        $receitas = CadastroDeReceitas::sum('valor');
        $despesas = CadastroDeDespesas::sum('valor');
        $saldo = $receitas - $despesas;

        return [
            Stat::make('Total Receitas', 'R$ ' . number_format($receitas, 2, ',', '.'))
                ->color('success'),

            Stat::make('Total Despesas', 'R$ ' . number_format($despesas, 2, ',', '.'))
                ->color('danger'),

            Stat::make('Saldo', 'R$ ' . number_format($saldo, 2, ',', '.'))
                ->color($saldo >= 0 ? 'success' : 'danger'),
        ];
    }
}
