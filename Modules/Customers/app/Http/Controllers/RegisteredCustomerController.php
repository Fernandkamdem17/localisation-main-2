<?php

namespace Modules\Customers\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\Customers\Models\Customer;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegisteredCustomerController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register-customer');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'min:2', 'max:100'],
            'last_name' => ['string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('customers', 'email')],
            'phone' => ['required', 'string', 'regex:/^\+?[1-9]\d{1,14}$/'],
            'gps_coordinates' => ['required', 'json'],
            'username' => ['required', 'string', 'min:2', 'max:100', Rule::unique('users', 'username')],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'password' => Hash::make($request->password),
        ]);


        $customer = Customer::create([
            'user_id' => $user->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'gps_coordinates' => $validated['gps_coordinates'],
            'slug' => Str::slug(trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? ''))),
        ]);

        $code = rand(100000, 999999);

        $customer->verification_code = $code;
        $customer->code_expires_at = now()->addSeconds(120);
        $customer->save();

        $user->assignRole('customer');

        Mail::to($customer->email)->send(new VerificationCodeMail($code));

        Auth::login($user);

        return redirect()->route('verification.code.notice');
    }


    public function resend(Request $request)
    {
        $customer = $request->user()->customer;

        if (!$customer) {
            return back()->with('error', 'Client introuvable.');
        }

        $code = rand(100000, 999999);
        $customer->update([
            'verification_code' => $code,
            'code_expires_at' => now()->addSeconds(120),
        ]);


        Mail::to($customer->email)->send(new VerificationCodeMail($code));

        return back()->with('success', 'Un nouveau code a été envoyé à votre email.');
    }
}
