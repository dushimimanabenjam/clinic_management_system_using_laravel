<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VerificationController extends Controller
{
    public function showVerifyForm()
    {
        return view('auth.verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at) {
            return redirect($this->redirectTo($user));
        }

        if ($user->verification_code !== $request->code) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        if ($user->verification_code_expires_at && $user->verification_code_expires_at->isPast()) {
            return back()->withErrors(['code' => 'Verification code has expired. Request a new one.']);
        }

        $user->update([
            'email_verified_at' => now(),
            'verification_code' => null,
            'verification_code_expires_at' => null,
        ]);

        return redirect($this->redirectTo($user))->with('success', 'Email verified successfully.');
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at) {
            return redirect($this->redirectTo($user));
        }

        $code = Str::random(6);
        $user->update([
            'verification_code' => $code,
            'verification_code_expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new VerifyEmail($code));

        return back()->with('message', 'New verification code sent to your email.')->with('verification_code', $code);
    }

    protected function redirectTo(User $user): string
    {
        return match ($user->role) {
            'admin' => route('patient.index'),
            'doctor' => route('doctor.index'),
            'patient' => route('patient.index'),
            default => '/',
        };
    }
}
