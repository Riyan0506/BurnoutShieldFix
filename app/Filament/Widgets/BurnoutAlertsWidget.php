<?php

namespace App\Filament\Widgets;

use App\Models\PredictionResult;
use App\Models\User;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class BurnoutAlertsWidget extends Widget
{
    protected static string $view = 'filament.widgets.burnout-alerts';
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 1;

    public function getHeading(): ?string
    {
        return __('Burnout Alerts');
    }

    public static function canView(): bool
    {
        return true;
    }

    protected function getViewData(): array
    {
        // Ambil highest risk level per user (Severe > High > Moderate > Low)
        // Filter hanya Moderate, High, Severe — exclude Low
        // Urut: Severe → High → Moderate
        // 1 user = 1 baris
        $riskOrder = ['Severe' => 0, 'High' => 1, 'Moderate' => 2];

        $alerts = PredictionResult::select([
            'user_id',
            DB::raw('MAX(burnout_probability) as max_probability'),
            DB::raw('MAX(created_at) as latest_date'),
        ])
        ->whereHas('user', fn ($q) => $q->where('role', 'employee'))
        ->whereIn('risk_level', ['Moderate', 'High', 'Severe'])
        ->groupBy('user_id')
        ->with('user')
        ->get()
        ->map(function ($row) use ($riskOrder) {
            // Ambil prediction terbaru untuk risk level tertinggi user ini
            $prediction = PredictionResult::where('user_id', $row->user_id)
                ->whereIn('risk_level', ['Moderate', 'High', 'Severe'])
                ->orderByRaw("FIELD(risk_level, 'Severe', 'High', 'Moderate')")
                ->latest()
                ->first();

            if (!$prediction) return null;

            return [
                'id'          => $prediction->id,
                'name'        => $prediction->user->name,
                'avg_burnout' => round($prediction->burnout_probability, 1),
                'risk_level'  => $prediction->risk_level,
                'sort_order'  => $riskOrder[$prediction->risk_level] ?? 99,
            ];
        })
        ->filter()
        ->sortBy('sort_order')
        ->values()
        ->take(10);

        $totalAlertUsers = PredictionResult::whereHas('user', fn ($q) => $q->where('role', 'employee'))
            ->whereIn('risk_level', ['Moderate', 'High', 'Severe'])
            ->distinct('user_id')
            ->count('user_id');

        return [
            'alerts'          => $alerts,
            'totalAlertUsers' => $totalAlertUsers,
        ];
    }
}
