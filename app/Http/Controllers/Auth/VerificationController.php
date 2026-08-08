<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VerificationController extends Controller
{
    /**
     * Show the "verify your email" notice page.
     */
    public function show(Request $request)
    {
        // If they have already verified and are logged in, just send them home.
        if ($request->user() && $request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard'));
        }

        return view('auth.verify-email');
    }

    /**
     * Mark the authenticated user's email as verified
     * (triggered by clicking the link in the verification email).
     */
    public function verify(Request $request)
    {
        if (! hash_equals((string) $request->route('id'), (string) $request->user()->getKey())) {
            throw new AuthorizationException;
        }

        if (! hash_equals((string) $request->route('hash'), sha1($request->user()->getEmailForVerification()))) {
            throw new AuthorizationException;
        }

        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('login').'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        // Auto-login the user after a successful verification so they
        // can continue to the dashboard without re-entering credentials.
        Auth::login($request->user());

        return redirect()->intended(route('dashboard'))
            ->with('success', __('Email verified successfully. Welcome to BurnoutShield!'));
    }

    /**
     * Resend the verification email.
     */
    public function resend(Request $request)
    {
        if ($request->user() && $request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard'));
        }

        try {
            $request->user()->sendEmailVerificationNotification();
            return back()->with('success', __('A new verification link has been sent to your email.'));
        } catch (\Exception $e) {
            \Log::error('Verification resend failed', [
                'user_id' => $request->user()->id,
                'email'   => $request->user()->email,
                'error'   => $e->getMessage(),
            ]);
            return back()->with('warning', __('Failed to send verification email. Please check your mail server configuration.'));
        }
    }
}
