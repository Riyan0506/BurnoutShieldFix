<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class LanguageController extends Controller
{
    /**
     * Switch language (supports AJAX for real-time switching).
     * 
     * @param Request $request
     * @param string $locale
     * @return JsonResponse|RedirectResponse
     */
    public function switch(Request $request, string $locale): JsonResponse|RedirectResponse
    {
        if (in_array($locale, SetLocale::SUPPORTED, true)) {
            session(['locale' => $locale]);
            
            // AJAX request - return JSON
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'locale' => $locale,
                    'message' => 'Language switched successfully'
                ]);
            }
            
            // Regular request - redirect back to previous page
            return back();
        }

        // Invalid locale
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid locale'
            ], 400);
        }

        return back();
    }
}
