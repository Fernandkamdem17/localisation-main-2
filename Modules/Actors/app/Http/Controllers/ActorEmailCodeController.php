<?php

namespace Modules\Actors\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ActorEmailCodeController extends Controller
{
    public function show()
    {
        return view('customers::verify-code');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric'
        ]);

        $actor = $request->user()->actor;

        if (!$actor || $actor->verification_code !== (int)$request->code) {
            return back()->with('invalid_code', true)->withErrors(['code' => 'Code invalide']);
        }

        if (now()->greaterThan($actor->code_expires_at)) {
            return back()->with('code_expire', true)->withErrors(['code' => 'Code expiré, demandez un nouveau code.']);
        }

        $actor->update([
            'email_verified_at' => now(),
            'verification_code' => null,
            'code_expires_at' => null,
        ]);

        return redirect()->route('actors.dashboard')->with('success', 'Email vérifié avec succès !');
    }

    public function resend(Request $request)
    {
        $actor = $request->user()->actor;

        if (!$actor) {
            return back()->with('error', 'Acteur introuvable.');
        }

        $code = rand(100000, 999999);
        $actor->update([
            'verification_code' => $code,
            'code_expires_at' => now()->addSeconds(120),
        ]);


        Mail::to($actor->email)->send(new VerificationCodeMail($code));

        return back()->with('success', 'Un nouveau code a été envoyé à votre email.');
    }
}
