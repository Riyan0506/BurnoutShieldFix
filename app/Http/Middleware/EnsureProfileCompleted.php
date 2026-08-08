<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{
    /**
     * Handle an incoming request.
     * Blocks access to assessment routes if the user's demographic profile
     * is incomplete. All 13 demographic fields must have non-null, non-empty values.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $demo = $user->demographic;

        if (! $demo || ! self::isProfileComplete($demo)) {
            return redirect()
                ->route('profile.edit')
                ->with('warning', '⚠️ Complete Your Profile First — Please complete all demographic and career information before starting the burnout assessment.');
        }

        return $next($request);
    }

    /**
     * Static helper — can be reused by controllers & views.
     *
     * Checks all 13 required demographic fields:
     * age, gender, country, job_role, seniority_level,
     * experience_years, years_at_company, company_size, industry,
     * work_mode, salary_usd, team_size, therapy_access.
     */
    public static function isProfileComplete($demo): bool
    {
        if (! $demo) {
            return false;
        }

        $fields = [
            'age', 'gender', 'country', 'job_role', 'seniority_level',
            'experience_years', 'years_at_company', 'company_size', 'industry',
            'work_mode', 'salary_usd', 'team_size', 'therapy_access',
        ];

        foreach ($fields as $field) {
            $value = $demo->{$field};

            // Must not be null, empty string, or zero for numeric fields
            if (is_null($value) || $value === '' || $value === 0 || $value === '0') {
                return false;
            }
        }

        return true;
    }
}

