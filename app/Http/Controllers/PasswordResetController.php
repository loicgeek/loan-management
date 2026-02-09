<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $user = User::where('email', $request->email)->first();

        $token = Str::random(60);
        
        $user->update([
            'password_reset_token' => $token,
            'password_reset_expires' => now()->addHours(1),
        ]);

        return back()->with('success', 
            'Un lien de réinitialisation a été envoyé. Token: ' . $token . ' (valide 1h)');
    }

    public function showResetForm(Request $request, $token)
    {
        $user = User::where('password_reset_token', $token)
            ->where('password_reset_expires', '>', now())
            ->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Ce lien de réinitialisation est invalide ou a expiré.');
        }

        return view('auth.reset-password', compact('token'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::where('password_reset_token', $request->token)
            ->where('password_reset_expires', '>', now())
            ->first();

        if (!$user) {
            return back()->with('error', 'Ce lien de réinitialisation est invalide ou a expiré.');
        }

        $user->update([
            'password' => Hash::make($request->password),
            'password_reset_token' => null,
            'password_reset_expires' => null,
        ]);

        return redirect()->route('login')
            ->with('success', 'Votre mot de passe a été réinitialisé avec succès.');
    }
}
