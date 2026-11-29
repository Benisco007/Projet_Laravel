<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

class OtpController extends Controller
{
    // Étape 1 : l'étudiant soumet son matricule
    public function sendOtp(Request $request)
    {
        $request->validate(['matricule' => 'required|string']);

        $user = User::where('matricule', $request->matricule)
                    ->whereNotIn('role', ['externe'])
                    ->first();

        if (!$user) {
            return back()->withErrors(['matricule' => 'Matricule non reconnu.'])->withInput();
        }

        // Invalider les anciens codes
        Otp::where('user_id', $user->id)->delete();

        // Générer nouveau code à 6 chiffres
        $code = str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);

        Otp::create([
            'user_id'    => $user->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        Mail::to($user->email)->send(new OtpMail($code));

        return redirect()->route('otp.verify.form', ['user_id' => $user->id])
                         ->with('info', 'Un code à 6 chiffres a été envoyé à votre adresse email (' . substr($user->email, 0, 3) . '***@...).');
    }

    // Étape 2 : afficher le formulaire de saisie du code
    public function showVerifyForm(Request $request)
    {
        if (!$request->user_id) {
            return redirect()->route('otp.send');
        }

        return view('auth.otp-verify', ['user_id' => $request->user_id]);
    }

    // Étape 3 : vérifier le code
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'code'    => 'required|string|size:6',
        ]);

        $otp = Otp::where('user_id', $request->user_id)
                  ->where('code', $request->code)
                  ->where('used', false)
                  ->where('expires_at', '>', now())
                  ->latest()
                  ->first();

        if (!$otp) {
            return back()->withErrors(['code' => 'Code invalide ou expiré.']);
        }

        $otp->update(['used' => true]);

        $user = User::findOrFail($request->user_id);
        auth()->login($user);

        return match($user->role) {
            'etudiant'   => redirect()->route('etudiant.dashboard'),
            'validateur' => Route::has('validation.dashboard') 
                                ? redirect()->route('validation.dashboard') 
                                : redirect()->route('validation.index'),
            'admin'      => redirect()->route('admin.filieres.index'),
            default      => redirect()->route('dashboard'),
        };
    }
}
