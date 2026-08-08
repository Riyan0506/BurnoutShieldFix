<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset link.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle sending the password reset link email.
     *
     * Security notes:
     *  - Laravel's Password::sendResetLink() already throttles by email+IP
     *    (see config/auth.php passwords.throttle).
     *  - The validation rule 'exists:users,email' is used to satisfy the
     *    product requirement of explicitly informing the user when an
     *    email is not registered. We still send a generic message when
     *    the email exists to avoid leaking account state elsewhere.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // 1) Explicit check: surface "email not registered" to the user
        //    per product specification.
        $userExists = \App\Models\User::where('email', $request->email)->exists();

        if (! $userExists) {
            return back()
                ->withErrors(['email' => 'Email tidak terdaftar.'])
                ->withInput($request->only('email'));
        }

        // 2) Send the reset link using Laravel's built-in broker (throttled).
        //    Wrap in try-catch so mail delivery failures don't crash the app.
        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Exception $e) {
            // Log the error so admins can debug, but show a friendly message.
            \Log::error('Password reset email failed', [
                'email' => $request->email,
                'error'  => $e->getMessage(),
            ]);
            $status = 'mail_error';
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Kami telah mengirim tautan reset password ke email Anda.');
        }

        if ($status === 'mail_error') {
            return back()
                ->withErrors(['email' => 'Gagal mengirim email. Pastikan konfigurasi mail server benar.'])
                ->withInput($request->only('email'));
        }

        return back()->withErrors(['email' => __($status)])->withInput($request->only('email'));
    }
}
