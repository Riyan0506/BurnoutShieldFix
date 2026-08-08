<?php

namespace App\Http\Controllers;

use App\Models\PredictionResult;
use App\Support\BurnoutFeatures;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PredictionController extends Controller
{
    public function show(PredictionResult $prediction)
    {
        // Authorize: only owner can view
        if ($prediction->user_id !== Auth::id()) {
            abort(403);
        }

        $prediction->load('assessment', 'recommendations');

        // Build chart data for feature importance
        $featureImportance = collect($prediction->feature_importance ?? [])
            ->take(10)
            ->map(fn($val, $key) => [
                'feature' => ucwords(str_replace('_', ' ', $key)),
                'value'   => round($val * 100, 2),
            ])->values();

        // Probability chart data — enforce correct order: Low → Moderate → High → Severe
        // Uses CLASS_ORDER from BurnoutFeatures as single source of truth.
        // This ensures the bar chart always displays categories from lowest risk to highest,
        // regardless of the order the ML engine stored them in the database.
        $rawProbabilities = $prediction->probabilities ?? [];
        $orderedProbabilities = [];
        foreach (BurnoutFeatures::CLASS_ORDER as $level) {
            if (array_key_exists($level, $rawProbabilities)) {
                $orderedProbabilities[] = [
                    'label' => $level,
                    'value' => $rawProbabilities[$level],
                ];
            }
        }

        return view('predictions.show', compact('prediction', 'featureImportance', 'orderedProbabilities'));
    }
}
