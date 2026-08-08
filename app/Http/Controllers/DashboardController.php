<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureProfileCompleted;
use App\Models\Assessment;
use App\Models\PredictionResult;
use App\Models\CalendarEvent;
use App\Services\MLPredictionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('demographic', 'predictions', 'assessments');

        // Stats
        $totalAssessments = $user->assessments()->count();
        $latestPrediction = $user->predictions()->with('recommendations')->first();
        $avgProbability   = $user->predictions()->avg('burnout_probability') ?? 0;

        // Trend data (last 10 assessments)
        $trendData = PredictionResult::where('user_id', $user->id)
            ->with('assessment')
            ->latest()
            ->take(10)
            ->get()
            ->reverse()
            ->map(fn($p) => [
                'date'        => $p->created_at->format('d M'),
                'probability' => round($p->burnout_probability, 1),
                'stress'      => $p->assessment->stress_score ?? 0,
                'risk_level'  => $p->risk_level,
            ])->values();

        // Risk distribution
        $riskDist = PredictionResult::where('user_id', $user->id)
            ->selectRaw('risk_level, count(*) as count')
            ->groupBy('risk_level')
            ->pluck('count', 'risk_level');

        // Latest recommendations
        $latestRecommendations = $latestPrediction
            ? $latestPrediction->recommendations()->with('calendarEvent')->take(4)->get()
            : collect();

        // Recommendation completion overview (based on ALL recommendations from the
        // latest prediction, not just the 4 shown in the widget)
        $recommendationCompletion = ['total' => 0, 'completed' => 0, 'percent' => 0];
        if ($latestPrediction) {
            $allLatestRecs = $latestPrediction->recommendations()->with('calendarEvent')->get();
            $total = $allLatestRecs->count();
            $completed = $allLatestRecs->filter(fn($r) => $r->calendarEvent && $r->calendarEvent->status === 'completed')->count();
            $recommendationCompletion = [
                'total'     => $total,
                'completed' => $completed,
                'percent'   => $total > 0 ? round(($completed / $total) * 100) : 0,
            ];
        }

        // Upcoming calendar events (for Today's Routine widget)
        $upcomingEvents = CalendarEvent::where('user_id', $user->id)
            ->where('event_date', '>=', now())
            ->where('status', '!=', 'failed')
            ->orderBy('event_date')
            ->take(6)
            ->get();

        // ML engine status
        $mlService  = app(MLPredictionService::class);
        $mlHealthy  = $mlService->isHealthy();

        // Profile completeness — using the same helper as the middleware
        $profileComplete = EnsureProfileCompleted::isProfileComplete($user->demographic);

        return view('dashboard.index', compact(
            'user', 'totalAssessments', 'latestPrediction',
            'avgProbability', 'trendData', 'riskDist',
            'latestRecommendations', 'recommendationCompletion', 'mlHealthy', 'profileComplete',
            'upcomingEvents'
        ));
    }
}
