<?php

namespace App\Filament\Widgets;

use App\Models\Assessment;
use App\Models\PredictionResult;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalUsers       = User::where('role', 'employee')->count();
        $totalAssessments = Assessment::count();
        $totalPredictions = PredictionResult::count();
        $severeCount      = PredictionResult::where('risk_level', 'Severe')->count();
        $highRiskCount    = PredictionResult::where('risk_level', 'High')->count();
        $moderateCount    = PredictionResult::where('risk_level', 'Moderate')->count();
        $lowCount         = PredictionResult::where('risk_level', 'Low')->count();
        $avgProbability   = PredictionResult::avg('burnout_probability') ?? 0;

        // Trend: assessments this week vs last week
        $thisWeek = Assessment::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $lastWeek = Assessment::whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])->count();
        $trend    = $thisWeek >= $lastWeek ? 'up' : 'down';

        return [
            Stat::make(__('Total Employees'), $totalUsers)
                ->description(__('Registered employees'))
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make(__('Total Assessments'), $totalAssessments)
                ->description($thisWeek . ' ' . __('this week') . ' ' . ($trend === 'up' ? '↑' : '↓'))
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('info'),

            Stat::make(__('Total Predictions'), $totalPredictions)
                ->description(__('AI predictions run'))
                ->descriptionIcon('heroicon-m-cpu-chip')
                ->color('success'),

            Stat::make(__('Severe + High Risk'), $severeCount + $highRiskCount)
                ->description($severeCount . ' ' . __('severe') . ', ' . $highRiskCount . ' ' . __('high'))
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color(($severeCount + $highRiskCount) > 0 ? 'danger' : 'success'),

            Stat::make(__('Avg Burnout Probability'), number_format($avgProbability, 1) . '%')
                ->description(__('Across all predictions'))
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($avgProbability >= 60 ? 'danger' : ($avgProbability >= 35 ? 'warning' : 'success')),

            Stat::make(__('Risk Distribution'), "S:{$severeCount} H:{$highRiskCount} M:{$moderateCount} L:{$lowCount}")
                ->description(__('Severe / High / Moderate / Low cases'))
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color('warning'),
        ];
    }
}
