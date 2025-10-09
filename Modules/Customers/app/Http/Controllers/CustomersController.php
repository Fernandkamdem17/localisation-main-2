<?php

namespace Modules\Customers\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Modules\Customers\Models\Customer;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::withTrashed()->whereNotNull('email_verified_at')->get();
        return view('customers::index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'first_name' => ['required', 'string', 'min:2', 'max:100'],
                'last_name' => ['nullable', 'string', 'min:2', 'max:100'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . Customer::class],
                'phone' => ['required', 'string', 'regex:/^\+?[1-9]\d{1,14}$/'],
                'gps_coordinates' => ['required', 'json'],
                'username' => ['required', 'string', 'min:2', 'max:100', 'unique:' . User::class],
                'password' => ['required', 'confirmed', Rules\password::defaults()],
            ],
        );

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

        $user->assignRole('customer');

        $code = rand(100000, 999999);

        $customer->verification_code = $code;
        $customer->code_expires_at = now()->addSeconds(120);
        $customer->save();

        Mail::to($customer->email)->send(new VerificationCodeMail($code));

        return redirect()->route('customers.index');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('customers::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('customers::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {



        return redirect()->route('customer.dashboard')->with('success', 'Profil mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
        $customer->user?->delete();
        return redirect()->route('customers.index')->with('success', 'Client supprimé avec succès');
    }

    public function restore($id)
    {
        $customer = Customer::withTrashed()->findOrFail($id);
        $customer->restore();
        $user = $customer->user()->withTrashed()->first();
        $user?->restore();
        return redirect()->route('customers.index')->with('success', 'Client restauré avec succès');
    }

    public function show_dashboard()
    {
        return view('customers::dashboard');
    }

    public function show_profile(Customer $customer)
    {
        $customer = Customer::where('slug', $customer->slug)->first();
        return view('customers::profile', compact('customer'));
    }

    public function edit_profile(Request $request, Customer $customer)
    {

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'min:2', 'max:100'],
            'last_name' => ['nullable', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('customers')->ignore($customer->id)],
            'phone' => ['required', 'string', 'regex:/^\+?[1-9]\d{1,14}$/'],
            'gps_coordinates' => ['required', 'json'],
            'username' => ['required', 'string', 'min:2', 'max:100', Rule::unique('users')->ignore($customer->user->id)],
            'password' => ['nullable', 'confirmed', Rules\password::defaults()],
        ]);


        $emailchanged = $validated['email'] !== $customer->email;

        $customer->user->update([
            'username' => $validated['username'],
            'password' => !empty($validated['password']) ? Hash::make($validated['password']) : $customer->user->password,
        ]);

        $customer->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'gps_coordinates' => $validated['gps_coordinates'],
            'slug' => Str::slug(trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? ''))),
            'email_verified_at' => $emailchanged ? null : $customer->verified_at
        ]);

        if ($emailchanged) {

            $code = rand(100000, 999999);

            $customer->verification_code = $code;
            $customer->code_expires_at = now()->addSeconds(120);
            $customer->save();

            Mail::to($validated['email'])->send(new VerificationCodeMail($code));
        }

        return redirect()->route('customer.dashboard')->with('success', 'Profil mis à jour avec succès');
    }
}
