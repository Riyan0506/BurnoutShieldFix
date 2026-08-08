<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        // 1) Try to authenticate the user (all roles allowed).
        if (! Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput($request->only('email'));
        }

        // 2) Authenticated — now enforce email verification (security best practice).
        $user = Auth::user();

        if (! $user->hasVerifiedEmail()) {
            // Keep the limited authenticated session so the user can view the
            // verification notice and resend the link. The `verified` middleware
            // blocks every application route until verification is complete.
            $request->session()->regenerate();

            return redirect()
                ->route('verification.notice')
                ->with('warning', 'Silakan verifikasi email Anda terlebih dahulu.');
        }

        // 3) Verified — regenerate session.
        $request->session()->regenerate();

        // 4) Redirect based on role.
        if ($user->role === 'admin') {
            return redirect()->intended('/admin');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
