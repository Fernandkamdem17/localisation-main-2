<?php

namespace Modules\Actors\Http\Controllers;

use App\Events\LocationUpdated;
use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use App\Models\ActorShipment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Modules\Actors\Models\Actor;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Modules\Shipments\Models\Shipment;

class ActorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $actors = Actor::withTrashed()->whereNotNull('email_verified_at')->orderBy('created_at', 'desc')->get();
        return view('actors::index', compact('actors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('actors::create');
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
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('actors')],
                'phone' => ['required', 'string', 'regex:/^\+?[1-9]\d{1,14}$/'],
                'function' => ['required', 'string', 'min:2', 'max:100'],
                'username' => ['required', 'string', 'min:2', 'max:100', 'unique:' . User::class],
                'password' => ['required', 'confirmed', Rules\password::defaults()],
            ],
        );

        $user = User::create([
            'username' => $validated['username'],
            'password' => Hash::make($request->password),
        ]);


        $actor = Actor::create([
            'user_id' => $user->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'function' => $validated['function'],
            'slug' => Str::slug(trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? ''))),
        ]);

        $user->assignRole('actor');

        $code = rand(100000, 999999);

        $actor->verification_code = $code;
        $actor->code_expires_at = now()->addSeconds(120);
        $actor->save();

        $user->assignRole('actor');

        Mail::to($actor->email)->send(new VerificationCodeMail($code));

        return redirect()->route('actors.index')->with('create_success', 'Acteur ajouté  avec succès');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('actors::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('actors::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Actor $actor)
    {
        $actor->delete();
        $actor->user?->delete();
        return redirect()->route('actors.index')->with('success', 'Acteur supprimé avec succès');
    }

    public function restore($id)
    {
        $actor = Actor::withTrashed()->findOrFail($id);
        $actor->restore();
        $user = $actor->user()->withTrashed()->first();
        $user?->restore();
        return redirect()->route('actors.index')->with('success', 'Acteur restauré avec succès');
    }




    public function show_dashboard()
    {
        return view('actors::dashboard');
    }




    public function show_attributions_list()
    {
        $id = Auth::user()->actor->id;
        $attributions = ActorShipment::where('actor_id', $id)->get();
        return view('actors::attributions-list', compact('attributions'));
    }
}
