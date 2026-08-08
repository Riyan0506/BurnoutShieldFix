<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureProfileCompleted;
use App\Models\Assessment;
use App\Models\PredictionResult;
use App\Services\MLPredictionService;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    public function __construct(
        private MLPredictionService $mlService,
        private GeminiService $geminiService
    ) {}

    public function create()
    {
        $user = Auth::user()->load('demographic');

        // Double-check profile completeness (middleware already handles this,
        // but we keep it here as defense-in-depth).
        if (! EnsureProfileCompleted::isProfileComplete($user->demographic)) {
            return redirect()->route('profile.edit')
                ->with('warning', '⚠️ Complete Your Profile First — Please complete all demographic and career information before starting the burnout assessment.');
        }

        return view('assessments.create', compact('user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Work data
            'work_hours_per_week'    => 'required|numeric|min:1|max:120',
            'meetings_per_day'       => 'required|integer|min:0|max:20',
            'vacation_days_taken'    => 'required|integer|min:0|max:60',
            'deadline_pressure_score'=> 'required|numeric|min:1|max:10',
            'autonomy_score'         => 'required|numeric|min:1|max:10',

            // Wellness & lifestyle
            'job_satisfaction'       => 'required|integer|min:1|max:10',
            'manager_support'        => 'required|integer|min:1|max:10',
            'work_life_balance'      => 'required|integer|min:1|max:10',
            'sleep_hours'            => 'required|numeric|min:1|max:12',
            'physical_activity_days' => 'required|integer|min:0|max:7',
            'social_support_score'   => 'required|integer|min:1|max:10',
            'uses_therapy'           => 'boolean',
            'seeks_mental_health_support' => 'boolean',
            'job_change_intention'   => 'boolean',
            'ai_tools_daily'         => 'boolean',

            // Psychological indicators (clinical instruments)
            'stress_score'           => 'required|numeric|min:1|max:10',
            'phq9_score'             => 'required|integer|min:0|max:27', // PHQ-9 (Skor Depresi)
            'gad7_score'             => 'required|integer|min:0|max:21', // GAD-7 (Skor Kecemasan)
        ]);

        $user = Auth::user()->load('demographic');

        // Defense-in-depth: verify profile is complete before storing
        if (! EnsureProfileCompleted::isProfileComplete($user->demographic)) {
            return redirect()->route('profile.edit')
                ->with('warning', '⚠️ Complete Your Profile First — Please complete all demographic and career information before starting the burnout assessment.');
        }

        try {
            DB::beginTransaction();

            $assessment = Assessment::create(array_merge(
                $validated,
                [
                    'user_id'                     => $user->id,
                    'uses_therapy'                => $request->boolean('uses_therapy'),
                    'seeks_mental_health_support' => $request->boolean('seeks_mental_health_support'),
                    'job_change_intention'        => $request->boolean('job_change_intention'),
                    'ai_tools_daily'               => $request->boolean('ai_tools_daily'),
                ]
            ));

            // Run ML prediction (Logistic Regression, 33 features)
            $prediction = $this->mlService->predict($assessment, $user);

            // Generate AI recommendations
            $this->geminiService->generateRecommendations($prediction, $user);

            DB::commit();

            return redirect()->route('predictions.show', $prediction->id)
                ->with('success', 'Assessment completed! Your burnout risk has been analyzed.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Analysis failed: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function history()
    {
        $user = Auth::user();
        $assessments = Assessment::where('user_id', $user->id)
            ->with('prediction')
            ->latest()
            ->paginate(10);

        return view('history.index', compact('assessments'));
    }
}
