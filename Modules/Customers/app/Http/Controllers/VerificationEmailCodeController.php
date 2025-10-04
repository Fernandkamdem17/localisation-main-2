<?php

namespace Modules\Customers\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VerificationEmailCodeController extends Controller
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

        $customer = $request->user()->customer;

        if (!$customer || $customer->verification_code !== (int)$request->code) {
            return back()->with('invalid_code', true)->withErrors(['code' => 'Code invalide']);
        }

        if (now()->greaterThan($customer->code_expires_at)) {
            return back()->with('code_expire', true)->withErrors(['code' => 'Code expiré, demandez un nouveau code.']);
        }

        $customer->update([
            'email_verified_at' => now(),
            'verification_code' => null,
            'code_expires_at' => null,
        ]);

        return redirect()->route('customer.dashboard')->with('success', 'Email vérifié avec succès !');
    }
}
