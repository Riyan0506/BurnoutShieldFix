<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DemographicData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 1) Create the user but DO NOT mark them as verified.
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'employee',
        ]);

        DemographicData::create(['user_id' => $user->id]);

        // Keep the user authenticated only for the verification notice/resend
        // endpoints. All application routes also require the `verified` middleware.
        Auth::login($user);

        // 2) Send the verification email (Laravel built-in MustVerifyEmail).
        //    Wrap in try-catch so mail delivery failures don't crash the app.
        try {
            $user->sendEmailVerificationNotification();
            $mailSuccess = true;
        } catch (\Exception $e) {
            \Log::error('Verification email failed to send', [
                'user_id' => $user->id,
                'email'   => $user->email,
                'error'   => $e->getMessage(),
            ]);
            $mailSuccess = false;
        }

        // 3) Redirect to the "check your inbox" page (NOT to the dashboard).
        $msg = $mailSuccess
            ? 'Akun berhasil dibuat! Kami telah mengirim tautan verifikasi ke email Anda.'
            : 'Akun berhasil dibuat! Namun email verifikasi gagal dikirim. Gunakan tombol "Kirim Ulang" untuk mencoba lagi.';

        return redirect()
            ->route('verification.notice')
            ->with($mailSuccess ? 'success' : 'warning', $msg);
    }
}
