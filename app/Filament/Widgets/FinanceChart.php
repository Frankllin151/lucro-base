<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\CadastroDeDespesas;
use App\Models\CadastroDeReceitas;

class FinanceChart extends ChartWidget
{
//  protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'];

        $receitas = [];
        $despesas = [];

        foreach (range(1, 6) as $mes) {
            $receitas[] = CadastroDeReceitas::whereMonth('created_at', $mes)->sum('valor');
            $despesas[] = CadastroDeDespesas::whereMonth('created_at', $mes)->sum('valor');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Receitas',
                    'data' => $receitas,
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34,197,94,0.2)',
                ],
                [
                    'label' => 'Despesas',
                    'data' => $despesas,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239,68,68,0.2)',
                ],
            ],
            'labels' => $meses,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
