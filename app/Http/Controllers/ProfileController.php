<?php

namespace App\Http\Controllers;

use App\Models\DemographicData;
use App\Support\BurnoutFeatures;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load('demographic');
        return view('profile.index', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user()->load('demographic');
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,' . $user->id,
            'age'               => 'nullable|integer|min:16|max:80',
            'gender'            => ['nullable', Rule::in(BurnoutFeatures::GENDER_OPTIONS)],
            'country'           => ['nullable', Rule::in(BurnoutFeatures::COUNTRY_OPTIONS)],
            'job_role'          => ['nullable', Rule::in(BurnoutFeatures::JOB_ROLE_OPTIONS)],
            'seniority_level'   => ['nullable', Rule::in(BurnoutFeatures::SENIORITY_OPTIONS)],
            'experience_years'  => 'nullable|numeric|min:0|max:50',
            'years_at_company'  => 'nullable|numeric|min:0|max:50',
            'company_size'      => ['nullable', Rule::in(BurnoutFeatures::COMPANY_SIZE_OPTIONS)],
            'industry'          => ['nullable', Rule::in(BurnoutFeatures::INDUSTRY_OPTIONS)],
            'work_mode'         => ['nullable', Rule::in(BurnoutFeatures::WORK_MODE_OPTIONS)],
            'salary_usd'        => 'nullable|numeric|min:0|max:2000000',
            'team_size'         => 'nullable|integer|min:1|max:500',
            'therapy_access'    => 'boolean',
            'current_password'  => 'nullable|string',
            'password'          => 'nullable|string|min:8|confirmed',
        ]);

        // Update user core info
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // Update password if provided
        if ($request->filled('current_password')) {
            if (! Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Update or create demographic data (single source of truth, 13 of the 33 ML features)
        DemographicData::updateOrCreate(
            ['user_id' => $user->id],
            [
                'age'              => $request->age,
                'gender'           => $request->gender,
                'country'          => $request->country,
                'job_role'         => $request->job_role,
                'seniority_level'  => $request->seniority_level,
                'experience_years' => $request->experience_years,
                'years_at_company' => $request->years_at_company,
                'company_size'     => $request->company_size,
                'industry'         => $request->industry,
                'work_mode'        => $request->work_mode,
                'salary_usd'       => $request->salary_usd,
                'team_size'        => $request->team_size,
                'therapy_access'   => $request->boolean('therapy_access'),
            ]
        );

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}
