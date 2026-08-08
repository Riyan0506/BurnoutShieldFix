<?php

namespace App\Filament\Widgets;

use App\Models\PredictionResult;
use Filament\Widgets\ChartWidget;

class RiskDistributionWidget extends ChartWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 1;

    public function getHeading(): ?string
    {
        return '🍩 ' . __('Risk Distribution');
    }

    protected function getData(): array
    {
        $dist = PredictionResult::selectRaw('risk_level, count(*) as count')
            ->groupBy('risk_level')
            ->pluck('count', 'risk_level');

        return [
            'datasets' => [
                [
                    'data'            => [
                        $dist['Severe'] ?? 0,
                        $dist['High'] ?? 0,
                        $dist['Moderate'] ?? 0,
                        $dist['Low'] ?? 0,
                    ],
                    // Per project spec: Low=#22C55E, Moderate=#FACC15, High=#EF4444, Severe=#991B1B
                    'backgroundColor' => ['#991B1B', '#EF4444', '#FACC15', '#22C55E'],
                    'borderWidth'     => 2,
                    'borderColor'     => '#ffffff',
                ],
            ],
            'labels' => ['Severe Risk', 'High Risk', 'Moderate Risk', 'Low Risk'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
            'cutout' => '65%',
        ];
    }
}
